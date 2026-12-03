<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ModelKebun;
use App\Models\ModelUser;
use Illuminate\View\View;

class ControllerDashboard extends Controller
{
    public function index(): View
    {
        $totalWilayah = ModelKebun::count();
        $totalLuas = (float) ModelKebun::sum('luas_hektar');
        $jumlahAktif = ModelKebun::where('status', 'Aktif')->count();
        $jumlahPengguna = ModelUser::whereIn('role', ['admin', 'petugas'])->count();
        $wilayahTerbaru = ModelKebun::with('penanggungJawab')->latest()->take(6)->get();

        return view('dashboard.index', compact(
            'totalWilayah',
            'totalLuas',
            'jumlahAktif',
            'jumlahPengguna',
            'wilayahTerbaru'
        ));
    }
}