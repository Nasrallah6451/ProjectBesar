@extends('layout.app')

@section('title', 'Manajemen User')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Manajemen User</h2>
            <p class="text-sm text-slate-500">Kelola daftar admin dan petugas.</p>
        </div>
        <a href="{{ route('user.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-indigo-700">+ Tambah User</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Nama</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Email</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 text-sm font-bold">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-sm">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('user.edit', $user->id) }}" class="text-indigo-600">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection