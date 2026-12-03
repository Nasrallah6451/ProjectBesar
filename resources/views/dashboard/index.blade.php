@extends('layouts.app')

@php
    $currentUser = auth()->user();
    $role = $currentUser?->role ?? 'pengunjung';
    $items = $wilayahTerbaru ?? collect();
@endphp

@section('title', 'Dashboard')
@section('header', 'Dashboard SmartKebun')
@section('subtitle', 'Ringkasan data wilayah kebun pinang, kakao, kelapa, dan sawit beserta luas area.')

@section('content')
    <div class="space-y-5">
        <!-- Small Boxes (Statistik ala AdminLTE) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="rounded-lg bg-emerald-600 text-white shadow-sm overflow-hidden">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold leading-tight">{{ $totalWilayah ?? 0 }}</p>
                        <p class="text-xs font-semibold text-emerald-100 mt-0.5">Total Wilayah Kebun</p>
                    </div>
                    <i class="fa-solid fa-map-location-dot text-4xl text-black/15"></i>
                </div>
                <a href="{{ route('kebun.index') }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-[11px] font-bold text-emerald-50 transition">
                    Selengkapnya <i class="fa-solid fa-circle-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="rounded-lg bg-teal-600 text-white shadow-sm overflow-hidden">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold leading-tight">{{ number_format((float) ($totalLuas ?? 0), 2) }} <span class="text-sm font-bold">Ha</span></p>
                        <p class="text-xs font-semibold text-teal-100 mt-0.5">Total Luas Lahan</p>
                    </div>
                    <i class="fa-solid fa-maximize text-4xl text-black/15"></i>
                </div>
                <a href="{{ route('laporan.index') }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-[11px] font-bold text-teal-50 transition">
                    Lihat Rekap <i class="fa-solid fa-circle-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="rounded-lg bg-amber-600 text-white shadow-sm overflow-hidden">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold leading-tight">{{ $wilayahAktif ?? 0 }}</p>
                        <p class="text-xs font-semibold text-amber-100 mt-0.5">Wilayah Aktif</p>
                    </div>
                    <i class="fa-solid fa-seedling text-4xl text-black/15"></i>
                </div>
                <a href="{{ route('kebun.index', ['status' => 'Aktif']) }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-[11px] font-bold text-amber-50 transition">
                    Filter Aktif <i class="fa-solid fa-circle-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="rounded-lg bg-slate-700 text-white shadow-sm overflow-hidden">
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold leading-tight">{{ $totalUser ?? 0 }}</p>
                        <p class="text-xs font-semibold text-slate-200 mt-0.5">Pengguna Terdaftar</p>
                    </div>
                    <i class="fa-solid fa-users text-4xl text-black/20"></i>
                </div>
                @if($role === 'admin')
                    <a href="{{ route('user.index') }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-[11px] font-bold text-slate-100 transition">
                        Kelola Pengguna <i class="fa-solid fa-circle-arrow-right ml-1"></i>
                    </a>
                @else
                    <a href="{{ route('laporan.index') }}" class="block bg-black/15 hover:bg-black/25 px-4 py-1.5 text-[11px] font-bold text-slate-100 transition">
                        Buka Laporan <i class="fa-solid fa-circle-arrow-right ml-1"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Card Tabel Wilayah Kebun Terbaru ala AdminLTE -->
        <div class="lte-card">
            <div class="lte-card-header">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-table text-emerald-700 text-sm"></i>
                    <h2 class="font-bold text-sm text-slate-800">Wilayah Kebun Terbaru</h2>
                </div>

                <div class="flex items-center gap-2">
                    @if(in_array($role, ['admin', 'petugas'], true))
                        <a href="{{ route('kebun.create') }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-md transition">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>Tambah Wilayah</span>
                        </a>
                    @endif
                    <a href="{{ route('kebun.index') }}" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-md transition">
                        <span>Semua Data</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5 whitespace-nowrap">Kode</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Nama Wilayah</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Lokasi</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Luas</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Komoditas</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 text-[13px]">
                        @if(count($items) > 0)
                            @foreach($items as $item)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-4 py-2.5 font-bold text-emerald-800 whitespace-nowrap">{{ $item->kode_wilayah }}</td>
                                    <td class="px-4 py-2.5 font-semibold text-slate-900 whitespace-nowrap">{{ $item->nama_wilayah }}</td>
                                    <td class="px-4 py-2.5 text-slate-600 whitespace-nowrap">{{ $item->lokasi }}</td>
                                    <td class="px-4 py-2.5 font-bold text-slate-800 whitespace-nowrap">{{ number_format((float) $item->luas_hektar, 2) }} Ha</td>
                                    <td class="px-4 py-2.5 text-slate-700 whitespace-nowrap">{{ $item->komoditas }}</td>
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="px-4 py-7 text-center text-slate-400 text-xs">
                                    Belum ada data wilayah kebun yang tercatat.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="lte-card-footer flex items-center justify-between text-xs text-slate-500">
                <span>Menampilkan {{ count($items) }} data wilayah terbaru</span>
                <a href="{{ route('laporan.index') }}" class="font-bold text-emerald-700 hover:underline">Cetak / Export Laporan →</a>
            </div>
        </div>
    </div>
@endsection