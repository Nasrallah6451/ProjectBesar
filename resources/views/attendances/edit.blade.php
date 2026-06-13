<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Attendance - BukuTamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#f8fafc] font-sans antialiased text-slate-800">

    <div class="flex min-h-screen">
        <div class="w-64 bg-[#0f172a] text-slate-400 flex flex-col p-4 shadow-xl">
            <div class="flex items-center gap-3 px-2 py-4 mb-6 border-b border-slate-800">
                <div class="bg-indigo-600 p-2 rounded-lg text-white shadow-md shadow-indigo-500/30">
                    <i class="fa-solid fa-layer-group text-lg"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold tracking-wide text-sm">BukuTamu</h1>
                    <span class="text-xs text-indigo-400 font-medium tracking-wider uppercase">Guest Enterprise</span>
                </div>
            </div>

            <span class="text-[10px] font-bold tracking-wider text-slate-500 uppercase px-2 mb-2">Main Menu</span>
            <nav class="space-y-1 flex-1">
                <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-slate-800/50 hover:text-white">
                    <i class="fa-solid fa-chart-pie text-base"></i>
                    Dashboard Overview
                </a>
                <a href="/user" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all hover:bg-slate-800/50 hover:text-white">
                    <i class="fa-solid fa-users text-base"></i>
                    Kelola Data User
                </a>
                <a href="/attendances" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                    <i class="fa-solid fa-id-card-clip text-base"></i>
                    Kelola Attendance
                </a>
            </nav>
        </div>

        <div class="flex-1 p-8">
            <div class="max-w-2xl mx-auto">
                <div class="mb-6">
                    <a href="/attendances" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-indigo-600 font-medium transition-colors mb-2">
                        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke List
                    </a>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Ubah Data Log Kunjungan</h2>
                    <p class="text-sm text-slate-500 mt-1">Perbarui rincian log buku tamu yang telah dimasukkan ke dalam sistem database.</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-100 shadow-xl p-6">
                    <form action="/attendances/{{ $attendance->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label for="user_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Petugas / Penanggung Jawab</label>
                            <div class="relative">
                                <select name="user_id" id="user_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 appearance-none">
                                    <option value="">-- Pilih Petugas Lapangan --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ $attendance->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="guest_name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Pengunjung / Tamu</label>
                            <input type="text" name="guest_name" id="guest_name" value="{{ $attendance->guest_name }}" required 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 font-medium text-slate-800">
                        </div>

                        <div class="mb-5">
                            <label for="purpose" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Keperluan / Tujuan Kunjungan</label>
                            <textarea name="purpose" id="purpose" rows="3" required 
                                      class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 font-medium text-slate-800">{{ $attendance->purpose }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label for="visit_date" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal Masuk Kunjungan</label>
                            <input type="date" name="visit_date" id="visit_date" value="{{ \Carbon\Carbon::parse($attendance->visit_date)->format('Y-m-d') }}" required 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-indigo-500 font-medium text-slate-800">
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <a href="/attendances" class="px-5 py-2.5 rounded-xl border border-slate-200 font-semibold text-sm text-slate-600 hover:bg-slate-50 transition-all">
                                Batalkan
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-md shadow-indigo-600/15 transition-all">
                                <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>