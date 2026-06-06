@extends('layouts.dashboard')

@section('title', 'Rekap Absensi Bulanan')

@section('styles')
<style>
    .card { 
        background: var(--surface); border-radius: 24px; padding: 30px; 
        border: 1px solid var(--border); box-shadow: 0 10px 25px rgba(15, 98, 254, 0.02); 
    }
    .card-header-area { 
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 15px;
    }
    .card-header-area h2 { 
        margin: 0; font-size: 16px; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 10px; 
    }
    .filter-form { display: flex; gap: 10px; align-items: center; }
    .form-select { padding: 10px 15px; border-radius: 12px; border: 1px solid var(--border); font-weight: 600; color: var(--text-main); outline: none; }
    .form-select:focus { border-color: var(--primary); }
    .btn-filter { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.2s; }
    .btn-filter:hover { background: var(--primary-hover); }
    
    .history-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
    .history-table th { padding: 15px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; text-align: center; border-bottom: 2px solid var(--border); }
    .history-table td { background: #ffffff; padding: 16px; text-align: center; font-size: 14px; font-weight: 600; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
    .history-table tr:hover td { background: var(--primary-light); }
    .history-table tr td:first-child { border-left: 1px solid var(--border); border-radius: 12px 0 0 12px; }
    .history-table tr td:last-child { border-right: 1px solid var(--border); border-radius: 0 12px 12px 0; }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header-area">
        <h2><i class="fa-solid fa-calendar-check" style="color: var(--primary);"></i> Rekap Absensi Karyawan</h2>
        
        <form action="{{ route('admin.rekap') }}" method="GET" class="filter-form">
            <select name="bulan" class="form-select">
                @for($m=1; $m<=12; $m++)
                    <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == sprintf('%02d', $m) ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>
            
            <select name="tahun" class="form-select">
                @for($y=date('Y'); $y>=2024; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            
            <button type="submit" class="btn-filter"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
        </form>
    </div>

    <table class="history-table">
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th style="color: var(--success);">Tepat Waktu</th>
                <th style="color: var(--warning);">Terlambat (Kali)</th>
                <th style="color: var(--danger);">Total Akumulasi Keterlambatan</th>
            </tr>
        </thead>
        <tbody>
            @if($employees->isEmpty())
                <tr>
                    <td colspan="5" style="background: transparent; color: var(--text-muted); padding: 40px 0;">Tidak ada data karyawan.</td>
                </tr>
            @else
                @foreach($employees as $emp)
                <tr>
                    <td><code>{{ $emp->nik }}</code></td>
                    <td style="text-align: left; padding-left: 30px;">{{ $emp->name }}</td>
                    <td style="color: var(--success);">{{ $emp->total_hadir }} Hari</td>
                    <td style="color: var(--warning);">{{ $emp->total_terlambat }} Kali</td>
                    <td style="color: var(--danger);">
                        @if($emp->total_menit_terlambat > 0)
                            {{ $emp->total_menit_terlambat }} Menit
                        @else
                            <span style="color: var(--success);">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>
@endsection