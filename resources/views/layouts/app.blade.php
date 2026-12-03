<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SmartKebun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Source Sans 3', sans-serif;
            font-size: 14px;
        }
        .lte-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .lte-card-header {
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .lte-card-footer {
            padding: 0.75rem 1.25rem;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            border-bottom-left-radius: 0.5rem;
            border-bottom-right-radius: 0.5rem;
        }
        /* Desktop sidebar collapse mode ala AdminLTE */
        @media (min-width: 768px) {
            body.sidebar-collapsed #sidebar {
                width: 5rem;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            body.sidebar-collapsed #sidebar .sidebar-label,
            body.sidebar-collapsed #sidebar .sidebar-section-title,
            body.sidebar-collapsed #sidebar .sidebar-user-info,
            body.sidebar-collapsed #sidebar .sidebar-footer-text {
                display: none;
            }
            body.sidebar-collapsed #sidebar .sidebar-brand-link {
                justify-content: center;
            }
            body.sidebar-collapsed #sidebar .sidebar-nav-link,
            body.sidebar-collapsed #sidebar .sidebar-logout-btn {
                justify-content: center;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            body.sidebar-collapsed #sidebar .sidebar-user-box {
                justify-content: center;
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body class="bg-[#f1f5f2] text-slate-800 antialiased overflow-x-hidden">

    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Overlay Mobile -->
        <div id="mobileOverlay" class="fixed inset-0 bg-slate-950/55 z-30 hidden md:hidden"></div>

        <!-- Sidebar ala AdminLTE -->
        @include('layouts.sidebar')

        <!-- Wrapper Konten Kanan -->
        <div class="flex-1 min-w-0 flex flex-col">

            <!-- Top Navbar ala AdminLTE -->
            <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-2.5 flex items-center justify-between gap-4 sticky top-0 z-20 shadow-2xs">
                <div class="flex items-center gap-3">
                    <button id="sidebarToggleBtn" type="button" title="Toggle Menu Samping"
                            class="w-9 h-9 rounded-md border border-slate-200 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-300 text-slate-700 hover:text-emerald-800 flex items-center justify-center transition">
                        <i class="fa-solid fa-bars text-sm"></i>
                    </button>

                    <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <a href="{{ route('dashboard') }}" class="hover:text-emerald-700 transition">Home</a>
                        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        <span class="text-slate-800 font-bold">@yield('title', 'Dashboard')</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
                        <i class="fa-solid fa-shield-halved text-[10px]"></i>
                        {{ auth()->user()->role ?? 'pengunjung' }}
                    </span>

                    <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                        <div class="w-8 h-8 rounded-full bg-emerald-700 text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name ?? 'SK', 0, 2)) }}
                        </div>
                        <span class="hidden md:inline text-xs font-bold text-slate-700 max-w-[140px] truncate">
                            {{ auth()->user()->name ?? 'Pengguna' }}
                        </span>
                    </div>
                </div>
            </header>

            <!-- Content Header ala AdminLTE -->
            <div class="px-4 sm:px-6 pt-5 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">@yield('header', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500 mt-0.5">@yield('subtitle', 'Sistem informasi pendataan wilayah kebun &amp; inventaris.')</p>
                </div>
                <ol class="flex items-center gap-1.5 text-xs text-slate-500">
                    <li><a href="{{ route('dashboard') }}" class="text-emerald-700 hover:underline font-semibold">Dashboard</a></li>
                    <li>/</li>
                    <li class="text-slate-600 font-medium">@yield('title', 'Dashboard')</li>
                </ol>
            </div>

            <!-- Main Content -->
            <main class="flex-1 px-4 sm:px-6 pb-8">
                @if(session('success'))
                    <div class="mb-4 px-4 py-3 rounded-md bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900 text-xs sm:text-sm font-medium flex items-center justify-between gap-3 shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 px-4 py-3 rounded-md bg-amber-50 border-l-4 border-amber-500 text-amber-900 text-xs sm:text-sm font-medium flex items-center gap-2.5 shadow-2xs">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 px-4 py-3 rounded-md bg-rose-50 border-l-4 border-rose-600 text-rose-800 text-xs sm:text-sm shadow-2xs">
                        <p class="font-bold mb-1">Periksa kembali data yang dimasukkan:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer ala AdminLTE -->
            <footer class="bg-white border-t border-slate-200 px-4 sm:px-6 py-3 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div>
                    <strong class="text-slate-700">SmartKebun</strong> &copy; {{ date('Y') }} — Sistem Pendataan Wilayah Kebun.
                </div>
                <div class="text-[11px] font-semibold text-slate-400">
                    Pertanian • Perkebunan • Peternakan
                </div>
            </footer>
        </div>
    </div>

    <script>
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');

        function isMobileView() {
            return window.innerWidth < 768;
        }

        function openMobileSidebar() {
            sidebar?.classList.remove('-translate-x-full');
            mobileOverlay?.classList.remove('hidden');
        }

        function closeMobileSidebar() {
            sidebar?.classList.add('-translate-x-full');
            mobileOverlay?.classList.add('hidden');
        }

        sidebarToggleBtn?.addEventListener('click', () => {
            if (isMobileView()) {
                const isClosed = sidebar?.classList.contains('-translate-x-full');
                if (isClosed) {
                    openMobileSidebar();
                } else {
                    closeMobileSidebar();
                }
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        });

        closeSidebarBtn?.addEventListener('click', closeMobileSidebar);
        mobileOverlay?.addEventListener('click', closeMobileSidebar);
    </script>
</body>
</html>