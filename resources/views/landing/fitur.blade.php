@extends('landing.layout')

@section('content')
<div class="bg-slate-50 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold text-slate-900 mb-4">KENAPA MEMILIH KAMI?</h2>
            <p class="text-slate-500 font-medium text-lg">Solusi Cepat, Analitis, dan Aman untuk Setiap Kunjungan.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @php
                $features = [
                    [
                        'icon' => 'fa-bolt', 
                        'title' => 'PENGISIAN CEPAT', 
                        'desc' => 'Proses registrasi tamu hanya dalam hitungan detik.', 
                        'color' => 'border-indigo-500 text-indigo-600 bg-indigo-50'
                    ],
                    [
                        'icon' => 'fa-chart-pie', 
                        'title' => 'DASHBOARD ANALITIK', 
                        'desc' => 'Monitor statistik kunjungan secara real-time.', 
                        'color' => 'border-pink-500 text-pink-600 bg-pink-50'
                    ],
                    [
                        'icon' => 'fa-shield-alt', 
                        'title' => 'KEAMANAN DATA', 
                        'desc' => 'Data tersimpan dengan enkripsi standar industri.', 
                        'color' => 'border-emerald-500 text-emerald-600 bg-emerald-50'
                    ]
                ];
            @endphp

            @foreach($features as $f)
            <div class="bg-white p-8 rounded-lg shadow-sm border-t-4 {{ explode(' ', $f['color'])[0] }} flex flex-col items-center text-center transition-all hover:shadow-xl hover:-translate-y-2">
                <div class="w-20 h-20 {{ explode(' ', $f['color'])[1] }} {{ explode(' ', $f['color'])[2] }} rounded-xl flex items-center justify-center text-3xl mb-6">
                    <i class="fas {{ $f['icon'] }}"></i>
                </div>
                
                <h3 class="text-lg font-black text-slate-800 mb-3 tracking-wide">{{ $f['title'] }}</h3>
                <p class="text-slate-500 leading-relaxed text-sm">{{ $f['desc'] }}</p>
                
                <div class="mt-6 text-slate-300">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection