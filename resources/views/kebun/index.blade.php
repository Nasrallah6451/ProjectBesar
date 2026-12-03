@extends('layouts.app')

@php
    $role = auth()->user()->role ?? 'petugas';
    $meta = $metaKategori ?? [
        'prefix' => 'kebun',
        'menu' => 'Data Kebun',
        'judul' => 'Pendataan Data Kebun',
        'subtitle' => 'Kelola data komoditas kebun.',
        'komoditas' => ['Sawit', 'Kelapa', 'Kakao', 'Teh', 'Kopi'],
        'status' => ['Aktif', 'Masa Tanam', 'Panen', 'Istirahat Lahan'],
    ];
    $prefix = $meta['prefix'];
    $komoditasOptions = $meta['komoditas'] ?? [];
    $statusOptions = $meta['status'] ?? ['Aktif'];
@endphp

@section('title', $meta['menu'])
@section('header', $meta['judul'])
@section('subtitle', $meta['subtitle'])

@section('content')
    <div class="lte-card overflow-hidden">
        <!-- Toolbar Filter & Tambah -->
        <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-col xl:flex-row xl:items-center justify-between gap-3.5">
            <form action="{{ route($prefix . '.index') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap gap-2.5 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama wilayah, lokasi, atau komoditas..."
                       class="flex-1 min-w-[200px] px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">

                <select name="komoditas" class="px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Komoditas</option>
                    @foreach($komoditasOptions as $kom)
                        <option value="{{ $kom }}" {{ request('komoditas') === $kom ? 'selected' : '' }}>{{ $kom }}</option>
                    @endforeach
                </select>

                <select name="status" class="px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    @foreach($statusOptions as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 rounded-md bg-slate-800 hover:bg-slate-900 text-white text-[13px] font-bold transition shrink-0">
                    Filter
                </button>

                @if(request()->filled('search') || request()->filled('komoditas') || request()->filled('status'))
                    <a href="{{ route($prefix . '.index') }}" class="px-3.5 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-[13px] font-semibold transition text-center shrink-0">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route($prefix . '.create') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-4 py-2 rounded-md shadow-2xs transition shrink-0">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah {{ $meta['menu'] }}</span>
            </a>
        </div>

        <!-- Tabel CRUD -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Kode</th>
                        <th class="px-4 py-3 whitespace-nowrap">Nama Wilayah</th>
                        <th class="px-4 py-3 whitespace-nowrap">Lokasi</th>
                        <th class="px-4 py-3 whitespace-nowrap">Luas (Ha)</th>
                        <th class="px-4 py-3 whitespace-nowrap">Komoditas</th>
                        <th class="px-4 py-3 whitespace-nowrap">Penanggung Jawab</th>
                        <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 text-[13px]">
                    @forelse($kebuns as $kebun)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 font-bold text-emerald-800 whitespace-nowrap">{{ $kebun->kode_wilayah }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $kebun->nama_wilayah }}</td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $kebun->lokasi }}</td>
                            <td class="px-4 py-3 font-bold text-slate-800 whitespace-nowrap">{{ number_format((float) $kebun->luas_hektar, 2) }} Ha</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-teal-100 text-teal-800">
                                    {{ $kebun->komoditas }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $kebun->penanggungJawab->name ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                    {{ $kebun->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route($prefix . '.edit', $kebun->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-amber-50 text-amber-700 hover:bg-amber-100 font-bold text-xs transition">
                                        <i class="fa-solid fa-pen text-[10px]"></i> Edit
                                    </a>
                                    @if($role === 'admin')
                                        <form action="{{ route($prefix . '.destroy', $kebun->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus data ini?')" class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-rose-50 text-rose-700 hover:bg-rose-100 font-bold text-xs transition">
                                                <i class="fa-solid fa-trash text-[10px]"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-400 text-[13px]">
                                Belum ada data pada {{ $meta['menu'] }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="lte-card-footer flex items-center justify-between text-xs text-slate-500">
            <span>Total data: <strong>{{ $kebuns->count() }}</strong></span>
            <span>Total luas: <strong>{{ number_format((float) $kebuns->sum('luas_hektar'), 2) }} Ha</strong></span>
        </div>
    </div>
@endsection