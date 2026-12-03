@extends('layouts.app')

@php
    $adminUser = $admin ?? auth()->user();
@endphp

@section('title', 'Informasi & Profil Admin')
@section('header', 'Informasi & Profil Admin')
@section('subtitle', 'UC-16: Lihat informasi sistem, detail profil admin, dan perbarui akun administrator.')

@section('content')
    <div class="space-y-6">
        <!-- Kartu Ringkasan Informasi Sistem -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div class="glass-panel p-5 rounded-2xl border border-white shadow-2xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Peran Aktif</span>
                <p class="text-xl sm:text-2xl font-extrabold text-emerald-800 mt-1.5 uppercase">{{ $adminUser?->role ?? 'admin' }}</p>
                <p class="text-xs text-slate-500 mt-1">Akses penuh wilayah &amp; pengguna</p>
            </div>

            <div class="glass-panel p-5 rounded-2xl border border-white shadow-2xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Wilayah &amp; Luas</span>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1.5">{{ $totalWilayah ?? 0 }} Wilayah • {{ number_format((float) ($totalLuas ?? 0), 2) }} Ha</p>
                <p class="text-xs text-emerald-700 font-medium mt-1">Data tersinkronisasi di database</p>
            </div>

            <div class="glass-panel p-5 rounded-2xl border border-white shadow-2xs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Akun Terdaftar</span>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1.5">{{ $totalUser ?? 0 }} Akun</p>
                <p class="text-xs text-slate-500 mt-1">Admin, petugas &amp; pengunjung</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Panel Lihat Informasi & Profil -->
            <div class="glass-panel p-6 rounded-2xl border border-white shadow-2xs space-y-5">
                <div class="flex items-center gap-3.5 pb-4 border-b border-slate-100">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-emerald-600 to-lime-500 text-white font-extrabold text-base flex items-center justify-center shadow-sm shrink-0">
                        {{ strtoupper(substr($adminUser?->name ?? 'AD', 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-extrabold text-base text-slate-900 truncate">{{ $adminUser?->name ?? 'Administrator' }}</h3>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-emerald-100 text-emerald-800 mt-1">
                            {{ $adminUser?->role ?? 'admin' }}
                        </span>
                    </div>
                </div>

                <dl class="space-y-3 text-[13px]">
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">ID Pengguna</dt>
                        <dd class="font-bold text-slate-800">#{{ $adminUser?->id ?? '-' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Email</dt>
                        <dd class="font-semibold text-slate-800 truncate">{{ $adminUser?->email ?? '-' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5 border-b border-slate-100">
                        <dt class="text-slate-500 font-medium">Aplikasi</dt>
                        <dd class="font-bold text-emerald-800">SmartKebun</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-1.5">
                        <dt class="text-slate-500 font-medium">Terdaftar Sejak</dt>
                        <dd class="font-semibold text-slate-700">{{ $adminUser?->created_at?->format('d M Y') ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="p-4 rounded-xl bg-emerald-50/80 border border-emerald-200/70 text-xs text-emerald-900 leading-relaxed">
                    <strong class="font-extrabold block mb-1">Informasi Hak Akses Admin:</strong>
                    Admin dapat mengelola data wilayah kebun, rekap laporan, serta mengelola akun pengguna (admin, petugas, dan pengunjung).
                </div>
            </div>

            <!-- Panel Perbarui Profil Admin -->
            <div class="lg:col-span-2 glass-panel p-6 sm:p-7 rounded-2xl border border-white shadow-2xs">
                <h3 class="font-extrabold text-base text-slate-900 mb-1">Perbarui Informasi Profil</h3>
                <p class="text-xs text-slate-500 mb-5">Ubah nama lengkap, email login, atau kata sandi akun admin Anda.</p>

                <form action="{{ route('admin.profil.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name', $adminUser?->name) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $adminUser?->email) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru (Opsional)</label>
                            <input id="password" type="password" name="password" placeholder="Minimal 6 karakter"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-5 py-2.5 rounded-xl shadow-2xs transition">
                            <i class="fa-solid fa-floppy-disk text-xs"></i>
                            <span>Simpan Perubahan Profil</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection