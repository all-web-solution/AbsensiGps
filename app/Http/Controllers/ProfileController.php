<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil karyawan berdasarkan data database.
     */
    public function index()
    {
        // Mengambil data karyawan yang sedang login dari database tabel 'users'
        $employee = Auth::user();

        // Mengambil statistik kehadiran karyawan dari tabel 'attendances'
        $totalHadir = Attendance::where('user_id', $employee->id)->where('status', 'Hadir')->count();
        $totalTerlambat = Attendance::where('user_id', $employee->id)->where('status', 'Terlambat')->count();
        $totalPresensi = Attendance::where('user_id', $employee->id)->count();

        return view('profile.index', compact('employee', 'totalHadir', 'totalTerlambat', 'totalPresensi'));
    }

    /**
     * Memperbarui password karyawan dari halaman profil.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        // Update password baru ke database
        User::where('id', $user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}
