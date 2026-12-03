<?php

use App\Http\Controllers\Auth\ControllerAuth;
use App\Http\Controllers\Dashboard\ControllerDashboard;
use App\Http\Controllers\Master\ControllerProfilAdmin;
use App\Http\Controllers\Master\ControllerUser;
use App\Http\Controllers\Transaksi\ControllerKebun;
use App\Http\Controllers\Transaksi\ControllerLaporan;
use App\Models\ModelKebun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing.index'))->name('landing.index');
Route::get('/fitur', fn () => view('landing.fitur'))->name('landing.fitur');
Route::get('/faq', fn () => view('landing.faq'))->name('landing.faq');
Route::get('/kontak', fn () => view('landing.kontak'))->name('landing.kontak');

Route::post('/kontak', function (Request $request) {
    $request->validate([
        'nama' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255'],
        'subjek' => ['required', 'string', 'max:255'],
        'pesan' => ['required', 'string'],
    ]);

    return back()->with('success', 'Pesan Anda telah diterima. Tim SmartKebun akan segera menghubungi Anda.');
})->name('landing.kontak.send');

Route::middleware('guest')->group(function () {
    Route::get('/login', [ControllerAuth::class, 'showLogin'])->name('login');
    Route::post('/login', [ControllerAuth::class, 'login'])->name('login.post');

    Route::get('/two-factor', [ControllerAuth::class, 'showTwoFactor'])->name('two-factor.show');
    Route::post('/two-factor/verify', [ControllerAuth::class, 'verifyTwoFactor'])->name('two-factor.verify');
    Route::post('/two-factor/resend', [ControllerAuth::class, 'resendTwoFactor'])->name('two-factor.resend');
    Route::post('/two-factor/cancel', [ControllerAuth::class, 'cancelTwoFactor'])->name('two-factor.cancel');
});

Route::post('/logout', [ControllerAuth::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/dashboard', [ControllerDashboard::class, 'index'])->name('dashboard');

    Route::get('/kategori', function (Request $request) {
        $masterKategori = [
            'Perkebunan' => [
                'label' => 'Data Kebun',
                'komoditas' => ['Sawit', 'Kelapa', 'Kakao', 'Teh', 'Kopi'],
            ],
            'Pertanian' => [
                'label' => 'Data Pertanian',
                'komoditas' => ['Padi', 'Gandum'],
            ],
            'Peternakan' => [
                'label' => 'Data Peternakan',
                'komoditas' => ['Sapi', 'Lembu', 'Domba', 'Kambing'],
            ],
        ];

        $selectedKategori = $request->string('kategori')->toString();

        $ringkasanKategori = collect($masterKategori)->map(function ($info, $kat) {
            $items = ModelKebun::where('kategori', $kat)->get();

            return [
                'kategori' => $kat,
                'label' => $info['label'],
                'komoditas_bawaan' => $info['komoditas'],
                'jumlah_data' => $items->count(),
                'total_luas' => (float) $items->sum('luas_hektar'),
            ];
        })->values();

        $query = ModelKebun::with('penanggungJawab')->latest();
        if (array_key_exists($selectedKategori, $masterKategori)) {
            $query->where('kategori', $selectedKategori);
        }

        return view('kategori.index', [
            'masterKategori' => $masterKategori,
            'ringkasanKategori' => $ringkasanKategori,
            'semuaData' => $query->get(),
            'selectedKategori' => $selectedKategori,
        ]);
    })->name('kategori.index');

    Route::get('/kebun', [ControllerKebun::class, 'index'])->defaults('kategori', 'Perkebunan')->name('kebun.index');
    Route::get('/kebun/create', [ControllerKebun::class, 'create'])->defaults('kategori', 'Perkebunan')->name('kebun.create');
    Route::post('/kebun', [ControllerKebun::class, 'store'])->defaults('kategori', 'Perkebunan')->name('kebun.store');
    Route::get('/kebun/{id}/edit', [ControllerKebun::class, 'edit'])->defaults('kategori', 'Perkebunan')->name('kebun.edit');
    Route::put('/kebun/{id}', [ControllerKebun::class, 'update'])->defaults('kategori', 'Perkebunan')->name('kebun.update');

    Route::get('/pertanian', [ControllerKebun::class, 'index'])->defaults('kategori', 'Pertanian')->name('pertanian.index');
    Route::get('/pertanian/create', [ControllerKebun::class, 'create'])->defaults('kategori', 'Pertanian')->name('pertanian.create');
    Route::post('/pertanian', [ControllerKebun::class, 'store'])->defaults('kategori', 'Pertanian')->name('pertanian.store');
    Route::get('/pertanian/{id}/edit', [ControllerKebun::class, 'edit'])->defaults('kategori', 'Pertanian')->name('pertanian.edit');
    Route::put('/pertanian/{id}', [ControllerKebun::class, 'update'])->defaults('kategori', 'Pertanian')->name('pertanian.update');

    Route::get('/peternakan', [ControllerKebun::class, 'index'])->defaults('kategori', 'Peternakan')->name('peternakan.index');
    Route::get('/peternakan/create', [ControllerKebun::class, 'create'])->defaults('kategori', 'Peternakan')->name('peternakan.create');
    Route::post('/peternakan', [ControllerKebun::class, 'store'])->defaults('kategori', 'Peternakan')->name('peternakan.store');
    Route::get('/peternakan/{id}/edit', [ControllerKebun::class, 'edit'])->defaults('kategori', 'Peternakan')->name('peternakan.edit');
    Route::put('/peternakan/{id}', [ControllerKebun::class, 'update'])->defaults('kategori', 'Peternakan')->name('peternakan.update');

    Route::get('/laporan', [ControllerLaporan::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [ControllerLaporan::class, 'exportCsv'])->name('laporan.export');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/kebun/{id}', [ControllerKebun::class, 'destroy'])->defaults('kategori', 'Perkebunan')->name('kebun.destroy');
    Route::delete('/pertanian/{id}', [ControllerKebun::class, 'destroy'])->defaults('kategori', 'Pertanian')->name('pertanian.destroy');
    Route::delete('/peternakan/{id}', [ControllerKebun::class, 'destroy'])->defaults('kategori', 'Peternakan')->name('peternakan.destroy');

    Route::resource('user', ControllerUser::class);
    Route::get('/admin/profil', [ControllerProfilAdmin::class, 'index'])->name('admin.profil.index');
    Route::put('/admin/profil', [ControllerProfilAdmin::class, 'update'])->name('admin.profil.update');
    Route::put('/admin/profil/two-factor', [ControllerProfilAdmin::class, 'updateTwoFactor'])->name('admin.profil.two-factor');
});