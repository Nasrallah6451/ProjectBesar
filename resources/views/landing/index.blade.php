@extends('landing.layout')

@section('content')
<section class="relative bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 text-white py-32 px-6 overflow-hidden">
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl"></div>
    
    <div class="max-w-5xl mx-auto text-center relative z-10">
        <div class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/10 text-indigo-300 text-sm font-medium mb-8 backdrop-blur-sm">
            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
            Sistem Aktif & Siap Digunakan
        </div>
        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 tracking-tight leading-tight">
            Digitalisasi Buku Tamu <br/>
            <span class="bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">Perusahaan Modern</span>
        </h1>
        <p class="text-xl text-slate-300 mb-12 max-w-2xl mx-auto leading-relaxed">
            Kelola, pantau, dan amankan data kunjungan tamu perusahaan Anda dengan sistem yang responsif dan berstandar profesional.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('attendances.create') }}" class="group bg-indigo-600 hover:bg-indigo-500 text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg shadow-indigo-600/30 transition-all hover:-translate-y-1">
                Isi Buku Tamu <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="/tentang" class="bg-white/5 hover:bg-white/10 backdrop-blur-md text-white px-8 py-4 rounded-xl font-bold text-lg border border-white/10 transition-all">
                Pelajari Selengkapnya
            </a>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-6 py-20">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-slate-900 mb-4">Fitur Unggulan Sistem</h2>
        <div class="w-20 h-1.5 bg-indigo-600 mx-auto rounded-full"></div>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
        @php
            $cards = [
                ['icon' => 'fa-shield-halved', 'color' => 'indigo', 'title' => 'Keamanan Data', 'desc' => 'Arsitektur basis data yang aman dan terenkripsi untuk melindungi privasi tamu.'],
                ['icon' => 'fa-bolt', 'color' => 'emerald', 'title' => 'Efisiensi Waktu', 'desc' => 'Proses input data yang ringkas, mempercepat alur kerja petugas resepsionis.'],
                ['icon' => 'fa-chart-pie', 'color' => 'blue', 'title' => 'Dashboard Analitik', 'desc' => 'Visualisasi data kunjungan yang informatif untuk manajemen strategis.']
            ];
        @endphp
        
        @foreach($cards as $card)
        <div class="group bg-white p-8 rounded-3xl border border-slate-200 shadow-sm hover:shadow-2xl hover:shadow-indigo-100 transition-all duration-300 hover:-translate-y-2">
            <div class="w-16 h-16 rounded-2xl bg-{{$card['color']}}-50 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                <i class="fa-solid {{$card['icon']}} text-3xl text-{{$card['color']}}-600"></i>
            </div>
            <h3 class="font-bold text-xl mb-3 text-slate-900">{{ $card['title'] }}</h3>
            <p class="text-slate-600 leading-relaxed">{{ $card['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>

<footer class="border-t border-slate-200 bg-slate-50 py-10 text-center text-slate-500">
    <p class="mb-2 font-semibold text-slate-700">© 2026 Platform Buku Tamu Digital</p>
    <p class="text-sm">Sistem manajemen pengunjung untuk operasional perusahaan yang lebih baik.</p>
</footer>
@endsection