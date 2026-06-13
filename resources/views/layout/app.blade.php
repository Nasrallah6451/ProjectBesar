<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BukuTamu')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#f8fafc] font-sans antialiased text-slate-800">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-[#0f172a] text-slate-400 flex flex-col p-4 shadow-xl">
            <div class="flex items-center gap-3 px-2 py-4 mb-6 border-b border-slate-800">
                <div class="bg-indigo-600 p-2 rounded-lg text-white"><i class="fa-solid fa-layer-group"></i></div>
                <div>
                    <h1 class="text-white font-bold text-sm">BukuTamu</h1>
                    <span class="text-xs text-indigo-400 uppercase">Guest Enterprise</span>
                </div>
            </div>
            <nav class="space-y-1 flex-1">
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm hover:bg-slate-800/50 hover:text-white transition-all">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>
                <a href="/user" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm {{ request()->is('user*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800/50 hover:text-white' }} transition-all">
                    <i class="fa-solid fa-users"></i> Kelola Data User
                </a>
                <a href="/attendances" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm {{ request()->is('attendances*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800/50 hover:text-white' }} transition-all">
                    <i class="fa-solid fa-id-card-clip"></i> Kelola Attendance
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>