<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BukuTamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased selection:bg-indigo-500 selection:text-white overflow-x-hidden">

    <div class="fixed top-[-10%] right-[-5%] w-[40rem] h-[40rem] bg-indigo-200/30 rounded-full blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] left-[20%] w-[30rem] h-[30rem] bg-emerald-100/40 rounded-full blur-[100px] pointer-events-none z-0"></div>

    <div class="min-h-screen flex flex-col md:flex-row relative z-10">
        
        <aside class="w-full md:w-72 bg-slate-900 text-slate-200 flex flex-col p-6 shadow-[4px_0_24px_rgba(15,23,42,0.08)] shrink-0">
            <div class="flex items-center gap-3.5 mb-8 pb-6 border-b border-slate-800/70">
                <div class="bg-gradient-to-tr from-indigo-600 to-violet-500 p-2.5 rounded-xl shadow-lg shadow-indigo-600/30 text-white">
                    <i class="fa-solid fa-layer-group text-xl"></i>
                </div>
                <div>
                    <h1 class="text-lg font-extrabold tracking-tight bg-gradient-to-r from-white to-slate-300 bg-clip-text text-transparent">BukuTamu</h1>
                    <span class="text-[10px] font-bold text-indigo-400 tracking-widest uppercase block mt-0.5">Guest Enterprise</span>
                </div>
            </div>

            <nav class="flex-1 space-y-1.5">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-4 mb-3">Main Menu</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3.5 px-4 py-3.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-xl font-semibold shadow-lg shadow-indigo-600/20 transition-all duration-300 transform active:scale-95">
                    <i class="fa-solid fa-chart-pie text-lg text-indigo-200"></i>
                    <span>Dashboard Overview</span>
                </a>
                
                <a href="{{ route('user.index') }}" class="flex items-center gap-3.5 px-4 py-3.5 text-slate-400 hover:bg-slate-800/50 hover:text-slate-100 rounded-xl font-medium transition-all duration-200 group">
                    <i class="fa-solid fa-users text-lg transition-all duration-300 group-hover:scale-110 group-hover:text-indigo-400"></i>
                    <span>Kelola Data User</span>
                </a>
                
                <a href="{{ route('attendances.index') }}" class="flex items-center gap-3.5 px-4 py-3.5 text-slate-400 hover:bg-slate-800/50 hover:text-slate-100 rounded-xl font-medium transition-all duration-200 group">
                    <i class="fa-solid fa-clipboard-user text-lg transition-all duration-300 group-hover:scale-110 group-hover:text-emerald-400"></i>
                    <span>Kelola Attendance</span>
                </a>
            </nav>

            <div class="pt-4 border-t border-slate-800/70 mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-100 flex items-center gap-3.5 px-4 py-3 text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-xl font-semibold transition-all duration-200 w-full text-left">
                        <i class="fa-solid fa-arrow-right-from-bracket text-lg"></i>
                        <span>Keluar / Logout</span>
                    </button>
                </form>
                <p class="text-[11px] text-slate-500 font-medium text-center mt-4">System Version 1.0 &copy; {{ date('Y') }}</p>
            </div>
        </aside>

        <main class="flex-1 p-6 md:p-10 lg:p-12 overflow-y-auto">
            
            <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">System Workspace</h2>
                    <p class="text-sm font-medium text-slate-500 mt-1">Halo, <b>{{ Auth::user()->name ?? 'Admin' }}</b>! Pantau performa pencatatan absensi di sini.</p>
                </div>
                <div class="flex items-center gap-2.5 bg-white/80 border border-slate-200/60 px-4 py-2 rounded-2xl shadow-[0_2px_12px_rgba(0,0,0,0.02)] backdrop-blur-md text-xs font-bold text-slate-600">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span>Monitoring Active</span>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                
                <div class="glass-card p-6 rounded-[28px] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-[0_15px_40px_rgba(99,102,241,0.1)] hover:border-indigo-100/80 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <div class="space-y-2.5">
                            <span class="text-xs font-extrabold text-slate-400 uppercase tracking-widest block">Total Pengguna</span>
                            <h3 class="text-5xl font-black text-slate-900 tracking-tight group-hover:text-indigo-600 transition-colors duration-300">
                                {{ $totalUser ?? 0 }}
                            </h3>
                            <span class="inline-flex items-center text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-xl">
                                <i class="fa-solid fa-shield-check text-[10px] mr-1.5"></i> Akun Terdaftar
                            </span>
                        </div>
                        <div class="bg-indigo-50/70 p-5 rounded-2xl text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white group-hover:shadow-lg group-hover:shadow-indigo-600/30 transition-all duration-300">
                            <i class="fa-solid fa-user-shield text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-[28px] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-[0_15px_40px_rgba(16,185,129,0.1)] hover:border-emerald-100/80 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <div class="space-y-2.5">
                            <span class="text-xs font-extrabold text-slate-400 uppercase tracking-widest block">Total Attendance</span>
                            <h3 class="text-5xl font-black text-slate-900 tracking-tight group-hover:text-emerald-600 transition-colors duration-300">
                                {{ $totalAttendance ?? 0 }}
                            </h3>
                            <span class="inline-flex items-center text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-xl">
                                <i class="fa-solid fa-chart-line text-[10px] mr-1.5"></i> Log Kunjungan
                            </span>
                        </div>
                        <div class="bg-emerald-50/70 p-5 rounded-2xl text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white group-hover:shadow-lg group-hover:shadow-emerald-600/30 transition-all duration-300">
                            <i class="fa-solid fa-id-badge text-2xl"></i>
                        </div>
                    </div>
                </div>

            </div>

            <div class="glass-card p-6 md:p-8 rounded-[32px] border border-white shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <div class="flex items-center gap-2.5 mb-6">
                    <div class="w-1.5 h-5 bg-indigo-600 rounded-full shadow-sm shadow-indigo-600/50"></div>
                    <h4 class="text-base font-extrabold text-slate-900 tracking-tight">Akses Navigasi Cepat</h4>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <a href="{{ route('user.index') }}" class="group flex items-center justify-between p-5 bg-white/50 hover:bg-white rounded-2xl border border-slate-100 hover:border-indigo-100 hover:shadow-[0_12px_24px_rgba(99,102,241,0.04)] transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="p-3.5 bg-slate-50 border border-slate-100 rounded-xl text-slate-500 group-hover:bg-indigo-50 group-hover:border-indigo-100 group-hover:text-indigo-600 shadow-sm transition-all duration-300">
                                <i class="fa-solid fa-users-gear text-lg"></i>
                            </div>
                            <div>
                                <span class="font-extrabold text-sm text-slate-800 block group-hover:text-indigo-600 transition-colors">Manajemen Akun</span>
                                <span class="text-xs font-medium text-slate-400 mt-0.5 block">Tambah & edit data data user aplikasi</span>
                            </div>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center opacity-0 group-hover:opacity-100 shadow-sm text-indigo-600 transition-all duration-300 transform group-hover:translate-x-1 group-hover:bg-indigo-600 group-hover:text-white">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </div>
                    </a>

                    <a href="{{ route('attendances.index') }}" class="group flex items-center justify-between p-5 bg-white/50 hover:bg-white rounded-2xl border border-slate-100 hover:border-emerald-100 hover:shadow-[0_12px_24px_rgba(16,185,129,0.04)] transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="p-3.5 bg-slate-50 border border-slate-100 rounded-xl text-slate-500 group-hover:bg-emerald-50 group-hover:border-emerald-100 group-hover:text-emerald-600 shadow-sm transition-all duration-300">
                                <i class="fa-solid fa-address-book text-lg"></i>
                            </div>
                            <div>
                                <span class="font-extrabold text-sm text-slate-800 block group-hover:text-emerald-600 transition-colors">Log Buku Tamu</span>
                                <span class="text-xs font-medium text-slate-400 mt-0.5 block">Rekap riwayat kunjungan tamu digital</span>
                            </div>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center opacity-0 group-hover:opacity-100 shadow-sm text-emerald-600 transition-all duration-300 transform group-hover:translate-x-1 group-hover:bg-emerald-600 group-hover:text-white">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </div>
                    </a>
                </div>
            </div>

        </main>
    </div>

</body>
</html>