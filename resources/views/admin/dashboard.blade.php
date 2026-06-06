@extends('layouts.dashboard')

@section('title', 'Admin Dashboard - CV AllWebDev')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    .stats-grid { 
        display: grid; 
        grid-template-columns: repeat(4, 1fr); 
        gap: 24px; 
        margin-bottom: 32px; 
    }
    .stat-card { 
        background: var(--surface); 
        border-radius: 20px; 
        padding: 24px; 
        border: 1px solid var(--border); 
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        box-shadow: 0 10px 25px rgba(15, 98, 254, 0.02); 
    }
    .stat-card.card-primary-focus { 
        background: var(--primary-gradient); 
        color: #ffffff; 
        border: none; 
        box-shadow: 0 10px 25px rgba(15, 98, 254, 0.15); 
    }
    .stat-info h3 { margin: 0; font-size: 32px; font-weight: 700; }
    .stat-card:not(.card-primary-focus) h3 { color: var(--text-main); }
    .stat-info p { margin: 4px 0 0 0; font-size: 13px; font-weight: 600; color: var(--text-muted); }
    .stat-card.card-primary-focus p { color: rgba(255, 255, 255, 0.8); }
    
    .stat-icon { 
        width: 52px; 
        height: 52px; 
        border-radius: 14px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 20px; 
    }
    .stat-card.card-primary-focus .stat-icon { background: rgba(255, 255, 255, 0.15); color: #ffffff; }
    .icon-blue { background: var(--primary-light); color: var(--primary); }
    .icon-green { background: rgba(36, 161, 72, 0.08); color: var(--success); }
    .icon-amber { background: rgba(241, 194, 27, 0.08); color: var(--warning); }

    .dashboard-grid { 
        display: grid; 
        grid-template-columns: 1.8fr 1.2fr; 
        gap: 24px; 
    }
    .card { 
        background: var(--surface); 
        border-radius: 24px; 
        padding: 30px; 
        border: 1px solid var(--border); 
        box-shadow: 0 10px 25px rgba(15, 98, 254, 0.02); 
    }
    .card-header-area { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 24px; 
    }
    .card-header-area h2 { 
        margin: 0; 
        font-size: 16px; 
        font-weight: 700; 
        color: var(--text-main); 
        display: flex; 
        align-items: center; 
        gap: 10px; 
    }
    
    #live-map { 
        width: 100%; 
        height: 480px; 
        border-radius: 16px; 
        z-index: 1; 
        border: 1px solid var(--border); 
    }
    
    .log-list { list-style: none; padding: 0; margin: 0; max-height: 480px; overflow-y: auto; }
    .log-item { display: flex; align-items: center; gap: 14px; padding: 16px 0; border-bottom: 1px solid var(--border); }
    .log-item:last-child { border: none; }
    
    .log-img-wrapper { 
        width: 44px; 
        height: 44px; 
        border-radius: 12px; 
        background: var(--primary-light); 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-weight: 700; 
        color: var(--primary); 
        overflow: hidden; 
        border: 1px solid var(--border); 
    }
    .log-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
    
    .log-info h4 { margin: 0; font-size: 14px; font-weight: 700; color: var(--text-main); }
    .log-info p { margin: 4px 0 0 0; font-size: 12px; color: var(--text-muted); font-weight: 500; }
    
    .btn-export { 
        background: var(--primary); 
        color: #ffffff; 
        padding: 10px 18px; 
        border-radius: 12px; 
        text-decoration: none; 
        font-weight: 700; 
        font-size: 13px; 
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        border: none; 
        cursor: pointer; 
        transition: all 0.2s; 
    }
    .btn-export:hover { 
        background: var(--primary-hover); 
        box-shadow: 0 4px 12px rgba(15, 98, 254, 0.2); 
    }
    
    .badge { margin-left: auto; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; }
    .badge-success { background: rgba(36, 161, 72, 0.08); color: var(--success); }
    .badge-danger { background: rgba(218, 30, 40, 0.08); color: var(--danger); }
</style>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card card-primary-focus">
        <div class="stat-info">
            <h3>{{ count($allEmployees ?? []) }}</h3>
            <p>Total Karyawan</p>
        </div>
        <div class="stat-icon"><i class="fa-solid fa-user-group"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $todayAttendances->where('status', 'Hadir')->count() }}</h3>
            <p>Hadir Tepat Waktu</p>
        </div>
        <div class="stat-icon icon-green"><i class="fa-solid fa-circle-check"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ $todayAttendances->where('status', 'Terlambat')->count() }}</h3>
            <p>Terlambat Masuk</p>
        </div>
        <div class="stat-icon icon-amber"><i class="fa-solid fa-business-time"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3>{{ count($allEmployees ?? []) - count($todayAttendances ?? []) }}</h3>
            <p>Belum Absen</p>
        </div>
        <div class="stat-icon icon-blue"><i class="fa-solid fa-user-slash"></i></div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header-area">
            <h2><i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> Real-Time Geolocation Map</h2>
        </div>
        <div id="live-map"></div>
    </div>

    <div class="card">
        <div class="card-header-area">
            <h2><i class="fa-solid fa-list-ul" style="color: var(--primary);"></i> Log Aktivitas</h2>
            <a href="{{ route('admin.export.excel') }}" class="btn-export">
                <i class="fa-solid fa-cloud-arrow-down"></i> Export XLS
            </a>
        </div>
        
        <ul class="log-list">
            @if($todayAttendances->isEmpty())
                <div style="text-align: center; color: var(--text-muted); padding-top: 130px;">
                    <i class="fa-solid fa-rectangle-list" style="font-size: 36px; margin-bottom: 10px; color: #cbd5e1;"></i>
                    <p style="font-size: 13px; margin: 0; font-weight: 600;">Belum ada aktivitas kehadiran hari ini.</p>
                </div>
            @else
                @foreach($todayAttendances as $row)
                    <li class="log-item">
                        <div class="log-img-wrapper">
                            @if($row->image_in)
                                <img src="{{ $row->image_in }}" alt="Selfie">
                            @else
                                {{ strtoupper(substr($row->user->name ?? 'K', 0, 1)) }}
                            @endif
                        </div>
                        <div class="log-info">
                            <h4>{{ $row->user->name ?? 'Karyawan' }}</h4>
                            <p><i class="fa-solid fa-clock" style="color: var(--primary);"></i> Jam {{ substr($row->time_in, 0, 5) }} WIB</p>
                        </div>
                        <span class="badge {{ $row->status == 'Terlambat' ? 'badge-danger' : 'badge-success' }}">
                            {{ $row->status }}
                        </span>
                    </li>
                @endforeach
            @endif
        </ul>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Inisialisasi peta dan kunci koordinat ke area Jonggol/Cileungsi kamu
    const map = L.map('live-map').setView([-6.4526, 107.0544], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Looping data koordinat absensi dari database untuk dijadikan pin/marker peta
    @foreach($todayAttendances as $presence)
        @if($presence->latitude_in && $presence->longitude_in)
            L.marker([{{ $presence->latitude_in }}, {{ $presence->longitude_in }}])
                .addTo(map)
                .bindPopup("<b>{{ $presence->user->name ?? 'Karyawan' }}</b><br>Status: {{ $presence->status }}<br>Waktu: {{ $presence->time_in }} WIB");
        @endif
    @endforeach
</script>
@endsection