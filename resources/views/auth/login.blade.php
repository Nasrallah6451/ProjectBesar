@extends('landing.layout')

@section('content')
<div class="bg-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <a href="{{ route('landing.index') }}" class="text-2xl font-black text-slate-800">
                <span class="bg-indigo-600 text-white px-2 py-1 rounded mr-1">ADMIN</span>BukuTamu
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border-t-4 border-indigo-600 p-8">
            <p class="text-center text-slate-500 mb-6 text-sm font-semibold uppercase tracking-wide">
                Sign-in untuk masuk ke Dashboard
            </p>

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-4 text-sm">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <input type="email" name="email" class="w-full pl-4 pr-4 py-2 border border-slate-300 rounded focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Email" required autofocus>
                </div>
                
                <div class="mb-6">
                    <input type="password" name="password" class="w-full pl-4 pr-4 py-2 border border-slate-300 rounded focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Password" required>
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 rounded hover:bg-indigo-700 transition uppercase tracking-widest text-sm">
                    MASUK
                </button>
            </form>

            <div class="text-center mt-6">
                <a href="{{ route('landing.index') }}" class="text-xs text-slate-400 hover:text-indigo-600 transition">
                    ← Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
</div>
@endsection