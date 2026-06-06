<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    // Koordinat pusat kantor dan batas radius (15 meter)
    private $office_lat = -6.4526;
    private $office_lng = 107.0544;
    private $max_radius = 15;

    /**
     * Menampilkan Halaman Presensi Karyawan
     */
    public function index()
    {
        // 1. Ambil data user beserta relasi shift dari tabel users & shifts
        $employee = Auth::user();

        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        $attendanceToday = Attendance::where('user_id', $employee->id)->where('date', $today)->first();
        $history = Attendance::where('user_id', $employee->id)->orderBy('date', 'desc')->get();

        // 2. Ambil parameter waktu kerja dari tabel master shift (dengan proteksi fallback jika null)
        $shift_name = $employee->shift ? $employee->shift->name : 'Shift Pagi Regular';
        $shift_in   = $employee->shift ? $employee->shift->time_in : '08:00:00';
        $shift_out  = $employee->shift ? $employee->shift->time_out : '17:00:00';

        // 3. Atur jendela waktu boleh absen masuk (Buka 2 jam sebelum, tutup 5 jam setelahnya)
        $start_check_in = Carbon::createFromTimeString($shift_in, 'Asia/Jakarta')->subHours(2);
        $end_check_in = Carbon::createFromTimeString($shift_in, 'Asia/Jakarta')->addHours(5);

        // 4. Atur jendela waktu boleh absen pulang (Buka tepat jam pulang, tutup 3 jam setelahnya)
        $start_check_out = Carbon::createFromTimeString($shift_out, 'Asia/Jakarta');
        $end_check_out = Carbon::createFromTimeString($shift_out, 'Asia/Jakarta')->addHours(3);

        $can_check_in = $now->between($start_check_in, $end_check_in);
        $can_check_out = $now->between($start_check_out, $end_check_out);
        $outside_hours = !$can_check_in && !$can_check_out;

        return view('attendance.index', compact(
            'employee',
            'attendanceToday',
            'history',
            'can_check_in',
            'can_check_out',
            'outside_hours',
            'shift_in',
            'shift_out',
            'shift_name'
        ));
    }

    /**
     * Memproses Pengiriman Absen (Masuk & Keluar) via AJAX
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:in,out',
            'latitude' => 'required',
            'longitude' => 'required',
            'image' => 'required',
            'is_mock' => 'required|boolean'
        ]);

        $employee = Auth::user();
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();
        $time = $now->toTimeString();

        // 1. Validasi Keamanan Fake GPS / Mock Location Aplikasi
        if ($request->is_mock) {
            return response()->json(['status' => 'error', 'message' => 'Sistem mendeteksi kecurangan Fake GPS!'], 403);
        }

        // 2. Validasi Jarak Geofencing Radius Lokasi Kantor
        $distance = $this->calculateDistance($request->latitude, $request->longitude, $this->office_lat, $this->office_lng);
        if ($distance > $this->max_radius) {
            return response()->json(['status' => 'error', 'message' => 'Gagal, posisi Anda berada di luar radius wilayah kantor.'], 403);
        }

        // Ambil jam patokan masuk dari master shift relasi
        $shift_in_time = $employee->shift
            ? Carbon::createFromTimeString($employee->shift->time_in, 'Asia/Jakarta')
            : Carbon::createFromTimeString('08:00:00', 'Asia/Jakarta');

        // --- PROSES ABSEN MASUK ---
        if ($request->type == 'in') {

            // Cek apakah hari ini sudah pernah absen masuk sebelumnya
            $checkExist = Attendance::where('user_id', $employee->id)->where('date', $today)->first();
            if ($checkExist) {
                return response()->json(['status' => 'error', 'message' => 'Anda sudah melakukan absen masuk hari ini.'], 400);
            }

            $status = "Hadir";
            $lateMinutes = 0;

            // Hitung menit keterlambatan jika melewati jam masuk shift kerja
            if ($now->greaterThan($shift_in_time)) {
                $lateMinutes = round($now->diffInMinutes($shift_in_time));
                $status = "Terlambat";
            }

            Attendance::create([
                'user_id' => $employee->id,
                'date' => $today,
                'time_in' => $time,
                'latitude_in' => $request->latitude,
                'longitude_in' => $request->longitude,
                'image_in' => $request->image,
                'is_mock_location' => $request->is_mock,
                'late_minutes' => $lateMinutes,
                'status' => $status
            ]);

            return response()->json([
                'status' => 'success',
                'message' => $status == 'Terlambat' ? 'Absen masuk berhasil! Status: Terlambat ' . $lateMinutes . ' Menit.' : 'Absen masuk tepat waktu berhasil dicatat!'
            ]);
        }

        // --- PROSES ABSEN KELUAR ---
        if ($request->type == 'out') {
            $attendance = Attendance::where('user_id', $employee->id)->where('date', $today)->first();

            if (!$attendance) {
                return response()->json(['status' => 'error', 'message' => 'Data absen masuk hari ini tidak ditemukan.'], 400);
            }

            if ($attendance->time_out) {
                return response()->json(['status' => 'error', 'message' => 'Anda sudah melakukan absen keluar hari ini.'], 400);
            }

            $attendance->update([
                'time_out' => $time,
                'latitude_out' => $request->latitude,
                'longitude_out' => $request->longitude,
                'image_out' => $request->image
            ]);

            return response()->json(['status' => 'success', 'message' => 'Absen keluar berhasil! Selamat beristirahat.']);
        }
    }

    /**
     * Algoritma Haversine Formula untuk Menghitung Jarak Radius Koordinat (Meter)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Dalam satuan meter

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
