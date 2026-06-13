<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - BukuTamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#f8fafc] font-sans antialiased text-slate-800">

    <div class="flex min-h-screen">
        <div class="w-64 bg-[#0f172a] text-slate-400 flex flex-col p-4 shadow-xl">
            <div class="flex items-center gap-3 px-2 py-4 mb-6 border-b border-slate-800">
                <div class="bg-indigo-600 p-2 rounded-lg text-white shadow-md shadow-indigo-500/30">
                    <i class="fa-solid fa-layer-group text-lg"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold tracking-wide text-sm">BukuTamu</h1>
                    <span class="text-xs text-indigo-400 font-medium tracking-wider uppercase">Guest Enterprise</span>
                </div>
            </div>

            <span class="text-[10px] font-bold tracking-wider text-slate-500 uppercase px-2 mb-2">Main Menu</span>
            <nav class="space-y-1 flex-1">
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-slate-800/50 hover:text-white">
                    <i class="fa-solid fa-chart-pie text-base"></i>
                    Dashboard Overview
                </a>
                <a href="/user" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                    <i class="fa-solid fa-users text-base"></i>
                    Kelola Data User
                </a>
                <a href="/attendances" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-slate-800/50 hover:text-white">
                    <i class="fa-solid fa-id-card-clip text-base"></i>
                    Kelola Attendance
                </a>
            </nav>
        </div>

        <div class="flex-1 p-8">
            <div class="max-w-2xl mx-auto">
                <div class="mb-6">
                    <a href="/user" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-indigo-600 font-medium transition-colors mb-2">
                        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Manajemen User
                    </a>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Ubah Informasi Pengguna</h2>
                    <p class="text-sm text-slate-500 mt-1">Perbarui biodata akun, email, tingkat hak akses, atau kata sandi pengguna.</p>
                </div>

                @if($errors->any())
                <div class="mb-4 p-4 bg-rose-50 border border-rose-100 text-rose-700 text-sm rounded-xl">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="bg-white rounded-2xl border border-slate-100 shadow-xl p-6">
                    <form action="/user/{{ $user->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 font-medium text-slate-800">
                        </div>

                        <div class="mb-5">
                            <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 font-medium text-slate-800">
                        </div>

                        <div class="mb-5">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Hak Akses / Role</label>
                            <div class="flex gap-4">
                                <label class="flex-1 flex items-center justify-between p-3 rounded-xl border border-slate-200 cursor-pointer bg-slate-50 hover:bg-slate-100/50 transition-all">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-user-shield text-indigo-500 text-sm"></i>
                                        <span class="text-sm font-semibold text-slate-700">Admin</span>
                                    </div>
                                    <input type="radio" name="role" value="admin" {{ $user->role == 'admin' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 accent-indigo-600">
                                </label>
                                <label class="flex-1 flex items-center justify-between p-3 rounded-xl border border-slate-200 cursor-pointer bg-slate-50 hover:bg-slate-100/50 transition-all">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-user-gear text-emerald-500 text-sm"></i>
                                        <span class="text-sm font-semibold text-slate-700">Petugas</span>
                                    </div>
                                    <input type="radio" name="role" value="petugas" {{ $user->role == 'petugas' ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 accent-emerald-600">
                                </label>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Kata Sandi Baru (Opsional)</label>
                            <p class="text-[11px] text-slate-400 mb-2">*Biarkan kosong jika tidak ingin mengganti password lama.</p>
                            <input type="password" name="password" id="password" placeholder="Minimal 6 karakter"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 font-medium text-slate-800">
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <a href="/user" class="px-5 py-2.5 rounded-xl border border-slate-200 font-semibold text-sm text-slate-600 hover:bg-slate-50 transition-all">
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-md shadow-indigo-600/15 transition-all">
                                <i class="fa-solid fa-floppy-disk text-xs"></i> Perbarui User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>