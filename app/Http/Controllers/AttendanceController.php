<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::latest()->get();
        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $users = User::all();
        return view('attendances.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name'    => 'required|string|max:255',
            'purpose' => 'required|string|max:500',
        ]);

        Attendance::create($validated);

        return redirect()->route('landing.index')
                         ->with('success', 'Data berhasil dicatat.');
    }

    // Tambahkan method edit jika diperlukan
    public function edit(Attendance $attendance)
    {
        $users = User::all();
        return view('attendances.edit', compact('attendance', 'users'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name'    => 'required|string|max:255',
            'purpose' => 'required|string|max:500',
        ]);

        $attendance->update($validated);
        return redirect()->route('attendances.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'Data dihapus.');
    }
}