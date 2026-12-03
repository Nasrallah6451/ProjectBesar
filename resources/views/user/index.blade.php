@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('header', 'Kelola Pengguna')
@section('subtitle', 'Manajemen akun Admin dan Petugas SmartKebun.')

@section('content')
    <div class="lte-card overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 flex items-center justify-between gap-3">
            <h2 class="font-bold text-sm text-slate-800">Daftar Akun Pengguna (Admin &amp; Petugas)</h2>
            <a href="{{ route('user.create') }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-[13px] font-bold px-4 py-2 rounded-xl shadow-xs transition">
                <i class="fa-solid fa-user-plus text-xs"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-600 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Nama</th>
                        <th class="px-4 py-3 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap">Role</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 text-[13px]">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 font-bold text-slate-900 whitespace-nowrap">{{ $u->name }}</td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $u->email }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $u->role === 'admin' ? 'bg-emerald-100 text-emerald-800' : 'bg-teal-100 text-teal-800' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('user.edit', $u->id) }}" class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 font-bold text-xs transition">
                                        Edit
                                    </a>
                                    @if((int) auth()->id() !== (int) $u->id)
                                        <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus pengguna ini?')" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 font-bold text-xs transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada akun pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection