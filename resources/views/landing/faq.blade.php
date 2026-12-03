<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ — SmartKebun</title>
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
                <a href="{{ route('landing.fitur') }}" class="hover:text-emerald-700 transition">Fitur</a>
                <a href="{{ route('landing.faq') }}" class="text-emerald-700">FAQ</a>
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

    <!-- Header -->
    <section class="pt-8 pb-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider">
                Pusat Bantuan
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Informasi singkat mengenai kategori data, peran pengguna, verifikasi 2 langkah (2FA), dan laporan di SmartKebun.
            </p>
        </div>
    </section>

    <!-- Daftar FAQ -->
    <section class="pb-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-2">
                <h2 class="font-extrabold text-sm sm:text-base text-slate-900">1. Apa saja kategori dan komoditas yang dikelola di SmartKebun?</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    SmartKebun mengelola tiga kategori utama: <strong>Data Kebun</strong> (Sawit, Kelapa, Kakao, Teh, Kopi), <strong>Data Pertanian</strong> (Padi, Gandum), dan <strong>Data Peternakan</strong> (Sapi, Lembu, Domba, Kambing), lengkap dengan halaman <strong>Data Kategori</strong> yang merangkum semuanya.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-2">
                <h2 class="font-extrabold text-sm sm:text-base text-slate-900">2. Peran apa saja yang tersedia di dalam sistem?</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Sistem menggunakan dua peran utama: <strong>Admin</strong> (akses penuh termasuk kelola akun, penghapusan data, serta pengaturan profil &amp; keamanan) dan <strong>Petugas</strong> (pendataan serta pembaruan data operasional pada tiap sektor dan rekap laporan).
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-2">
                <h2 class="font-extrabold text-sm sm:text-base text-slate-900">3. Bagaimana cara kerja Verifikasi 2 Langkah (2FA) untuk Admin?</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Saat 2FA aktif pada akun <strong>Admin</strong>, setelah email dan password diverifikasi, sistem akan meminta <strong>kode OTP 6 digit</strong> pada halaman verifikasi 2 langkah sebelum masuk ke dashboard. Admin juga dapat mengatur status 2FA dan menerbitkan kode baru di menu <strong>Informasi &amp; Profil</strong>.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-2">
                <h2 class="font-extrabold text-sm sm:text-base text-slate-900">4. Apakah data laporan bisa dicetak atau diunduh ke CSV?</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Ya. Pada menu <strong>Laporan</strong>, pengguna dapat menyaring data berdasarkan kategori, komoditas, atau status, lalu mencetak halaman atau mengunduh rekap dalam format <strong>CSV</strong>.
                </p>
            </div>

            <!-- CTA -->
            <div class="pt-2 rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-700 text-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
                <div>
                    <h3 class="font-extrabold text-base">Masih ada pertanyaan lain?</h3>
                    <p class="text-xs text-emerald-100 mt-0.5">Kirim pesan langsung melalui halaman kontak atau masuk ke aplikasi.</p>
                </div>
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('landing.kontak') }}" class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition">
                        Hubungi Kontak
                    </a>
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="px-4 py-2.5 rounded-xl bg-lime-400 hover:bg-lime-300 text-slate-950 text-xs font-extrabold transition">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 py-5 px-4 sm:px-6 lg:px-8 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="font-semibold text-slate-700">SmartKebun &copy; {{ date('Y') }}</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('landing.index') }}" class="hover:text-emerald-700">Home</a>
                <a href="{{ route('landing.fitur') }}" class="hover:text-emerald-700">Fitur</a>
                <a href="{{ route('landing.kontak') }}" class="hover:text-emerald-700">Kontak</a>
            </div>
        </div>
    </footer>
</body>
</html>