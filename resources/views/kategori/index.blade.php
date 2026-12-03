@extends('layouts.app')

@section('title', 'Data Kategori')
@section('header', 'Data Kategori & Komoditas')
@section('subtitle', 'Mencantumkan seluruh kategori Data Kebun, Data Pertanian, dan Data Peternakan beserta komoditasnya.')

@section('content')
    <div class="space-y-5">
        <!-- Kartu Ringkasan Semua Kategori & Komoditas -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            @foreach($ringkasanKategori ?? [] as $kat)
                @php
                    $namaKat = (string) ($kat['kategori'] ?? 'Perkebunan');
                    $labelKat = (string) ($kat['label'] ?? $namaKat);
                    $komoditasList = is_array($kat['komoditas_bawaan'] ?? null) ? $kat['komoditas_bawaan'] : [];
                    $jmlData = (int) ($kat['jumlah_data'] ?? 0);
                    $totLuas = number_format((float) ($kat['total_luas'] ?? 0), 2);
                    $isActive = ($selectedKategori ?? '') === $namaKat;
                @endphp
                <div class="lte-card p-4 flex flex-col justify-between gap-3 {{ $isActive ? 'ring-2 ring-emerald-600' : '' }}">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">{{ $labelKat }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">{{ $namaKat }}</span>
                        </div>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ $jmlData }} <span class="text-xs font-semibold text-slate-500">Data Tercatat</span></p>
                        <p class="text-xs text-slate-500 mt-0.5">Total luas: <strong>{{ $totLuas }} Ha</strong></p>

                        <div class="mt-3 pt-2.5 border-t border-slate-100">
                            <p class="text-[11px] font-bold text-slate-600 mb-1.5">Komoditas:</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($komoditasList as $kom)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-semibold">{{ $kom }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('kategori.index', ['kategori' => $namaKat]) }}"
                           class="flex-1 text-center px-3 py-1.5 rounded-md text-xs font-bold transition {{ $isActive ? 'bg-emerald-600 text-white' : 'bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-800' }}">
                            Filter Kategori
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tabel Semua Data per Kategori -->
        <div class="lte-card overflow-hidden">
            <div class="lte-card-header">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-tags text-emerald-700 text-sm"></i>
                    <h2 class="font-bold text-sm text-slate-800">
                        Daftar Data {{ ($selectedKategori ?? '') !== '' ? '— ' . $selectedKategori : '(Semua Kategori)' }}
                    </h2>
                </div>
                @if(($selectedKategori ?? '') !== '')
                    <a href="{{ route('kategori.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                        Tampilkan Semua
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">Kode</th>
                            <th class="px-4 py-3 whitespace-nowrap">Nama Wilayah</th>
                            <th class="px-4 py-3 whitespace-nowrap">Komoditas</th>
                            <th class="px-4 py-3 whitespace-nowrap">Kategori</th>
                            <th class="px-4 py-3 whitespace-nowrap">Luas (Ha)</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 text-[13px]">
                        @forelse($semuaData ?? [] as $item)
                            @php
                                $kodeWilayah = (string) data_get($item, 'kode_wilayah', '-');
                                $namaWilayah = (string) data_get($item, 'nama_wilayah', '-');
                                $komoditas = (string) data_get($item, 'komoditas', '-');
                                $kategoriItem = (string) (data_get($item, 'kategori') ?: 'Perkebunan');
                                $luasHa = number_format((float) data_get($item, 'luas_hektar', 0), 2);
                                $statusItem = (string) data_get($item, 'status', '-');
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-bold text-emerald-800 whitespace-nowrap">{{ $kodeWilayah }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $namaWilayah }}</td>
                                <td class="px-4 py-3 text-slate-700 font-medium whitespace-nowrap">{{ $komoditas }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-teal-100 text-teal-800">
                                        {{ $kategoriItem }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-bold text-slate-800 whitespace-nowrap">{{ $luasHa }} Ha</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                        {{ $statusItem }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-[13px]">
                                    Belum ada data tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection