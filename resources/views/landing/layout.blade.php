<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home') - SmartKebun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f3f7f4] text-slate-800 antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden">

    <!-- Latar Belakang Foto Pertanian, Perkebunan & Peternakan -->
    <div class="fixed inset-0 z-0 pointer-events-none">
        <img
            src="{{ asset('images/pertanian-perkebunan.jpg') }}"
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80';"
            alt="Latar belakang SmartKebun"
            class="w-full h-full object-cover object-center opacity-15"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-[#f3f7f4]/90 via-[#f3f7f4]/85 to-[#e9f2ec]/95"></div>
    </div>

    <!-- Navbar -->
    <header class="relative z-20 bg-white/90 backdrop-blur border-b border-slate-200/80 sticky top-0">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('landing.index') }}" class="flex items-center gap-3 shrink-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-lime-500 text-white flex items-center justify-center shadow-md">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <div>
                    <span class="font-extrabold text-lg text-emerald-950 block leading-none">SmartKebun</span>
                    <span class="text-[11px] font-semibold text-emerald-700">Pendataan Wilayah Kebun</span>
                </div>
            </a>

            <!-- Menu Navigasi Beda Halaman: Home, Fitur, FAQ, Kontak -->
            <nav class="hidden md:flex items-center gap-7 text-sm font-bold text-slate-600">
                <a href="{{ route('landing.index') }}" class="transition {{ request()->routeIs('landing.index') ? 'text-emerald-700 underline decoration-2 underline-offset-8' : 'hover:text-emerald-700' }}">Home</a>
                <a href="{{ route('landing.fitur') }}" class="transition {{ request()->routeIs('landing.fitur') ? 'text-emerald-700 underline decoration-2 underline-offset-8' : 'hover:text-emerald-700' }}">Fitur</a>
                <a href="{{ route('landing.faq') }}" class="transition {{ request()->routeIs('landing.faq') ? 'text-emerald-700 underline decoration-2 underline-offset-8' : 'hover:text-emerald-700' }}">FAQ</a>
                <a href="{{ route('landing.kontak') }}" class="transition {{ request()->routeIs('landing.kontak') ? 'text-emerald-700 underline decoration-2 underline-offset-8' : 'hover:text-emerald-700' }}">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold px-4 py-2.5 rounded-xl shadow transition">
                        <span>Dashboard</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow transition">
                        <i class="fa-solid fa-right-to-bracket text-xs"></i>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>

        <!-- Menu Navigasi Mobile -->
        <div class="md:hidden border-t border-slate-100 bg-white/95 px-4 py-2.5 flex items-center justify-center gap-5 text-xs font-bold text-slate-600">
            <a href="{{ route('landing.index') }}" class="{{ request()->routeIs('landing.index') ? 'text-emerald-700' : 'hover:text-emerald-700' }}">Home</a>
            <a href="{{ route('landing.fitur') }}" class="{{ request()->routeIs('landing.fitur') ? 'text-emerald-700' : 'hover:text-emerald-700' }}">Fitur</a>
            <a href="{{ route('landing.faq') }}" class="{{ request()->routeIs('landing.faq') ? 'text-emerald-700' : 'hover:text-emerald-700' }}">FAQ</a>
            <a href="{{ route('landing.kontak') }}" class="{{ request()->routeIs('landing.kontak') ? 'text-emerald-700' : 'hover:text-emerald-700' }}">Kontak</a>
        </div>
    </header>

    <!-- Konten Halaman -->
    <main class="relative z-10 max-w-6xl mx-auto px-6 py-10 sm:py-12 flex-1 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative z-10 bg-emerald-950 text-emerald-200 py-6 mt-8">
        <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p>&copy; {{ date('Y') }} <strong class="text-white">SmartKebun</strong>. Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-5 font-semibold">
                <a href="{{ route('landing.index') }}" class="hover:text-white transition">Home</a>
                <a href="{{ route('landing.fitur') }}" class="hover:text-white transition">Fitur</a>
                <a href="{{ route('landing.faq') }}" class="hover:text-white transition">FAQ</a>
                <a href="{{ route('landing.kontak') }}" class="hover:text-white transition">Kontak</a>
            </div>
        </div>
    </footer>
</body>
</html>