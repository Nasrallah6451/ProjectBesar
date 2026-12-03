<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi 2 Langkah Admin — SmartKebun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-[#0f2218] via-[#173626] to-[#0b1912] flex items-center justify-center p-4 text-slate-800">
    <div class="w-full max-w-md bg-white/95 backdrop-blur rounded-2xl shadow-2xl border border-emerald-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-700 px-6 py-5 text-white">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-shield-halved text-lg text-emerald-200"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-emerald-200">Keamanan Administrator</p>
                    <h1 class="text-lg font-extrabold tracking-tight">Verifikasi 2 Langkah (2FA)</h1>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-5">
            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-check mt-0.5 text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Akun Admin</p>
                    <p class="text-xs font-extrabold text-slate-900 truncate">{{ $adminUser->name ?? 'Administrator' }}</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $adminUser->email ?? '-' }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase shrink-0">
                    2FA Aktif
                </span>
            </div>

            <!-- Panel Kode OTP Lokal/Simulasi -->
            <div class="p-4 rounded-xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200/90 text-center">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-800">Kode Verifikasi OTP (6 Digit)</p>
                <p class="text-3xl font-black tracking-[0.35em] text-emerald-950 mt-1.5 select-all">{{ $otpCode ?? '000000' }}</p>
                <p class="text-[11px] text-emerald-700 mt-1.5">
                    Berlaku s/d {{ optional($expiresAt)->format('H:i:s') ?? '-' }} WIB
                </p>
            </div>

            <form action="{{ route('two-factor.verify') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="code" class="block text-xs font-bold text-slate-700 mb-1.5">Masukkan Kode 6 Digit</label>
                    <input id="code" type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                           autofocus required placeholder="••••••"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-center text-xl font-extrabold tracking-[0.4em] text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-sm font-extrabold shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-key"></i>
                    <span>Verifikasi &amp; Masuk Dashboard</span>
                </button>
            </form>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                <form action="{{ route('two-factor.resend') }}" method="POST">
                    @csrf
                    <button type="submit" class="font-bold text-emerald-700 hover:text-emerald-900 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-rotate-right"></i>
                        <span>Kirim Ulang Kode</span>
                    </button>
                </form>

                <form action="{{ route('two-factor.cancel') }}" method="POST">
                    @csrf
                    <button type="submit" class="font-semibold text-slate-500 hover:text-rose-600 inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Batal / Login Ulang</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>