<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Attendance Baru - BukuTamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link class="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <a href="/users" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-slate-800/50 hover:text-white">
                    <i class="fa-solid fa-users text-base"></i>
                    Kelola Data User
                </a>
                <a href="/attendances" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                    <i class="fa-solid fa-id-card-clip text-base"></i>
                    Kelola Attendance
                </a>
            </nav>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-red-500/10 text-red-400 hover:text-red-500 mt-auto">
                <i class="fa-solid fa-right-from-bracket text-base"></i>
                Keluar / Logout
            </a>
        </div>

        <div class="flex-1 p-8">
            <div class="mb-6">
                <a href="/attendances" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Attendance
                </a>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight mt-2">Catat Kunjungan Baru</h2>
                <p class="text-sm text-slate-500 mt-1">Masukkan data riwayat kehadiran tamu ke dalam log aplikasi BukuTamu.</p>
            </div>

            <div class="max-w-2xl bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <form action="/attendances" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="user_id" class="block text-xs font-bold uppercase tracking-wide text-slate-500 mb-2">Pilih Petugas / User</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-user-check text-sm"></i>
                            </span>
                            <select name="user_id" id="user_id" required 
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all text-sm bg-white appearance-none">
                                <option value="" disabled selected>-- Pilih Petugas yang Menjaga --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="nama_tamu" class="block text-xs font-bold uppercase tracking-wide text-slate-500 mb-2">Nama Tamu</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <i class="fa-solid fa-id-card text-sm"></i>
                            </span>
                            <input type="text" name="nama_tamu" id="nama_tamu" required placeholder="Masukkan nama lengkap tamu" 
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="keperluan" class="block text-xs font-bold uppercase tracking-wide text-slate-500 mb-2">Keperluan / Tujuan</label>
                        <div class="relative">
                            <span class="absolute top-3 left-4 text-slate-400">
                                <i class="fa-solid fa-comment-dots text-sm"></i>
                            </span>
                            <textarea name="keperluan" id="keperluan" rows="4" required placeholder="Tuliskan alasan atau keperluan kunjungan tamu..." 
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all text-sm resize-none"></textarea>
                        </div>
                    </div>

                    <div>
                        <label for="tanggal" class="block text-xs font-bold uppercase tracking-wide text-slate-500 mb-2">Tanggal Kunjungan</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <i class="fa-solid fa-calendar-day text-sm"></i>
                            </span>
                            <input type="date" name="tanggal" id="tanggal" required value="{{ date('Y-m-d') }}"
                                class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 transition-all text-sm text-slate-700">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="/attendances" class="px-5 py-2.5 rounded-xl font-semibold text-sm text-slate-600 hover:bg-slate-100 transition-all">Batal</a>
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm shadow-md shadow-indigo-600/10 hover:bg-indigo-700 transition-all">
                            Simpan Attendance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>