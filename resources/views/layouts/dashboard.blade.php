<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - CV AllWebDev</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    @yield('styles')
    
    <style>
        :root {
            --primary: #0f62fe;
            --primary-hover: #0043ce;
            --primary-light: #f0f5ff;
            --primary-gradient: linear-gradient(135deg, #0f62fe 0%, #0043ce 100%);
            --bg-main: #f4f7fc;
            --bg-sidebar: #ffffff;
            --surface: #ffffff;
            --text-main: #1c2434;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --success: #24a148;
            --danger: #da1e28;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-main);
            margin: 0; padding: 0; display: flex; min-height: 100vh; color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        /* --- SIDEBAR STYLING --- */
        .sidebar {
            width: var(--sidebar-width); background: var(--bg-sidebar); display: flex; flex-direction: column;
            position: fixed; top: 0; bottom: 0; left: 0; z-index: 100; border-right: 1px solid var(--border);
            box-shadow: 4px 0 24px rgba(15, 98, 254, 0.01);
        }
        
        .sidebar-brand {
            padding: 24px; display: flex; align-items: center; gap: 14px;
            border-bottom: 1px solid var(--border);
        }
        
        .sidebar-brand .logo-box {
            width: 40px; height: 40px; background: var(--primary-gradient); color: #ffffff;
            border-radius: 12px; display: flex; justify-content: center; align-items: center;
            font-size: 18px; box-shadow: 0 4px 12px rgba(15, 98, 254, 0.2);
        }
        
        .sidebar-brand .brand-info h1 {
            margin: 0; font-size: 15px; font-weight: 800; color: var(--text-main); letter-spacing: -0.3px;
        }
        
        .sidebar-brand .brand-info p {
            margin: 2px 0 0 0; font-size: 11px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;
        }

        .sidebar-menu-wrapper {
            flex-grow: 1; padding: 24px 16px; overflow-y: auto;
        }

        .menu-category {
            font-size: 10px; font-weight: 800; color: #a0aec0; padding: 0 16px; margin-bottom: 10px;
            text-transform: uppercase; letter-spacing: 1px;
        }

        .sidebar-menu { list-style: none; padding: 0; margin: 0 0 24px 0; }
        .sidebar-item { margin-bottom: 6px; }
        
        .sidebar-item a {
            display: flex; align-items: center; gap: 14px; padding: 12px 16px; color: var(--text-muted);
            text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 12px; transition: all 0.2s ease;
        }
        
        .sidebar-item a i { font-size: 16px; width: 20px; text-align: center; }
        
        .sidebar-item a:hover { color: var(--primary); background: var(--primary-light); }
        
        .sidebar-item.active a { background: var(--primary-gradient); color: #ffffff; box-shadow: 0 4px 12px rgba(15, 98, 254, 0.15); }

        .sidebar-footer { padding: 20px 16px; border-top: 1px solid var(--border); }
        
        .btn-sidebar-logout {
            display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 14px;
            background: rgba(218, 30, 40, 0.06); color: var(--danger); border: 1px solid rgba(218, 30, 40, 0.1);
            border-radius: 14px; text-decoration: none; font-weight: 700; font-size: 13px; transition: all 0.2s ease;
            box-sizing: border-box; cursor: pointer;
        }
        .btn-sidebar-logout:hover { background: var(--danger); color: white; border-color: var(--danger); box-shadow: 0 4px 12px rgba(218, 30, 40, 0.15); }

        /* --- MAIN CONTENT AREA --- */
        .main-content { margin-left: var(--sidebar-width); flex-grow: 1; display: flex; flex-direction: column; min-width: 0; }
        
        .top-navbar {
            background: var(--surface); height: 80px; padding: 0 40px;
            display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 90;
        }
        
        .nav-date { font-size: 13px; font-weight: 600; color: var(--text-muted); display: flex; align-items: center; gap: 8px; }
        .nav-date i { color: var(--primary); }

        .admin-profile { display: flex; align-items: center; gap: 14px; }
        .admin-profile h4 { margin: 0; font-size: 14px; font-weight: 700; color: var(--text-main); }
        .admin-profile p { margin: 3px 0 0 0; font-size: 11px; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 0.5px; }
        
        .admin-avatar {
            width: 44px; height: 44px; background: var(--primary-gradient); border-radius: 14px;
            display: flex; align-items: center; justify-content: center; font-weight: 800; color: white; font-size: 16px;
            box-shadow: 0 4px 12px rgba(15, 98, 254, 0.2);
        }
        
        .content-body { padding: 40px; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <div class="logo-box">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        <div class="brand-info">
            <h1>CV AllWebDev</h1>
            <p>E-Absensi Portal</p>
        </div>
    </div>
    
    <div class="sidebar-menu-wrapper">
        @if(Auth::user()->role === 'admin')
            <div class="menu-category">Main Menu</div>
            <ul class="sidebar-menu">
                <li class="sidebar-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Live Dashboard</a>
                </li>
            </ul>

            <div class="menu-category">Data & Shift</div>
            <ul class="sidebar-menu">
                <li class="sidebar-item {{ Request::is('admin/employees*') ? 'active' : '' }}">
                    <a href="{{ route('admin.employees.index') }}"><i class="fa-solid fa-user-group"></i> Data Karyawan</a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/shifts*') ? 'active' : '' }}">
                    <a href="{{ route('admin.shifts.index') }}"><i class="fa-solid fa-business-time"></i> Manajemen Shift</a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/rekap-absensi*') ? 'active' : '' }}">
                    <a href="{{ route('admin.rekap') }}"><i class="fa-solid fa-calendar-check"></i> Rekap Absensi</a>
                </li>
            </ul>
        @else
            <div class="menu-category">Karyawan</div>
            <ul class="sidebar-menu">
                <li class="sidebar-item {{ Request::is('attendance') ? 'active' : '' }}">
                    <a href="{{ route('attendance.index') }}"><i class="fa-solid fa-fingerprint"></i> Menu Presensi</a>
                </li>
                <li class="sidebar-item {{ Request::is('profile*') ? 'active' : '' }}">
                    <a href="{{ route('profile.index') }}"><i class="fa-solid fa-user"></i> Profil Saya</a>
                </li>
                {{-- <li class="sidebar-item">
                    <a href="#"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Klaim</a>
                </li> --}}
            </ul>
        @endif
    </div>
    
    <div class="sidebar-footer">
        <button type="button" class="btn-sidebar-logout" onclick="confirmLogout()">
            <i class="fa-solid fa-power-off"></i> Keluar Aplikasi
        </button>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>

<div class="main-content">
    <div class="top-navbar">
        <div class="nav-date">
            <i class="fa-solid fa-calendar-day"></i> Hari ini: {{ \Carbon\Carbon::now()->format('d M Y') }}
        </div>
        <div class="admin-profile">
            <div style="text-align: right;">
                <h4>{{ Auth::user()->name }}</h4>
                <p>Role: {{ Auth::user()->role }}</p>
            </div>
            <div class="admin-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        </div>
    </div>

    <div class="content-body">
        @yield('content')
    </div>
</div>

<script>
    function confirmLogout() {
        Swal.fire({
            title: 'Keluar Aplikasi?',
            text: "Sesi Anda pada sistem presensi ini akan segera diakhiri.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0f62fe',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        })
    }
</script>

@yield('scripts')
</body>
</html>