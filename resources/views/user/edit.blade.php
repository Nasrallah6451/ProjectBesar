@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('header', 'Edit Pengguna')
@section('subtitle', 'Perbarui informasi atau peran akun pengguna.')

@section('content')
    <div class="max-w-2xl lte-card overflow-hidden">
        <div class="lte-card-header">
            <h2 class="font-bold text-sm text-slate-800">Form Edit Pengguna — {{ $user->name }}</h2>
            <a href="{{ route('user.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">← Kembali</a>
        </div>

        <form action="{{ route('user.update', $user->id) }}" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label for="role" class="block text-xs font-bold text-slate-700 mb-1.5">Role</label>
                <select id="role" name="role" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru (Opsional)</label>
                    <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password baru"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-2.5">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-5 py-2.5 rounded-xl transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('user.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-[13px] font-semibold">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection