<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SmartKebun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-50/90 via-teal-50/60 to-lime-50/70 flex items-center justify-center p-4 text-slate-800">
    <div class="w-full max-w-md bg-white/95 backdrop-blur rounded-2xl shadow-xl shadow-emerald-950/5 border border-emerald-100/90 p-6 sm:p-8 space-y-6">
        <!-- Brand Header -->
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/20 shrink-0">
                <i class="fa-solid fa-seedling text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight leading-tight">SmartKebun</h1>
                <p class="text-xs font-medium text-slate-500 mt-0.5">Masuk sebagai Admin atau Petugas</p>
            </div>
        </div>

        <!-- Notifikasi Sukses / Error -->
        @if(session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-start gap-2.5">
                <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600 mt-0.5 shrink-0"></i>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-regular fa-envelope text-xs"></i>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@smartkebun.id" required autofocus
                           class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-emerald-500/80 bg-white text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </span>
                    <input id="password" type="password" name="password"
                           placeholder="Masukkan kata sandi" required
                           class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-300 bg-white text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition">
                    <button type="button" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition">
                        <i id="togglePasswordIcon" class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between pt-0.5">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-xs font-medium text-slate-600">Ingat saya</span>
                </label>

                <span class="text-[11px] font-semibold text-emerald-700">
                    <i class="fa-solid fa-shield-check mr-1"></i>Admin &amp; Petugas
                </span>
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-700 to-emerald-600 hover:from-emerald-800 hover:to-emerald-700 text-white text-[13px] font-bold shadow-md shadow-emerald-700/20 transition flex items-center justify-center gap-2">
                <span>Masuk ke SmartKebun</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>

        <!-- Kembali ke Beranda -->
        <div class="pt-2 border-t border-slate-100 text-center">
            <a href="{{ route('landing.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-emerald-700 transition">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('togglePasswordBtn');
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');

            if (btn && input && icon) {
                btn.addEventListener('click', function () {
                    const isPassword = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    icon.classList.toggle('fa-eye', !isPassword);
                    icon.classList.toggle('fa-eye-slash', isPassword);
                });
            }
        })();
    </script>
</body>
</html>