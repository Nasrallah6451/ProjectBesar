<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ModelUser;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ControllerAuth extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        $request->session()->regenerate();

        /** @var ModelUser|User|null $user */
        $user = Auth::user();

        if ($user && ($user->role ?? null) === 'admin' && (bool) ($user->two_factor_enabled ?? true)) {
            $this->issueTwoFactorCode($user);

            $request->session()->put('2fa:user_id', $user->id);
            $request->session()->put('2fa:remember', $remember);
            $request->session()->put('2fa:passed', false);

            Auth::logout();

            return redirect()
                ->route('two-factor.show')
                ->with('success', 'Verifikasi 2 langkah aktif. Masukkan kode OTP 6 digit untuk melanjutkan sebagai Admin.');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showTwoFactor(Request $request): View|RedirectResponse
    {
        $userId = (int) $request->session()->get('2fa:user_id', 0);
        if ($userId <= 0) {
            return redirect()->route('login');
        }

        $user = $this->findAdminById($userId);
        if (! $user || ($user->role ?? null) !== 'admin') {
            $request->session()->forget(['2fa:user_id', '2fa:remember', '2fa:passed']);

            return redirect()->route('login');
        }

        if (! $user->two_factor_code || ! $user->two_factor_expires_at || now()->greaterThan($user->two_factor_expires_at)) {
            $this->issueTwoFactorCode($user);
            $user->refresh();
        }

        return view('auth.two-factor', [
            'adminUser' => $user,
            'otpCode' => (string) $user->two_factor_code,
            'expiresAt' => $user->two_factor_expires_at,
        ]);
    }

    public function verifyTwoFactor(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ]);

        $userId = (int) $request->session()->get('2fa:user_id', 0);
        $remember = (bool) $request->session()->get('2fa:remember', false);

        if ($userId <= 0) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi 2 langkah telah berakhir.']);
        }

        $user = $this->findAdminById($userId);
        if (! $user || ($user->role ?? null) !== 'admin') {
            return redirect()->route('login')->withErrors(['email' => 'Akun administrator tidak ditemukan.']);
        }

        if (! $user->two_factor_expires_at || now()->greaterThan($user->two_factor_expires_at)) {
            $this->issueTwoFactorCode($user);

            return back()->withErrors(['code' => 'Kode OTP sudah kedaluwarsa. Kode baru telah dibuatkan.']);
        }

        if (! hash_equals((string) $user->two_factor_code, (string) $request->string('code')->trim())) {
            return back()->withErrors(['code' => 'Kode verifikasi 2 langkah tidak valid.']);
        }

        $user->update([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ]);

        $request->session()->forget(['2fa:user_id', '2fa:remember', '2fa:passed']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Verifikasi 2 langkah berhasil. Selamat datang kembali, ' . $user->name . '!');
    }

    public function resendTwoFactor(Request $request): RedirectResponse
    {
        $userId = (int) $request->session()->get('2fa:user_id', 0);
        if ($userId <= 0) {
            return redirect()->route('login');
        }

        $user = $this->findAdminById($userId);
        if (! $user || ($user->role ?? null) !== 'admin') {
            return redirect()->route('login');
        }

        $this->issueTwoFactorCode($user);

        return back()->with('success', 'Kode verifikasi 2 langkah (OTP) baru telah diterbitkan.');
    }

    public function cancelTwoFactor(Request $request): RedirectResponse
    {
        $userId = (int) $request->session()->get('2fa:user_id', 0);
        if ($userId > 0) {
            ModelUser::where('id', $userId)->update([
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);
        }

        $request->session()->forget(['2fa:user_id', '2fa:remember', '2fa:passed']);

        return redirect()->route('login')->with('success', 'Proses verifikasi 2 langkah dibatalkan.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem SmartKebun.');
    }

    private function findAdminById(int $userId): ModelUser|User|null
    {
        $providerModel = config('auth.providers.users.model');
        if (is_string($providerModel) && class_exists($providerModel)) {
            return $providerModel::find($userId);
        }

        return ModelUser::find($userId) ?? User::find($userId);
    }

    private function issueTwoFactorCode(ModelUser|User|Authenticatable $user): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        $user->forceFill([
            'two_factor_code' => $code,
            'two_factor_expires_at' => $expiresAt,
        ])->save();

        Log::info("SmartKebun 2FA OTP untuk Admin ({$user->email}): {$code} (berlaku s/d {$expiresAt->toDateTimeString()})");
    }
}