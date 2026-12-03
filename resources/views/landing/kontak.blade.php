<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak — SmartKebun</title>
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
                <a href="{{ route('landing.faq') }}" class="hover:text-emerald-700 transition">FAQ</a>
                <a href="{{ route('landing.kontak') }}" class="text-emerald-700">Kontak</a>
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

    <!-- Konten Kontak -->
    <section class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Info Samping -->
            <div class="lg:col-span-5 space-y-5">
                <div class="rounded-3xl bg-gradient-to-br from-[#0f2419] via-emerald-900 to-teal-800 text-white p-6 sm:p-8 shadow-xl space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-lime-300 text-[11px] font-extrabold uppercase tracking-wider">
                        Kontak SmartKebun
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight">
                        Hubungi Tim Pendataan Operasional
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">
                        Butuh bantuan terkait pengelolaan data kebun, pertanian, peternakan, atau akses akun Admin dan Petugas? Kirimkan pesan Anda di formulir ini.
                    </p>

                    <div class="pt-3 border-t border-white/15 space-y-3 text-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-lime-300 shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <span>admin@smartkebun.id</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-lime-300 shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <span>Deli Serdang, Sumatera Utara</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Pesan -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Kirim Pesan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Isi data di bawah ini untuk menyampaikan pertanyaan atau kebutuhan pendataan.</p>
                </div>

                @if(session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('landing.kontak.send') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                                   placeholder="Nama Anda"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="nama@email.com"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div>
                        <label for="subjek" class="block text-xs font-bold text-slate-700 mb-1.5">Subjek</label>
                        <input id="subjek" type="text" name="subjek" value="{{ old('subjek') }}" required
                               placeholder="Contoh: Pendataan Kebun / Pertanian / Peternakan"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="pesan" class="block text-xs font-bold text-slate-700 mb-1.5">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="4" required
                                  placeholder="Tuliskan pesan atau pertanyaan Anda..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-[13px] focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('pesan') }}</textarea>
                    </div>

                    <div class="pt-1 flex flex-wrap items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-extrabold px-6 py-3 rounded-xl shadow-sm transition">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                            <span>Kirim Pesan</span>
                        </button>

                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                           class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs sm:text-sm font-bold px-5 py-3 rounded-xl transition">
                            <span>{{ auth()->check() ? 'Buka Dashboard' : 'Login' }}</span>
                        </a>
                    </div>
                </form>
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