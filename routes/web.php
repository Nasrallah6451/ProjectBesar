<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// --- Landing Page ---
Route::get('/', function () { return view('landing.index'); })->name('landing.index');
Route::get('/fitur', function () { return "Halaman Fitur"; });
Route::get('/faq', function () { return "Halaman FAQ"; });

// --- Auth Routes ---
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', function (Request $request) {
    if (Auth::attempt($request->only('email', 'password'))) {
        return redirect()->route('dashboard');
    }
    return back()->withErrors(['email' => 'Login gagal!']);
})->name('login.post');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// --- Admin Dashboard & Data (Proteksi Auth) ---
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', function () {
        $totalUser = \App\Models\User::count();
        $totalAttendance = \App\Models\Attendance::count();
        return view('dashboard', compact('totalUser', 'totalAttendance'));
    })->name('dashboard');

    // Menggunakan Resource untuk User
    Route::resource('user', UserController::class);

    // Menggunakan Controller untuk Attendance (Perbaikan di sini)
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::delete('/attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
});

// --- Public Attendance (Tidak perlu login) ---
Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');