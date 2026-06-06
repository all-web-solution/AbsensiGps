<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * Menampilkan daftar karyawan lapangan dan data master shift.
     */
    public function index()
    {
        // Mengambil user dengan role karyawan beserta relasi shift-nya
        $employees = User::where('role', 'karyawan')->with('shift')->get();
        $shifts = Shift::all();

        return view('admin.employees.index', compact('employees', 'shifts'));
    }
    public function rekapAbsensi(Request $request)
    {
        // Ambil bulan dan tahun dari request, default ke bulan dan tahun sekarang
        $bulan = $request->get('bulan', date('m'));
        $tahun = $request->get('tahun', date('Y'));

        // Ambil semua karyawan
        $employees = User::where('role', 'karyawan')->get();

        // Olah data rekap absensi per karyawan
        foreach ($employees as $emp) {
            $attendances = \App\Models\Attendance::where('user_id', $emp->id)
                ->whereMonth('date', $bulan)
                ->whereYear('date', $tahun)
                ->get();

            // Hitung total berdasarkan status
            $emp->total_hadir = $attendances->where('status', 'Hadir')->count();
            $emp->total_terlambat = $attendances->where('status', 'Terlambat')->count();
            $emp->total_menit_terlambat = $attendances->sum('late_minutes');
        }

        return view('admin.employees.rekap', compact('employees', 'bulan', 'tahun'));
    }

    /**
     * Menyimpan data karyawan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:users,nik',
            'name' => 'required|string|max:255',
            'password' => 'required|min:6',
            'shift_id' => 'required|exists:shifts,id'
        ], [
            'nik.unique' => 'Nomor Induk Karyawan (NIK) sudah terdaftar di sistem.',
            'password.min' => 'Password minimal harus terdiri dari 6 karakter.',
            'shift_id.required' => 'Anda wajib memilih alokasi shift kerja karyawan.'
        ]);

        User::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'role' => 'karyawan',
            'password' => Hash::make($request->password),
            'shift_id' => $request->shift_id,
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'Karyawan baru berhasil didaftarkan!');
    }

    /**
     * Memperbarui data karyawan yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nik' => 'required|unique:users,nik,' . $id,
            'name' => 'required|string|max:255',
            'shift_id' => 'required|exists:shifts,id'
        ], [
            'nik.unique' => 'NIK sudah digunakan oleh karyawan lain.',
            'shift_id.required' => 'Alokasi shift kerja tidak boleh dikosongkan.'
        ]);

        $employee = User::findOrFail($id);
        $employee->name = $request->name;
        $employee->nik = $request->nik;
        $employee->shift_id = $request->shift_id;

        // Ganti password hanya jika kolom password diisi pada form edit
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $employee->password = Hash::make($request->password);
        }

        $employee->save();

        return redirect()->route('admin.employees.index')->with('success', 'Data karyawan berhasil diperbarui!');
    }

    /**
     * Menghapus data karyawan dari database.
     */
    public function destroy($id)
    {
        $employee = User::findOrFail($id);
        $employee->delete();

        return redirect()->route('admin.employees.index')->with('success', 'Akun karyawan berhasil dihapus dari sistem!');
    }
}
