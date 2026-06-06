<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User; // 1. PASTIKAN SUDAH IMPORT MODEL USER
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        // 2. AMBIL DATA ABSEN HARI INI DENGAN RELASI USER (Bukan employee)
        $todayAttendances = Attendance::with('user')
            ->where('date', $today)
            ->get();

        // 3. UBAH Employee::all() MENJADI User::where('role', 'karyawan')->get()
        // Ini agar statistik hanya menghitung karyawan lapangan saja, bukan akun admin
        $allEmployees = User::where('role', 'karyawan')->get();

        return view('admin.dashboard', compact('todayAttendances', 'allEmployees', 'today'));
    }

    public function exportExcel()
    {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Rekap_Absensi_" . Carbon::now()->format('M_Y') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        $startOfMonth = Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now('Asia/Jakarta')->endOfMonth()->toDateString();

        $attendances = Attendance::whereBetween('date', [$startOfMonth, $endOfMonth])
            ->orderBy('date', 'asc')
            ->get();

        echo "
        <table border='1'>
            <tr>
                <th colspan='7' style='font-size:16px; font-weight:bold;'>LAPORAN REKAPITULASI ABSENSI KARYAWAN</th>
            </tr>
            <tr>
                <th>Tanggal</th>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Keterlambatan (Menit)</th>
                <th>Status</th>
            </tr>";

        foreach ($attendances as $row) {
            // 4. SESUAIKAN QUERY PENCARIAN NAMA KE TABEL USERS BERDASARKAN user_id
            $employeeName = DB::table('users')->where('id', $row->user_id)->value('name');
            $employeeNik = DB::table('users')->where('id', $row->user_id)->value('nik');

            echo "<tr>
                <td>'{$row->date}</td>
                <td>'{$employeeNik}</td>
                <td>{$employeeName}</td>
                <td>{$row->time_in}</td>
                <td>" . ($row->time_out ?? '-') . "</td>
                <td>{$row->late_minutes}</td>
                <td>{$row->status}</td>
            </tr>";
        }
        echo "</table>";
    }
}
