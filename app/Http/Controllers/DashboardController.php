<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalUser' => User::count(),
            'totalAttendance' => Attendance::count()
        ]);
    }
}