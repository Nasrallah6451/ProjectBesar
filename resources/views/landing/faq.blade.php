@extends('landing.layout')

@section('title', 'FAQ - Pertanyaan yang Sering Diajukan')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-20">
    <div class="text-center mb-16">
        <span class="text-xs font-bold uppercase tracking-widest text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-lg">FAQ</span>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-4 mb-3">Pertanyaan yang Sering Diajukan</h2>
        <p class="text-slate-500 text-sm font-medium">Menjawab segala keraguan dan pertanyaan mendasar Anda seputar sistem BukuTamu.</p>
    </div>

    <div class="space-y-4">
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
            <details class="group" open>
                <summary class="flex justify-between items-center font-bold text-slate-900 p-6 cursor-pointer select-none list-none">
                    <span class="text-base md:text-lg">Siapa saja yang memiliki hak akses ke dalam dashboard admin?</span>
                    <span class="transition-transform duration-300 group-open:rotate-180 text-slate-400">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </span>
                </summary>
                <div class="px-6 pb-8 text-slate-500 text-sm md:text-base leading-relaxed border-t border-slate-50 pt-5">
                    Hanya pengguna terdaftar dengan peran (role) sebagai Admin atau Petugas yang dapat masuk setelah melalui otentikasi login yang aman.
                </div>
            </details>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
            <details class="group">
                <summary class="flex justify-between items-center font-bold text-slate-900 p-6 cursor-pointer select-none list-none">
                    <span class="text-base md:text-lg">Apakah tamu harus membuat akun terlebih dahulu?</span>
                    <span class="transition-transform duration-300 group-open:rotate-180 text-slate-400">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </span>
                </summary>
                <div class="px-6 pb-8 text-slate-500 text-sm md:text-base leading-relaxed border-t border-slate-50 pt-5">
                    Tidak perlu. Tamu cukup menekan tombol utama di landing page dan mengisi form data diri beserta kepentingannya langsung di tempat tanpa proses registrasi.
                </div>
            </details>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
            <details class="group">
                <summary class="flex justify-between items-center font-bold text-slate-900 p-6 cursor-pointer select-none list-none">
                    <span class="text-base md:text-lg">Apakah data kunjungan bisa diekspor keluar?</span>
                    <span class="transition-transform duration-300 group-open:rotate-180 text-slate-400">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </span>
                </summary>
                <div class="px-6 pb-8 text-slate-500 text-sm md:text-base leading-relaxed border-t border-slate-50 pt-5">
                    Ya. Sistem mengizinkan pihak Admin untuk memfilter laporan berdasarkan jangka waktu tertentu dan mencetaknya atau mengekspornya menjadi format eksternal untuk kebutuhan audit berkala.
                </div>
            </details>
        </div>
    </div>
</div>
@endsection