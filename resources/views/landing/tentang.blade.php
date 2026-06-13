@extends('landing.layout')

@section('title', 'Tentang Aplikasi - Buku Tamu Digital')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
    <div>
        <span class="text-xs font-bold uppercase tracking-widest text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-lg">Tentang Aplikasi</span>
        <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mt-4 mb-6">Transformasi Digital untuk Efisiensi Pencatatan Tamu</h2>
        <p class="text-slate-600 leading-relaxed mb-4">
            Aplikasi <strong>BukuTamu</strong> dirancang untuk menggantikan sistem registrasi konvensional berbasis kertas menjadi logbook digital yang dinamis dan aman. Kami berfokus pada penyederhanaan alur kerja front-office di instansi maupun perusahaan.
        </p>
        <p class="text-slate-600 leading-relaxed mb-6">
            Melalui integrasi arsitektur database modern, setiap data pengunjung diproses secara instan untuk kebutuhan validasi operasional, analisis statistik, serta pelaporan log kunjungan yang transparan.
        </p>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2 font-semibold text-sm text-slate-700">
                <i class="fa-solid fa-circle-check text-indigo-600"></i> Paperless System
            </div>
            <div class="flex items-center gap-2 font-semibold text-sm text-slate-700">
                <i class="fa-solid fa-circle-check text-indigo-600"></i> Real-time Analytics
            </div>
        </div>
    </div>
    
    <div class="bg-white p-8 rounded-3xl border border-slate-200/60 shadow-sm relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-500/5 rounded-full blur-2xl"></div>
        <h3 class="text-xl font-bold text-slate-900 mb-4"><i class="fa-solid fa-layer-group text-indigo-600 mr-2"></i>Komitmen Layanan</h3>
        <blockquote class="text-sm text-slate-500 italic border-l-4 border-indigo-500 pl-4 my-4 leading-relaxed">
            "Menghadirkan kenyamanan bagi tamu dan memberikan kendali penuh serta akurasi data bagi manajemen internal perusahaan secara berkelanjutan."
        </blockquote>
        <div class="mt-6 pt-6 border-t border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-sm">GE</div>
            <div>
                <h5 class="text-sm font-bold text-slate-900">Guest Enterprise Team</h5>
                <p class="text-xs text-slate-400">Core Developer & IT Support</p>
            </div>
        </div>
    </div>
</div>
@endsection
