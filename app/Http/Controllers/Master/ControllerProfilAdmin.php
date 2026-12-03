<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelKebun;
use App\Models\ModelUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ControllerProfilAdmin extends Controller
{
    public function index(): View
    {
        /** @var ModelUser $admin */
        $admin = Auth::user();

        $totalWilayah = ModelKebun::count();
        $totalLuas = (float) ModelKebun::sum('luas_hektar');
        $totalAkun = ModelUser::whereIn('role', ['admin', 'petugas'])->count();
        $jumlahAdmin = ModelUser::where('role', 'admin')->count();
        $jumlahPetugas = ModelUser::where('role', 'petugas')->count();

        if ((bool) ($admin->two_factor_enabled ?? true) && (! $admin->two_factor_code || ! $admin->two_factor_expires_at || now()->greaterThan($admin->two_factor_expires_at))) {
            $admin->update([
                'two_factor_code' => str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT),
                'two_factor_expires_at' => now()->addMinutes(10),
            ]);
            $admin->refresh();
        }

        return view('admin.profil.index', compact(
            'admin',
            'totalWilayah',
            'totalLuas',
            'totalAkun',
            'jumlahAdmin',
            'jumlahPetugas'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var ModelUser $admin */
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $admin->update($payload);

        return back()->with('success', 'Informasi profil administrator berhasil diperbarui.');
    }

    public function updateTwoFactor(Request $request): RedirectResponse
    {
        /** @var ModelUser $admin */
        $admin = Auth::user();

        $enabled = $request->boolean('two_factor_enabled');
        $regenerate = $request->boolean('regenerate_code');

        if (! $enabled) {
            $admin->update([
                'two_factor_enabled' => false,
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);

            return back()->with('success', 'Verifikasi 2 langkah (2FA) untuk akun Admin dinonaktifkan.');
        }

        $code = ($regenerate || ! $admin->two_factor_code)
            ? str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT)
            : $admin->two_factor_code;

        $admin->update([
            'two_factor_enabled' => true,
            'two_factor_code' => $code,
            'two_factor_expires_at' => now()->addMinutes(10),
        ]);

        return back()->with('success', 'Verifikasi 2 langkah (2FA) aktif dan kode OTP 6 digit telah diperbarui.');
    }
}