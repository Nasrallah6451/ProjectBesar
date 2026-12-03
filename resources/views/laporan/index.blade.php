@extends('layouts.app')

@php
    $daftarKategori = ['Perkebunan', 'Pertanian', 'Peternakan'];
    $daftarKomoditas = ['Sawit', 'Kelapa', 'Kakao', 'Teh', 'Kopi', 'Padi', 'Gandum', 'Sapi', 'Lembu', 'Domba', 'Kambing'];
    $daftarStatus = [
        'Aktif',
        'Masa Tanam',
        'Panen',
        'Istirahat Lahan',
        'Masa Pembesaran',
        'Siap Panen / Jual',
        'Karantina / Pemulihan',
    ];

    $selectedKategori = (string) request('kategori', '');
    $selectedKomoditas = (string) request('komoditas', '');
    $selectedStatus = (string) request('status', '');

    $totalWilayahAngka = (int) ($totalWilayah ?? 0);
    $totalLuasAngka = (float) ($totalLuas ?? 0);
    $listRekapKomoditas = is_countable($rekapKomoditas ?? null) ? $rekapKomoditas : [];
    $listRekapStatus = is_countable($rekapStatus ?? null) ? $rekapStatus : [];
    $listKebuns = is_countable($kebuns ?? null) ? $kebuns : [];
    $jumlahKomoditas = is_countable($rekapKomoditas ?? null) ? count($rekapKomoditas) : 0;

    $exportParams = array_filter([
        'kategori' => $selectedKategori,
        'komoditas' => $selectedKomoditas,
        'status' => $selectedStatus,
    ], fn ($val) => $val !== '');
@endphp

@section('title', 'Rekap Laporan')
@section('header', 'Rekap Laporan Kebun, Pertanian & Peternakan')
@section('subtitle', 'Ringkasan rekapitulasi data berdasarkan kategori, komoditas, status, dan luas area.')

@section('content')
    <div class="space-y-6">
        <!-- Filter & Tombol Rekap / Cetak / Export -->
        <div class="lte-card p-4 sm:p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap gap-2.5 flex-1">
                <select name="kategori" class="px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Kategori</option>
                    @foreach($daftarKategori as $kat)
                        <option value="{{ $kat }}" {{ $selectedKategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>

                <select name="komoditas" class="px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Komoditas</option>
                    @foreach($daftarKomoditas as $kom)
                        <option value="{{ $kom }}" {{ $selectedKomoditas === $kom ? 'selected' : '' }}>{{ $kom }}</option>
                    @endforeach
                </select>

                <select name="status" class="px-3.5 py-2 rounded-md border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    @foreach($daftarStatus as $st)
                        <option value="{{ $st }}" {{ $selectedStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 rounded-md bg-slate-800 hover:bg-slate-900 text-white text-[13px] font-bold transition shrink-0">
                    Rekap Data
                </button>

                @if($selectedKategori !== '' || $selectedKomoditas !== '' || $selectedStatus !== '')
                    <a href="{{ route('laporan.index') }}" class="px-4 py-2 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-slate-600 text-[13px] font-semibold transition text-center shrink-0">
                        Reset
                    </a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('laporan.export', $exportParams) }}"
                   class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-4 py-2 rounded-md shadow-2xs transition">
                    <i class="fa-solid fa-file-csv text-xs"></i>
                    <span>Export CSV</span>
                </a>

                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 text-[13px] font-bold px-4 py-2 rounded-md shadow-2xs transition">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>Cetak Laporan</span>
                </button>
            </div>
        </div>

        <!-- Ringkasan Angka Rekap -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <div class="lte-card p-5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Data Terekap</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">{{ $totalWilayahAngka }}</p>
                <p class="text-xs text-emerald-700 font-medium mt-1">Data sesuai filter aktif</p>
            </div>

            <div class="lte-card p-5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Luas Area</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">{{ number_format($totalLuasAngka, 2) }} <span class="text-sm font-bold text-slate-500">Ha</span></p>
                <p class="text-xs text-teal-700 font-medium mt-1">Akumulasi luas seluruh kategori</p>
            </div>

            <div class="lte-card p-5">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jumlah Komoditas</span>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">{{ $jumlahKomoditas }}</p>
                <p class="text-xs text-lime-700 font-medium mt-1">Jenis komoditas pada rekap</p>
            </div>
        </div>

        <!-- Rekap per Komoditas & Rekap per Status -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="lte-card overflow-hidden">
                <div class="lte-card-header">
                    <h3 class="font-bold text-sm text-slate-900">Rekapitulasi per Komoditas</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-2.5 whitespace-nowrap">Komoditas</th>
                                <th class="px-4 py-2.5 whitespace-nowrap">Jumlah Data</th>
                                <th class="px-4 py-2.5 text-right whitespace-nowrap">Total Luas (Ha)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70 text-[13px]">
                            @forelse($listRekapKomoditas as $row)
                                @php
                                    $rowKomoditas = (string) data_get($row, 'komoditas', '-');
                                    $rowJumlah = (int) data_get($row, 'jumlah_wilayah', 0);
                                    $rowLuas = (float) data_get($row, 'total_luas', 0);
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2.5 font-semibold text-slate-900 whitespace-nowrap">{{ $rowKomoditas }}</td>
                                    <td class="px-4 py-2.5 text-slate-600 whitespace-nowrap">{{ $rowJumlah }} data</td>
                                    <td class="px-4 py-2.5 text-right font-bold text-emerald-800 whitespace-nowrap">{{ number_format($rowLuas, 2) }} Ha</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-slate-400">Belum ada data rekap komoditas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lte-card overflow-hidden">
                <div class="lte-card-header">
                    <h3 class="font-bold text-sm text-slate-900">Rekapitulasi per Status</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-2.5 whitespace-nowrap">Status</th>
                                <th class="px-4 py-2.5 whitespace-nowrap">Jumlah Data</th>
                                <th class="px-4 py-2.5 text-right whitespace-nowrap">Total Luas (Ha)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70 text-[13px]">
                            @forelse($listRekapStatus as $row)
                                @php
                                    $rowStatus = (string) data_get($row, 'status', '-');
                                    $rowJumlah = (int) data_get($row, 'jumlah_wilayah', 0);
                                    $rowLuas = (float) data_get($row, 'total_luas', 0);
                                @endphp
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2.5 whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                            {{ $rowStatus }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-slate-600 whitespace-nowrap">{{ $rowJumlah }} data</td>
                                    <td class="px-4 py-2.5 text-right font-bold text-slate-800 whitespace-nowrap">{{ number_format($rowLuas, 2) }} Ha</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-slate-400">Belum ada data rekap status.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Data -->
        <div class="lte-card overflow-hidden">
            <div class="lte-card-header">
                <div>
                    <h3 class="font-bold text-sm sm:text-base text-slate-900">Rincian Laporan Data</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar lengkap data kebun, pertanian, dan peternakan yang masuk ke dalam rekap laporan.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">Kode</th>
                            <th class="px-4 py-3 whitespace-nowrap">Nama Wilayah / Kawasan</th>
                            <th class="px-4 py-3 whitespace-nowrap">Lokasi</th>
                            <th class="px-4 py-3 whitespace-nowrap">Luas (Ha)</th>
                            <th class="px-4 py-3 whitespace-nowrap">Kategori</th>
                            <th class="px-4 py-3 whitespace-nowrap">Komoditas</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 whitespace-nowrap">Penanggung Jawab</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 text-[13px]">
                        @forelse($listKebuns as $kebun)
                            @php
                                $kode = (string) data_get($kebun, 'kode_wilayah', '-');
                                $nama = (string) data_get($kebun, 'nama_wilayah', '-');
                                $lokasi = (string) data_get($kebun, 'lokasi', '-');
                                $luas = (float) data_get($kebun, 'luas_hektar', 0);
                                $kategori = (string) (data_get($kebun, 'kategori') ?: 'Perkebunan');
                                $komoditas = (string) data_get($kebun, 'komoditas', '-');
                                $status = (string) data_get($kebun, 'status', '-');
                                $pj = (string) data_get($kebun, 'penanggungJawab.name', '-');
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-bold text-emerald-800 whitespace-nowrap">{{ $kode }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $nama }}</td>
                                <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $lokasi }}</td>
                                <td class="px-4 py-3 font-bold text-slate-800 whitespace-nowrap">{{ number_format($luas, 2) }} Ha</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-teal-100 text-teal-800">
                                        {{ $kategori }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-700 font-medium whitespace-nowrap">{{ $komoditas }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $pj }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-slate-400">Tidak ada data untuk direkap.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection