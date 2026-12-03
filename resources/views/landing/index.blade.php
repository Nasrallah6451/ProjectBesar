<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartKebun — Sistem Pendataan Kebun, Pertanian &amp; Peternakan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .hero-surface {
            background-image:
                radial-gradient(circle at 85% 20%, rgba(163, 230, 53, 0.16), transparent 42%),
                linear-gradient(125deg, rgba(8, 26, 17, 0.94) 0%, rgba(15, 58, 39, 0.88) 58%, rgba(13, 148, 136, 0.72) 100%),
                url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-[#f4f7f5] text-slate-800 antialiased selection:bg-emerald-700 selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('landing.index') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-sm shrink-0">
                    <i class="fa-solid fa-seedling text-base"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold text-base text-slate-900 tracking-tight leading-none truncate">SmartKebun</span>
                        <span class="hidden sm:inline-block px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[10px] font-extrabold uppercase tracking-wider">v2.0</span>
                    </div>
                    <span class="block text-[11px] font-medium text-slate-500 mt-0.5 truncate">Kebun, Pertanian &amp; Peternakan</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-[13px] font-bold text-slate-600">
                <a href="{{ route('landing.index') }}" class="text-emerald-700">Home</a>
                <a href="#sektor" class="hover:text-emerald-700 transition">Sektor</a>
                <a href="{{ route('landing.fitur') }}" class="hover:text-emerald-700 transition">Fitur</a>
                <a href="{{ route('landing.faq') }}" class="hover:text-emerald-700 transition">FAQ</a>
                <a href="{{ route('landing.kontak') }}" class="hover:text-emerald-700 transition">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-[13px] font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                        <span>Dashboard</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-[13px] font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section + Mini App Preview -->
    <section class="pt-5 pb-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="hero-surface rounded-3xl overflow-hidden shadow-xl border border-emerald-950/20 px-6 py-10 sm:px-10 lg:px-12 lg:py-14 text-white">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    <!-- Kolom Kiri: Headline & Nilai Utama -->
                    <div class="lg:col-span-7 space-y-5">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur border border-white/15 text-xs font-bold text-emerald-100">
                            <span class="w-2 h-2 rounded-full bg-lime-400"></span>
                            <span>Operasional Kebun, Pertanian &amp; Peternakan</span>
                        </div>

                        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-[1.1]">
                            Pendataan &amp; Pemantauan Wilayah <span class="text-lime-300">SmartKebun</span>
                        </h1>

                        <p class="text-sm sm:text-[15px] text-emerald-50/90 leading-relaxed max-w-2xl">
                            Kelola luas area, komoditas, status operasional, dan rekap laporan secara terpusat dengan hak akses <strong>Admin</strong> dan <strong>Petugas</strong> serta verifikasi 2 langkah (2FA) untuk Admin.
                        </p>

                        <div class="pt-1 flex flex-wrap items-center gap-3 text-xs font-semibold text-emerald-100/90">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-black/25 border border-white/10">
                                <i class="fa-solid fa-check text-lime-300 text-[11px]"></i> 3 Sektor Terintegrasi
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-black/25 border border-white/10">
                                <i class="fa-solid fa-check text-lime-300 text-[11px]"></i> Akses Admin &amp; Petugas
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-black/25 border border-white/10">
                                <i class="fa-solid fa-check text-lime-300 text-[11px]"></i> 2FA OTP Admin
                            </span>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Cuplikan Panel Aplikasi -->
                    <div class="lg:col-span-5">
                        <div class="bg-white text-slate-800 rounded-2xl shadow-2xl border border-emerald-950/10 overflow-hidden">
                            <div class="px-4 py-3 bg-slate-900 text-white flex items-center justify-between border-b border-slate-800">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                                    <span class="ml-1.5 text-[11px] font-bold tracking-wide text-slate-300">Ringkasan Modul SmartKebun</span>
                                </div>
                                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300">Aktif</span>
                            </div>

                            <div class="p-4 sm:p-5 space-y-3.5">
                                <div class="p-3 rounded-xl bg-emerald-50/80 border border-emerald-200/70 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Data Kebun</p>
                                        <p class="text-xs font-bold text-slate-900 mt-0.5">Sawit, Kelapa, Kakao, Teh, Kopi</p>
                                    </div>
                                    <span class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-tree"></i>
                                    </span>
                                </div>

                                <div class="p-3 rounded-xl bg-teal-50/80 border border-teal-200/70 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-teal-700">Data Pertanian</p>
                                        <p class="text-xs font-bold text-slate-900 mt-0.5">Padi &amp; Gandum</p>
                                    </div>
                                    <span class="w-8 h-8 rounded-lg bg-teal-600 text-white flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-wheat-awn"></i>
                                    </span>
                                </div>

                                <div class="p-3 rounded-xl bg-lime-50/80 border border-lime-200/80 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-lime-800">Data Peternakan</p>
                                        <p class="text-xs font-bold text-slate-900 mt-0.5">Sapi, Lembu, Domba, Kambing</p>
                                    </div>
                                    <span class="w-8 h-8 rounded-lg bg-lime-600 text-white flex items-center justify-center text-xs shrink-0">
                                        <i class="fa-solid fa-cow"></i>
                                    </span>
                                </div>

                                <div class="pt-1 flex items-center justify-between gap-3">
                                    <span class="text-[11px] font-semibold text-slate-500">Rekap &amp; Export CSV tersedia</span>
                                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                                       class="inline-flex items-center gap-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold px-4 py-2 rounded-xl shadow-xs transition">
                                        <span>Mulai Kelola Data</span>
                                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 Kartu Sektor Utama -->
    <section id="sektor" class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-700">Sektor Operasional</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">
                        Tiga Bidang Data dalam Satu Ruang Kerja
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 max-w-md">
                    Setiap sektor memiliki komoditas, status, dan alur pendataan yang terpisah namun tersinkron dalam laporan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Data Kebun -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg border border-slate-200/80 transition flex flex-col">
                    <div class="h-44 overflow-hidden relative bg-emerald-950">
                        <img src="https://images.unsplash.com/photo-1598514983318-2f64f8f4796c?auto=format&fit=crop&w=900&q=80"
                             alt="Data Kebun SmartKebun"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300 opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-3 py-1 rounded-lg bg-emerald-700 text-white text-[11px] font-extrabold shadow">
                            Data Kebun
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="text-base font-extrabold text-slate-900">Perkebunan &amp; Blok Lahan</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pendataan blok, luas hektar, penanggung jawab, dan status untuk <strong>Sawit, Kelapa, Kakao, Teh, dan Kopi</strong>.
                            </p>
                        </div>
                        <a href="{{ auth()->check() ? route('kebun.index') : route('login') }}"
                           class="inline-flex items-center justify-between w-full px-4 py-2.5 rounded-xl bg-slate-50 hover:bg-emerald-700 text-slate-800 hover:text-white border border-slate-200/80 hover:border-emerald-700 text-xs font-extrabold transition">
                            <span>Buka Data Kebun</span>
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Data Pertanian -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg border border-slate-200/80 transition flex flex-col">
                    <div class="h-44 overflow-hidden relative bg-teal-950">
                        <img src="https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=900&q=80"
                             alt="Data Pertanian SmartKebun"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300 opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-3 py-1 rounded-lg bg-teal-700 text-white text-[11px] font-extrabold shadow">
                            Data Pertanian
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="text-base font-extrabold text-slate-900">Hamparan Tanaman Pangan</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pemantauan hamparan, luas area, dan status siklus tanam maupun panen untuk <strong>Padi dan Gandum</strong>.
                            </p>
                        </div>
                        <a href="{{ auth()->check() ? route('pertanian.index') : route('login') }}"
                           class="inline-flex items-center justify-between w-full px-4 py-2.5 rounded-xl bg-slate-50 hover:bg-teal-700 text-slate-800 hover:text-white border border-slate-200/80 hover:border-teal-700 text-xs font-extrabold transition">
                            <span>Buka Data Pertanian</span>
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Data Peternakan -->
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg border border-slate-200/80 transition flex flex-col">
                    <div class="h-44 overflow-hidden relative bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1500595046743-cd271d694d30?auto=format&fit=crop&w=900&q=80"
                             alt="Data Peternakan SmartKebun"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300 opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 px-3 py-1 rounded-lg bg-lime-700 text-white text-[11px] font-extrabold shadow">
                            Data Peternakan
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <h3 class="text-base font-extrabold text-slate-900">Kawasan &amp; Komoditas Ternak</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pencatatan kawasan dan status ternak khusus peternakan untuk <strong>Sapi, Lembu, Domba, dan Kambing</strong>.
                            </p>
                        </div>
                        <a href="{{ auth()->check() ? route('peternakan.index') : route('login') }}"
                           class="inline-flex items-center justify-between w-full px-4 py-2.5 rounded-xl bg-slate-50 hover:bg-lime-700 text-slate-800 hover:text-white border border-slate-200/80 hover:border-lime-700 text-xs font-extrabold transition">
                            <span>Buka Data Peternakan</span>
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Sistem -->
    <section class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 divide-y md:divide-y-0 md:divide-x divide-slate-200/70">
                <div class="space-y-2.5 pt-2 md:pt-0">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Peran Admin &amp; Petugas</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pemisahan tugas yang jelas antara <strong>Admin</strong> (kelola pengguna, penghapusan data &amp; pengaturan) dan <strong>Petugas</strong> (input &amp; pembaruan data harian).
                    </p>
                </div>

                <div class="space-y-2.5 pt-5 md:pt-0 md:pl-6">
                    <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Verifikasi 2 Langkah (2FA)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Keamanan tambahan dengan kode OTP 6 digit saat proses login akun <strong>Admin</strong> sebelum membuka dashboard utama.
                    </p>
                </div>

                <div class="space-y-2.5 pt-5 md:pt-0 md:pl-6">
                    <div class="w-10 h-10 rounded-xl bg-lime-100 text-lime-800 flex items-center justify-center">
                        <i class="fa-solid fa-file-csv"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Laporan &amp; Export CSV</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Saring rekap berdasarkan sektor, komoditas, atau status lalu cetak halaman atau unduh CSV kapan saja.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-6 px-4 sm:px-6 lg:px-8 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="font-semibold text-slate-700">
                SmartKebun &copy; {{ date('Y') }} — Sistem Pendataan Kebun, Pertanian &amp; Peternakan.
            </p>
            <div class="flex items-center gap-5">
                <a href="{{ route('landing.fitur') }}" class="hover:text-emerald-700 font-medium transition">Fitur</a>
                <a href="{{ route('landing.faq') }}" class="hover:text-emerald-700 font-medium transition">FAQ</a>
                <a href="{{ route('landing.kontak') }}" class="hover:text-emerald-700 font-medium transition">Kontak</a>
                <a href="{{ route('login') }}" class="hover:text-emerald-800 font-extrabold text-emerald-700 transition">Login</a>
            </div>
        </div>
    </footer>

</body>
</html>