@php
    $currentUser = auth()->user();
    $role = $currentUser?->role ?? 'petugas';
    if (! in_array($role, ['admin', 'petugas'], true)) {
        $role = 'petugas';
    }
@endphp

<aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-[#14281d] text-slate-200 flex flex-col shadow-xl shrink-0 transform -translate-x-full md:translate-x-0 transition-all duration-200">
    <!-- Brand Logo -->
    <div class="h-[57px] px-4 border-b border-white/10 flex items-center justify-between gap-2">
        <a href="{{ route('dashboard') }}" class="sidebar-brand-link flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-md bg-emerald-600 text-white flex items-center justify-center shadow-xs shrink-0">
                <i class="fa-solid fa-seedling text-sm"></i>
            </div>
            <span class="sidebar-label font-bold text-base text-white tracking-tight truncate">SmartKebun</span>
        </a>
        <button id="closeSidebarBtn" type="button" class="md:hidden text-slate-400 hover:text-white p-1">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- User Panel -->
    <div class="sidebar-user-box px-4 py-3.5 border-b border-white/10 flex items-center gap-3 bg-black/15">
        <div class="w-9 h-9 rounded-full bg-emerald-700/80 border border-emerald-400/30 text-emerald-100 font-bold text-xs flex items-center justify-center shrink-0">
            {{ strtoupper(substr($currentUser?->name ?? 'SK', 0, 2)) }}
        </div>
        <div class="sidebar-user-info min-w-0">
            <p class="text-xs font-bold text-white truncate">{{ $currentUser?->name ?? 'Pengguna' }}</p>
            <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-300 mt-0.5">
                <i class="fa-solid fa-circle text-[7px] text-lime-400"></i>
                <span class="uppercase">{{ $role }}</span>
            </span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-2.5 py-4 space-y-1 overflow-y-auto">
        <p class="sidebar-section-title px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            Menu Utama
        </p>

        <a href="{{ route('dashboard') }}" title="Dashboard"
           class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-gauge-high w-4 text-center shrink-0"></i>
            <span class="sidebar-label truncate">Dashboard</span>
        </a>

        <a href="{{ route('kebun.index') }}" title="Data Kebun"
           class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('kebun.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-tree w-4 text-center shrink-0"></i>
            <span class="sidebar-label truncate">Data Kebun</span>
        </a>

        <a href="{{ route('pertanian.index') }}" title="Data Pertanian"
           class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('pertanian.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-wheat-awn w-4 text-center shrink-0"></i>
            <span class="sidebar-label truncate">Data Pertanian</span>
        </a>

        <a href="{{ route('peternakan.index') }}" title="Data Peternakan"
           class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('peternakan.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-cow w-4 text-center shrink-0"></i>
            <span class="sidebar-label truncate">Data Peternakan</span>
        </a>

        <a href="{{ route('kategori.index') }}" title="Data Kategori"
           class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('kategori.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-tags w-4 text-center shrink-0"></i>
            <span class="sidebar-label truncate">Data Kategori</span>
        </a>

        @if($role === 'admin')
            <a href="{{ route('user.index') }}" title="Kelola Pengguna"
               class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('user.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-users-gear w-4 text-center shrink-0"></i>
                <span class="sidebar-label truncate">Kelola Pengguna</span>
            </a>

            <a href="{{ route('admin.profil.index') }}" title="Informasi &amp; Profil"
               class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('admin.profil.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-id-card w-4 text-center shrink-0"></i>
                <span class="sidebar-label truncate">Informasi &amp; Profil</span>
            </a>
        @endif

        <p class="sidebar-section-title px-3 pt-4 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            Pelayanan
        </p>

        <a href="{{ route('laporan.index') }}" title="Laporan"
           class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold transition {{ request()->routeIs('laporan.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fa-solid fa-chart-simple w-4 text-center shrink-0"></i>
            <span class="sidebar-label truncate">Laporan</span>
        </a>

        <p class="sidebar-section-title px-3 pt-4 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            Lainnya
        </p>

        <a href="{{ route('landing.index') }}" title="Halaman Landing"
           class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-medium transition text-slate-300 hover:bg-white/10 hover:text-white">
            <i class="fa-solid fa-globe w-4 text-center shrink-0"></i>
            <span class="sidebar-label truncate">Halaman Landing</span>
        </a>
    </nav>

    <!-- Footer Logout -->
    <div class="p-2.5 border-t border-white/10">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" title="Keluar"
                    class="sidebar-logout-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-md text-xs sm:text-[13px] font-semibold text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 transition text-left">
                <i class="fa-solid fa-right-from-bracket w-4 text-center shrink-0"></i>
                <span class="sidebar-label truncate">Keluar</span>
            </button>
        </form>
        <p class="sidebar-footer-text text-[10px] text-slate-400 text-center mt-2">AdminLTE Style • SmartKebun</p>
    </div>
</aside>