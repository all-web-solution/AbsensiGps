@extends('layouts.dashboard')

@section('title', 'Profil Saya')

@section('styles')
<style>
    .profile-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
    .card { background: var(--surface); border-radius: 24px; padding: 30px; border: 1px solid var(--border); box-shadow: 0 10px 25px rgba(15, 98, 254, 0.02); }
    .profile-avatar-wrapper { text-align: center; padding: 20px 0; }
    .profile-avatar { width: 110px; height: 110px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 42px; font-weight: bold; color: white; margin: 0 auto 15px auto; box-shadow: 0 8px 20px rgba(15, 98, 254, 0.2); }
    .profile-name { font-size: 20px; font-weight: 700; color: var(--text-main); margin: 0; }
    .profile-role { font-size: 13px; font-weight: 700; color: var(--primary); text-transform: uppercase; margin: 6px 0 0 0; }
    
    .stats-mini-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 25px; border-top: 1px solid var(--border); padding-top: 20px; }
    .stat-mini-box { text-align: center; }
    .stat-mini-box h5 { margin: 0; font-size: 18px; font-weight: 700; color: var(--text-main); }
    .stat-mini-box p { margin: 4px 0 0 0; font-size: 11px; color: var(--text-muted); font-weight: 600; }

    .info-list { list-style: none; padding: 0; margin: 0; }
    .info-item { display: flex; justify-content: space-between; padding: 16px 0; border-bottom: 1px solid var(--border); font-size: 14px; }
    .info-item:last-child { border: none; }
    .info-label { color: var(--text-muted); font-weight: 600; }
    .info-value { color: var(--text-main); font-weight: 700; }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: 13px; font-weight: 700; color: var(--text-muted); margin-bottom: 8px; }
    .form-control { width: 100%; padding: 12px 16px; border-radius: 12px; border: 1px solid var(--border); font-size: 14px; font-weight: 600; box-sizing: border-box; }
    .form-control:focus { outline: none; border-color: var(--primary); background: var(--primary-light); }
    .btn-submit { background: var(--primary); color: white; border: none; padding: 12px 24px; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; width: 100%; transition: all 0.2s; }
    .btn-submit:hover { background: var(--primary-hover); }
</style>
@endsection

@section('content')
@if(session('success'))
    <script>Swal.fire('Berhasil', "{{ session('success') }}", 'success');</script>
@endif

<div class="profile-grid">
    <div class="card">
        <div class="profile-avatar-wrapper">
            <div class="profile-avatar">{{ strtoupper(substr($employee->name, 0, 1)) }}</div>
            <h3 class="profile-name">{{ $employee->name }}</h3>
            <div class="profile-role">ID Karyawan: {{ $employee->nik }}</div>
        </div>
        
        <div class="stats-mini-grid">
            <div class="stat-mini-box">
                <h5>{{ $totalPresensi }}</h5>
                <p>Total Absen</p>
            </div>
            <div class="stat-mini-box">
                <h5 style="color: var(--success);">{{ $totalHadir }}</h5>
                <p>Tepat Waktu</p>
            </div>
            <div class="stat-mini-box">
                <h5 style="color: var(--danger);">{{ $totalTerlambat }}</h5>
                <p>Terlambat</p>
            </div>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 30px;">
        <div class="card">
            <h3 style="margin-top:0; font-size:16px; font-weight:700; color:var(--text-main); margin-bottom:20px;">
                <i class="fa-solid fa-address-card" style="color: var(--primary);"></i> Informasi Akun Lapangan
            </h3>
            <ul class="info-list">
                <li class="info-item">
                    <span class="info-label">Nomor Induk Karyawan (NIK)</span>
                    <span class="info-value">{{ $employee->nik }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $employee->name }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Sistem Penugasan / Role</span>
                    <span class="info-value" style="text-transform: uppercase;">{{ $employee->role }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Grup Jadwal Shift</span>
                    <span class="info-value">{{ $employee->shift_name }}</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Jam Batas Masuk</span>
                    <span class="info-value" style="color: var(--success);">{{ substr($employee->shift_in, 0, 5) }} WIB</span>
                </li>
                <li class="info-item">
                    <span class="info-label">Jam Batas Pulang</span>
                    <span class="info-value" style="color: var(--danger);">{{ substr($employee->shift_out, 0, 5) }} WIB</span>
                </li>
            </ul>
        </div>

        <div class="card">
            <h3 style="margin-top:0; font-size:16px; font-weight:700; color:var(--text-main); margin-bottom:20px;">
                <i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> Keamanan & Ganti Password
            </h3>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                    @error('current_password') <span style="color:var(--danger); font-size:12px;">{{ $message }}</span> @enderror
                </div>
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter" required>
                        @error('new_password') <span style="color:var(--danger); font-size:12px;">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>
                <button type="submit" class="btn-submit"><i class="fa-solid fa-key"></i> Simpan Password Baru</button>
            </form>
        </div>
    </div>
</div>
@endsection