<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur Sistem — SmartKebun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('landing.index') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/20 shrink-0">
                    <i class="fa-solid fa-seedling text-base"></i>
                </div>
                <div class="min-w-0">
                    <span class="block font-extrabold text-base text-slate-900 tracking-tight leading-none truncate">SmartKebun</span>
                    <span class="block text-[11px] font-semibold text-emerald-700 mt-0.5 truncate">Kebun, Pertanian &amp; Peternakan</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-xs sm:text-[13px] font-bold text-slate-600">
                <a href="{{ route('landing.index') }}" class="hover:text-emerald-700 transition">Home</a>
                <a href="{{ route('landing.fitur') }}" class="text-emerald-700">Fitur</a>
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

    <!-- Header Banner -->
    <section class="pt-8 pb-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto rounded-3xl bg-gradient-to-r from-[#0f2419] via-emerald-900 to-teal-800 text-white p-7 sm:p-11 shadow-xl">
            <div class="max-w-3xl space-y-3">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-extrabold uppercase tracking-wider text-lime-300">
                    <i class="fa-solid fa-grid-2"></i>
                    <span>Fitur &amp; Struktur Modul</span>
                </span>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight">
                    Dirancang untuk 3 Sektor &amp; 2 Peran Operasional
                </h1>
                <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                    Kelola <strong>Data Kebun</strong>, <strong>Data Pertanian</strong>, dan <strong>Data Peternakan</strong> secara terstruktur dengan hak akses <strong>Admin</strong> dan <strong>Petugas</strong> serta verifikasi 2 langkah (2FA) untuk Admin.
                </p>
            </div>
        </div>
    </section>

    <!-- Rincian 3 Sektor & Komoditas -->
    <section class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold">Data Kebun</span>
                    <i class="fa-solid fa-tree text-emerald-600 text-lg"></i>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900">Komoditas Perkebunan</h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    CRUD lengkap wilayah blok, luas area (Ha), penanggung jawab, dan status (<em>Aktif, Masa Tanam, Panen, Istirahat Lahan</em>).
                </p>
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach(['Sawit', 'Kelapa', 'Kakao', 'Teh', 'Kopi'] as $kom)
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 text-[11px] font-bold border border-emerald-200/60">{{ $kom }}</span>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-extrabold">Data Pertanian</span>
                    <i class="fa-solid fa-wheat-awn text-teal-600 text-lg"></i>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900">Komoditas Pertanian</h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    CRUD lengkap hamparan lahan, komoditas pangan, luas area, dan status siklus tanam maupun panen.
                </p>
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach(['Padi', 'Gandum'] as $kom)
                        <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 text-[11px] font-bold border border-teal-200/60">{{ $kom }}</span>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-lime-100 text-lime-900 text-xs font-extrabold">Data Peternakan</span>
                    <i class="fa-solid fa-cow text-lime-700 text-lg"></i>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900">Kawasan &amp; Komoditas Ternak</h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    CRUD lengkap kawasan ternak dengan status khusus peternakan (<em>Aktif, Masa Pembesaran, Siap Panen / Jual, Karantina / Pemulihan</em>).
                </p>
                <div class="flex flex-wrap gap-1.5 pt-1">
                    @foreach(['Sapi', 'Lembu', 'Domba', 'Kambing'] as $kom)
                        <span class="px-2.5 py-1 rounded-lg bg-lime-50 text-lime-900 text-[11px] font-bold border border-lime-200/70">{{ $kom }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Hak Akses 2 Peran & Keamanan -->
    <section class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Peran Admin + Verifikasi 2 Langkah (2FA)</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Memiliki akses penuh ke seluruh data kebun, pertanian, peternakan, data kategori, laporan, kelola pengguna, penghapusan data, serta perlindungan OTP 6 digit saat login.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900">Peran Petugas Lapangan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Fokus pada pencatatan dan pembaruan data harian pada Data Kebun, Data Pertanian, dan Data Peternakan, melihat data kategori, serta merekap laporan.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Bawah -->
    <section class="pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto rounded-2xl bg-emerald-50 border border-emerald-200 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Siap mencoba sistem SmartKebun?</h3>
                <p class="text-xs text-slate-600 mt-0.5">Masuk menggunakan akun Admin atau Petugas untuk mulai mengelola data.</p>
            </div>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-extrabold px-5 py-3 rounded-xl shadow-sm transition shrink-0">
                <i class="fa-solid fa-rocket"></i>
                <span>{{ auth()->check() ? 'Buka Dashboard' : 'Login' }}</span>
            </a>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 py-5 px-4 sm:px-6 lg:px-8 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="font-semibold text-slate-700">SmartKebun &copy; {{ date('Y') }}</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('landing.index') }}" class="hover:text-emerald-700">Home</a>
                <a href="{{ route('landing.faq') }}" class="hover:text-emerald-700">FAQ</a>
                <a href="{{ route('landing.kontak') }}" class="hover:text-emerald-700">Kontak</a>
            </div>
        </div>
    </footer>
</body>
</html>