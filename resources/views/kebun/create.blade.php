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
    $selectedUserId = (string) old('user_id', '');
    $defaultKomoditas = $komoditasList[0] ?? '';
    $defaultStatus = $statusList[0] ?? 'Aktif';
@endphp

@section('title', 'Tambah ' . $meta['menu'])
@section('header', 'Tambah ' . $meta['menu'])
@section('subtitle', 'Catat data baru pada ' . $meta['menu'] . '.')

@section('content')
    <div class="max-w-3xl lte-card">
        <div class="lte-card-header">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-emerald-700 text-sm"></i>
                <h2 class="font-bold text-sm text-slate-800">Form Tambah {{ $meta['menu'] }}</h2>
            </div>
            <a href="{{ route($prefix . '.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                ← Kembali
            </a>
        </div>

        <form action="{{ route($prefix . '.store') }}" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_wilayah" class="block text-xs font-bold text-slate-700 mb-1.5">Kode</label>
                    <input id="kode_wilayah" type="text" name="kode_wilayah" value="{{ old('kode_wilayah') }}"
                           placeholder="Contoh: PTK-SPI-05" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="nama_wilayah" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Wilayah / Kawasan</label>
                    <input id="nama_wilayah" type="text" name="nama_wilayah" value="{{ old('nama_wilayah') }}"
                           placeholder="Contoh: Kawasan Ternak Sapi Blok A" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="lokasi" class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi</label>
                    <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}"
                           placeholder="Contoh: Kec. Lubuk Pakam, Deli Serdang" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="luas_hektar" class="block text-xs font-bold text-slate-700 mb-1.5">Luas Area (Ha)</label>
                    <input id="luas_hektar" type="number" step="0.01" min="0.01" name="luas_hektar" value="{{ old('luas_hektar') }}"
                           placeholder="Contoh: 5.50" required
                           class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="komoditas" class="block text-xs font-bold text-slate-700 mb-1.5">Komoditas</label>
                    <select id="komoditas" name="komoditas" required
                            class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($komoditasList as $kom)
                            <option value="{{ $kom }}" {{ old('komoditas', $defaultKomoditas) === $kom ? 'selected' : '' }}>{{ $kom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
                    <select id="status" name="status" required
                            class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($statusList as $st)
                            <option value="{{ $st }}" {{ old('status', $defaultStatus) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="user_id" class="block text-xs font-bold text-slate-700 mb-1.5">Penanggung Jawab</label>
                <select id="user_id" name="user_id"
                        class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Otomatis (Akun Saat Ini) --</option>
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
                <textarea id="catatan" name="catatan" rows="3" placeholder="Catatan kondisi area, kandang, atau komoditas..."
                          class="w-full px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('catatan') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-2.5">
                <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-5 py-2.5 rounded-md transition">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Simpan</span>
                </button>
                <a href="{{ route($prefix . '.index') }}" class="px-4 py-2.5 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-[13px] font-semibold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection