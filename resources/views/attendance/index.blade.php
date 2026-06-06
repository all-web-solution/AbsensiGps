@extends('layouts.dashboard')

@section('title', 'Menu Presensi Mandiri')

@section('styles')
<style>
    .presence-grid { display: grid; grid-template-columns: 1.2fr 1.8fr; gap: 30px; }
    .card { background: var(--surface); border-radius: 24px; padding: 30px; border: 1px solid var(--border); box-shadow: 0 10px 25px rgba(15, 98, 254, 0.02); }
    .section-title { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
    .camera-box { width: 100%; height: 260px; background: #000; border-radius: 16px; overflow: hidden; margin-bottom: 20px; position: relative; border: 1px solid var(--border); }
    #webcam, #captured-canvas { width: 100%; height: 100%; object-fit: cover; }
    .btn { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 14px; border: none; border-radius: 12px; color: white; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .btn-success { background: var(--success); box-shadow: 0 4px 12px rgba(36, 161, 72, 0.2); }
    .btn-danger { background: var(--danger); box-shadow: 0 4px 12px rgba(218, 30, 40, 0.2); }
    .btn:disabled { background: #e2e8f0; color: #94a3b8; cursor: not-allowed; box-shadow: none; }
    .history-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
    .history-table th { padding: 10px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; text-align: center; border-bottom: 2px solid var(--border); }
    .history-table td { background: var(--primary-light); padding: 14px; text-align: center; font-size: 13px; font-weight: 600; }
    .history-table tr td:first-child { border-radius: 12px 0 0 12px; }
    .history-table tr td:last-child { border-radius: 0 12px 12px 0; }
    .badge { padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; background: rgba(36, 161, 72, 0.1); color: var(--success); }
    .badge-delayed { background: rgba(218, 30, 40, 0.1); color: var(--danger); }
    .shift-banner { background: var(--primary-gradient); color: white; padding: 20px; border-radius: 16px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
</style>
@endsection

@section('content')
<div class="shift-banner">
    <div>
        <div style="font-size: 12px; opacity: 0.8; font-weight: 600;">JADWAL SHIFT AKTIF</div>
        <div style="font-size: 18px; font-weight: 700; margin-top: 4px;">{{ $employee->shift_name }}</div>
    </div>
    <div style="font-size: 16px; font-weight: 700; background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 10px;">
        {{ substr($shift_in, 0, 5) }} - {{ substr($shift_out, 0, 5) }} WIB
    </div>
</div>

<div class="presence-grid">
    <div class="card">
        <div class="section-title"><i class="fa-solid fa-camera" style="color: var(--primary);"></i> Kamera Validasi</div>
        <div class="camera-box">
            <video id="webcam" autoplay playsinline></video>
            <canvas id="captured-canvas" style="display:none;"></canvas>
        </div>

        <div class="section-title"><i class="fa-solid fa-fingerprint" style="color: var(--primary);"></i> Konfirmasi Kehadiran</div>
        @if($outside_hours)
            <div style="background:#fff8e6; color:#8a6d1c; padding:15px; border-radius:12px; font-size:13px; text-align:center; font-weight:600;">
                <i class="fa-solid fa-lock"></i> Absen Dikunci Di Luar Jam Kerja.
            </div>
        @else
            @if($can_check_in && !$attendanceToday)
                <button class="btn btn-success" onclick="startAttendance('in')"><i class="fa-solid fa-right-to-bracket"></i> Masuk Sekarang</button>
            @endif
            @if($can_check_out && $attendanceToday && !$attendanceToday->time_out)
                <button class="btn btn-danger" onclick="startAttendance('out')"><i class="fa-solid fa-right-from-bracket"></i> Keluar Sekarang</button>
            @endif
        @endif
    </div>

    <div class="card">
        <div class="section-title"><i class="fa-solid fa-history" style="color: var(--primary);"></i> Riwayat Kehadiran Anda</div>
        <table class="history-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @if($history->isEmpty())
                    <tr><td colspan="4" style="background: transparent; color: #aaa;">Belum ada riwayat.</td></tr>
                @else
                    @foreach($history as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</td>
                            <td style="color: var(--success);">{{ $row->time_in ?? '--:--' }}</td>
                            <td style="color: var(--danger);">{{ $row->time_out ?? '--:--' }}</td>
                            <td>
                                <span class="badge {{ $row->status == 'Terlambat' ? 'badge-delayed' : '' }}">
                                    {{ $row->status }} {{ $row->late_minutes > 0 ? '('.$row->late_minutes.'m)' : '' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
const video = document.getElementById('webcam');
const canvas = document.getElementById('captured-canvas');

navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } })
    .then(stream => { video.srcObject = stream; })
    .catch(err => { console.error("Kamera diblokir:", err); });

function startAttendance(type) {
    if (!navigator.geolocation) return Swal.fire('Gagal', 'GPS Tidak Didukung.', 'error');
    Swal.fire({ title: 'Mengunci Koordinat...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });

    navigator.geolocation.getCurrentPosition((position) => {
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth; canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        const base64Image = canvas.toDataURL('image/jpeg');
        Swal.close();
        sendData(type, position.coords.latitude, position.coords.longitude, base64Image, position.mocked || false);
    }, () => { Swal.close(); Swal.fire('Error', 'Gagal memuat GPS.', 'error'); }, { enableHighAccuracy: true });
}

function sendData(type, lat, lng, imageBase64, isMock) {
    fetch("{{ route('attendance.store') }}", {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
        body: JSON.stringify({ type: type, latitude: lat, longitude: lng, image: imageBase64, is_mock: isMock ? 1 : 0 })
    })
    .then(response => response.json().then(data => ({ status: response.status, body: data })))
    .then(res => {
        if (res.status === 200) Swal.fire('Berhasil', res.body.message, 'success').then(() => location.reload());
        else Swal.fire('Gagal', res.body.message, 'error');
    });
}
</script>
@endsection