@extends('layout.app')

@section('title', 'Data Attendance')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Data Attendance</h2>
            <p class="text-sm text-slate-500">Daftar lengkap riwayat kunjungan tamu.</p>
        </div>
        {{-- Tombol Export Data telah dihapus --}}
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Nama Tamu</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Keperluan</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Waktu</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($attendances as $item)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $item->name }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $item->purpose }}</td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4">
                        <a href="#" class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada data kunjungan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection