@extends('layouts.app')

@php
    $adminUser = $admin ?? auth()->user();
    $namaAdmin = (string) ($adminUser->name ?? 'Administrator SmartKebun');
    $emailAdmin = (string) ($adminUser->email ?? '-');
    $idAdmin = (int) ($adminUser->id ?? 1);
    $terdaftarSejak = optional($adminUser->created_at ?? null)->format('d M Y') ?? '-';
    $twoFactorAktif = (bool) ($adminUser->two_factor_enabled ?? true);
    $kodeOtpAktif = (string) ($adminUser->two_factor_code ?? '-');
    $expiredOtp = optional($adminUser->two_factor_expires_at ?? null)->format('d M Y H:i') ?? '-';
    $inisial = strtoupper(substr($namaAdmin, 0, 2));
@endphp

@section('title', 'Informasi & Profil Admin')
@section('header', 'Informasi & Profil Admin')
@section('subtitle', 'Kelola profil administrator, keamanan verifikasi 2 langkah (2FA), dan ringkasan sistem SmartKebun.')

@section('content')
    <div class="space-y-6">
        <!-- Kartu Ringkasan Statistik (Tema AdminLTE + Agraris Modern) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <div class="lte-card p-5 bg-gradient-to-br from-emerald-50/90 via-white to-white border-l-4 border-l-emerald-600">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Peran Aktif</span>
                        <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">ADMIN</p>
                        <p class="text-xs text-slate-600 mt-1">Akses penuh data sektor, laporan &amp; pengguna</p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-sm shrink-0">
                        <i class="fa-solid fa-user-shield text-base"></i>
                    </div>
                </div>
            </div>

            <div class="lte-card p-5 bg-gradient-to-br from-teal-50/80 via-white to-white border-l-4 border-l-teal-600">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-teal-700">Total Data &amp; Luas</span>
                        <p class="text-xl sm:text-2xl font-black text-slate-900 mt-1">
                            {{ (int) ($totalWilayah ?? 0) }} Data <span class="text-slate-400 font-semibold">•</span> {{ number_format((float) ($totalLuas ?? 0), 2) }} <span class="text-sm font-bold text-slate-600">Ha</span>
                        </p>
                        <p class="text-xs text-emerald-700 font-semibold mt-1">
                            <i class="fa-solid fa-circle-check mr-1"></i>Kebun, Pertanian &amp; Peternakan tersinkron
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow-sm shrink-0">
                        <i class="fa-solid fa-seedling text-base"></i>
                    </div>
                </div>
            </div>

            <div class="lte-card p-5 bg-gradient-to-br from-lime-50/80 via-white to-white border-l-4 border-l-lime-600">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-lime-800">Total Akun Terdaftar</span>
                        <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ (int) ($totalAkun ?? 2) }} <span class="text-sm font-bold text-slate-500">Akun</span></p>
                        <p class="text-xs text-slate-600 mt-1">
                            {{ (int) ($jumlahAdmin ?? 1) }} Admin &amp; {{ (int) ($jumlahPetugas ?? 1) }} Petugas aktif
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-lime-600 text-white flex items-center justify-center shadow-sm shrink-0">
                        <i class="fa-solid fa-users text-base"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Utama: Detail Profil + Form Edit & Keamanan 2FA -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Kartu Detail Akun Admin -->
            <div class="lg:col-span-5 lte-card overflow-hidden">
                <div class="bg-gradient-to-r from-[#14281d] via-emerald-900 to-emerald-800 px-5 py-4 text-white flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/25 border border-emerald-300/30 text-emerald-100 font-black text-base flex items-center justify-center shrink-0">
                        {{ $inisial }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-extrabold text-sm sm:text-base truncate">{{ $namaAdmin }}</h2>
                        <span class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-400/20 text-emerald-200 border border-emerald-300/30">
                            <i class="fa-solid fa-shield text-[9px]"></i> Administrator
                        </span>
                    </div>
                </div>

                <div class="p-5 divide-y divide-slate-100 text-[13px]">
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-slate-500 font-medium">ID Pengguna</span>
                        <span class="font-extrabold text-slate-900">#{{ $idAdmin }}</span>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-slate-500 font-medium">Email Login</span>
                        <span class="font-semibold text-slate-800 truncate">{{ $emailAdmin }}</span>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-slate-500 font-medium">Aplikasi</span>
                        <span class="font-extrabold text-emerald-700">SmartKebun</span>
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-slate-500 font-medium">Verifikasi 2 Langkah</span>
                        @if($twoFactorAktif)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">Nonaktif</span>
                        @endif
                    </div>
                    <div class="py-3 flex items-center justify-between gap-4">
                        <span class="text-slate-500 font-medium">Terdaftar Sejak</span>
                        <span class="font-semibold text-slate-700">{{ $terdaftarSejak }}</span>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Profil + Pengaturan 2FA Admin -->
            <div class="lg:col-span-7 space-y-5">
                <!-- Form Perbarui Profil -->
                <div class="lte-card overflow-hidden">
                    <div class="lte-card-header bg-slate-50/70">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-user-pen text-emerald-700 text-sm"></i>
                            <h3 class="font-extrabold text-sm text-slate-800">Perbarui Informasi Profil</h3>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-400">Akun Utama</span>
                    </div>

                    <form action="{{ route('admin.profil.update') }}" method="POST" class="p-5 sm:p-6 space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $namaAdmin) }}" required
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $emailAdmin) }}" required
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru (Opsional)</label>
                                <input id="password" type="password" name="password" placeholder="Minimal 6 karakter"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="pt-1">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-5 py-2.5 rounded-lg shadow-xs transition">
                                <i class="fa-solid fa-floppy-disk text-xs"></i>
                                <span>Simpan Perubahan Profil</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Panel Verifikasi 2 Langkah (2FA) Khusus Admin -->
                <div class="lte-card overflow-hidden border border-emerald-200/80">
                    <div class="lte-card-header bg-gradient-to-r from-emerald-50 to-teal-50">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-emerald-700 text-sm"></i>
                            <h3 class="font-extrabold text-sm text-slate-900">Verifikasi 2 Langkah (2FA) Admin</h3>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $twoFactorAktif ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700' }}">
                            {{ $twoFactorAktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4">
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Saat fitur ini aktif, setiap kali akun <strong>Admin</strong> berhasil memasukkan email dan password saat login, sistem akan meminta <strong>kode OTP 6 digit</strong> sebelum membuka dashboard.
                        </p>

                        @if($twoFactorAktif)
                            <div class="p-4 rounded-xl bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-300">Kode OTP 2FA Saat Ini</p>
                                    <p class="text-2xl font-black tracking-[0.3em] text-white mt-0.5 select-all">{{ $kodeOtpAktif }}</p>
                                </div>
                                <div class="text-left sm:text-right text-xs text-slate-300">
                                    <p class="text-[11px] text-slate-400">Masa berlaku</p>
                                    <p class="font-semibold text-emerald-200">{{ $expiredOtp }}</p>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('admin.profil.two-factor') }}" method="POST" class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            @csrf
                            @method('PUT')

                            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" name="two_factor_enabled" value="1" {{ $twoFactorAktif ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span class="text-xs font-bold text-slate-800">Aktifkan Verifikasi 2 Langkah untuk Admin</span>
                            </label>

                            <div class="flex items-center gap-2">
                                @if($twoFactorAktif)
                                    <button type="submit" name="regenerate_code" value="1"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                                        <i class="fa-solid fa-rotate text-[11px]"></i>
                                        <span>Generate OTP Baru</span>
                                    </button>
                                @endif

                                <button type="submit"
                                        class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-lg transition">
                                    <i class="fa-solid fa-lock text-[11px]"></i>
                                    <span>Simpan Pengaturan 2FA</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection