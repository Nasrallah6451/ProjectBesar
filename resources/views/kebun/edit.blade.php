@extends('layouts.app')

@php
    $meta = $metaKategori ?? [
        'prefix' => 'kebun',
        'menu' => 'Data Kebun',
        'komoditas' => ['Sawit', 'Kelapa', 'Kakao', 'Teh', 'Kopi'],
        'status' => ['Aktif', 'Masa Tanam', 'Panen', 'Istirahat Lahan'],
    ];
    $prefix = $meta['prefix'];
    $komoditasList = $meta['komoditas'] ?? [];
    $statusList = $meta['status'] ?? ['Aktif'];
    $daftarPetugas = $petugasList ?? collect();
    $selectedUserId = (string) old('user_id', $kebun->user_id ?? '');
    $currentKomoditas = (string) old('komoditas', $kebun->komoditas ?? '');
    $currentStatus = (string) old('status', $kebun->status ?? ($statusList[0] ?? 'Aktif'));
@endphp

@section('title', 'Edit ' . $meta['menu'])
@section('header', 'Edit ' . $meta['menu'])
@section('subtitle', 'Perbarui data pada ' . $meta['menu'] . '.')

@section('content')
    <div class="max-w-3xl lte-card">
        <div class="lte-card-header">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-amber-600 text-sm"></i>
                <h2 class="font-bold text-sm text-slate-800">Form Edit {{ $meta['menu'] }} — {{ $kebun->kode_wilayah }}</h2>
            </div>
            <a href="{{ route($prefix . '.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                ← Kembali
            </a>
        </div>

        <form action="{{ route($prefix . '.update', $kebun->id) }}" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_wilayah" class="block text-xs font-bold text-slate-700 mb-1.5">Kode</label>
                    <input id="kode_wilayah" type="text" name="kode_wilayah" value="{{ old('kode_wilayah', $kebun->kode_wilayah) }}" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="nama_wilayah" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Wilayah / Kawasan</label>
                    <input id="nama_wilayah" type="text" name="nama_wilayah" value="{{ old('nama_wilayah', $kebun->nama_wilayah) }}" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="lokasi" class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi</label>
                    <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi', $kebun->lokasi) }}" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="luas_hektar" class="block text-xs font-bold text-slate-700 mb-1.5">Luas Area (Ha)</label>
                    <input id="luas_hektar" type="number" step="0.01" min="0.01" name="luas_hektar" value="{{ old('luas_hektar', $kebun->luas_hektar) }}" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="komoditas" class="block text-xs font-bold text-slate-700 mb-1.5">Komoditas</label>
                    <select id="komoditas" name="komoditas" required
                            class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @if($currentKomoditas !== '' && ! in_array($currentKomoditas, $komoditasList, true))
                            <option value="{{ $currentKomoditas }}" selected>{{ $currentKomoditas }}</option>
                        @endif
                        @foreach($komoditasList as $kom)
                            <option value="{{ $kom }}" {{ $currentKomoditas === $kom ? 'selected' : '' }}>{{ $kom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
                    <select id="status" name="status" required
                            class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @if($currentStatus !== '' && ! in_array($currentStatus, $statusList, true))
                            <option value="{{ $currentStatus }}" selected>{{ $currentStatus }}</option>
                        @endif
                        @foreach($statusList as $st)
                            <option value="{{ $st }}" {{ $currentStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="user_id" class="block text-xs font-bold text-slate-700 mb-1.5">Penanggung Jawab</label>
                <select id="user_id" name="user_id"
                        class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Tidak Diubah / Kosongkan --</option>
                    @foreach($daftarPetugas as $pt)
                        @php
                            $ptId = (string) ($pt->id ?? '');
                            $ptName = (string) ($pt->name ?? 'Pengguna');
                            $ptRole = strtoupper((string) ($pt->role ?? 'petugas'));
                        @endphp
                        @if($ptId !== '')
                            <option value="{{ $ptId }}" {{ $selectedUserId === $ptId ? 'selected' : '' }}>
                                {{ $ptName }} ({{ $ptRole }})
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div>
                <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">Catatan (Opsional)</label>
                <textarea id="catatan" name="catatan" rows="3"
                          class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('catatan', $kebun->catatan) }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-2.5">
                <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-5 py-2.5 rounded-md transition">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Perbarui</span>
                </button>
                <a href="{{ route($prefix . '.index') }}" class="px-4 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-[13px] font-semibold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection