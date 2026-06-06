@extends('layouts.dashboard')

@section('title', 'Manajemen Karyawan')

@section('styles')
<style>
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
        margin: 0; font-size: 16px; font-weight: 700; color: var(--text-main); 
        display: flex; align-items: center; gap: 10px; 
    }
    
    .history-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
    .history-table th { padding: 15px; font-size: 12px; color: var(--text-muted); text-transform: uppercase; text-align: center; border-bottom: 2px solid var(--border); }
    .history-table td { background: #ffffff; padding: 16px; text-align: center; font-size: 14px; font-weight: 600; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
    .history-table tr:hover td { background: var(--primary-light); }
    .history-table tr td:first-child { border-left: 1px solid var(--border); border-radius: 12px 0 0 12px; }
    .history-table tr td:last-child { border-right: 1px solid var(--border); border-radius: 0 12px 12px 0; }
    
    .btn-action { 
        background: var(--primary); color: #ffffff; padding: 10px 18px; border-radius: 12px; 
        text-decoration: none; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; 
        border: none; cursor: pointer; transition: all 0.2s; 
    }
    .btn-action:hover { background: var(--primary-hover); box-shadow: 0 4px 12px rgba(15, 98, 254, 0.2); }
    
    /* --- ALERT VALIDASI STYLE --- */
    .alert-danger-box { background: #fdf2f2; border: 1px solid var(--danger); padding: 16px; border-radius: 14px; margin-bottom: 24px; color: var(--danger); font-weight: 600; font-size: 14px; }
    .alert-danger-box ul { margin: 0; padding-left: 20px; }

    /* --- MODAL EXTENSION STYLING --- */
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(11, 17, 32, 0.4); z-index: 999; backdrop-filter: blur(4px); }
    .modal-box { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 32px; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); z-index: 1000; width: 400px; border: 1px solid var(--border); }
    .modal-box h3 { margin-top: 0; font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 20px; }
    
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 6px; text-transform: uppercase; }
    .form-control { width: 100%; padding: 12px 16px; border-radius: 12px; border: 1px solid var(--border); font-size: 14px; font-weight: 600; box-sizing: border-box; }
    .form-control:focus { outline: none; border-color: var(--primary); background: var(--primary-light); }
</style>
@endsection

@section('content')
@if($errors->any())
    <div class="alert-danger-box">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <script>Swal.fire('Berhasil', "{{ session('success') }}", 'success');</script>
@endif

<div class="card">
    <div class="card-header-area">
        <h2><i class="fa-solid fa-users" style="color: var(--primary);"></i> Database Karyawan Lapangan</h2>
        <button class="btn-action" onclick="openAddModal()"><i class="fa-solid fa-plus"></i> Tambah Karyawan</button>
    </div>

    <table class="history-table">
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Jadwal Shift Kerja</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if($employees->isEmpty())
                <tr>
                    <td colspan="4" style="background: transparent; color: var(--text-muted); padding: 40px 0;">Belum ada data karyawan lapangan yang terdaftar.</td>
                </tr>
            @else
                @foreach($employees as $emp)
                <tr>
                    <td><code>{{ $emp->nik }}</code></td>
                    <td>{{ $emp->name }}</td>
                    <td>
                        <span class="badge" style="background: var(--primary-light); color: var(--primary); padding: 6px 12px; border-radius: 8px;">
                            {{ $emp->shift->name ?? 'Belum Diatur' }}
                        </span>
                    </td>
                    <td>
                        <button class="btn-action" style="background: var(--warning); color: #8a6d1c;" 
                                onclick="openEditModal('{{ $emp->id }}', '{{ $emp->nik }}', '{{ $emp->name }}', '{{ $emp->shift_id }}')">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        
                        <form action="{{ route('admin.employees.destroy', $emp->id) }}" method="POST" style="display:inline;" id="delete-form-{{ $emp->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-action" style="background: rgba(218, 30, 40, 0.1); color: var(--danger);" onclick="confirmDelete('{{ $emp->id }}')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>

<div class="modal-overlay" id="overlayAdd" onclick="closeAddModal()"></div>
<div class="modal-box" id="modalAdd" style="display:none;">
    <h3>Daftarkan Karyawan Baru</h3>
    <form action="{{ route('admin.employees.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nomor Induk Karyawan (NIK)</label>
            <input type="text" name="nik" class="form-control" placeholder="Contoh: 12345" value="{{ old('nik') }}" required>
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" class="form-control" placeholder="Nama asli sesuai KTP" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label>Password Akun</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 6 Karakter" required>
        </div>
        <div class="form-group">
            <label>Alokasi Shift Kerja</label>
            <select name="shift_id" class="form-control" required>
                <option value="">-- Pilih Shift Kerja --</option>
                @foreach($shifts as $s)
                    <option value="{{ $s->id }}" {{ old('shift_id') == $s->id ? 'selected' : '' }}>
                        {{ $s->name }} ({{ substr($s->time_in,0,5) }} - {{ substr($s->time_out,0,5) }} WIB)
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-action" style="width:100%; justify-content:center; margin-top:10px;"><i class="fa-solid fa-floppy-disk"></i> Simpan Anggota</button>
    </form>
</div>

<div class="modal-overlay" id="overlayEdit" onclick="closeEditModal()"></div>
<div class="modal-box" id="modalEdit" style="display:none;">
    <h3>Ubah Data Karyawan</h3>
    <form action="" method="POST" id="formEditEmployee">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nomor Induk Karyawan (NIK)</label>
            <input type="text" name="nik" id="edit_nik" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" id="edit_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password Baru (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin ganti password">
        </div>
        <div class="form-group">
            <label>Alokasi Shift Kerja</label>
            <select name="shift_id" id="edit_shift_id" class="form-control" required>
                @foreach($shifts as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-action" style="width:100%; justify-content:center; margin-top:10px; background:var(--warning); color:#8a6d1c;"><i class="fa-solid fa-pen-to-square"></i> Perbarui Data</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Buka Tutup Modal Tambah Karyawan
    function openAddModal() {
        document.getElementById('overlayAdd').style.display = 'block';
        document.getElementById('modalAdd').style.display = 'block';
    }
    function closeAddModal() {
        document.getElementById('overlayAdd').style.display = 'none';
        document.getElementById('modalAdd').style.display = 'none';
    }

    // Buka Tutup Modal Edit Karyawan & Auto-Fill Data Kolom Form
    function openEditModal(id, nik, name, shiftId) {
        document.getElementById('formEditEmployee').action = `/admin/employees/${id}`;
        document.getElementById('edit_nik').value = nik;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_shift_id').value = shiftId;
        
        document.getElementById('overlayEdit').style.display = 'block';
        document.getElementById('modalEdit').style.display = 'block';
    }
    function closeEditModal() {
        document.getElementById('overlayEdit').style.display = 'none';
        document.getElementById('modalEdit').style.display = 'none';
    }

    // Konfirmasi Hapus Data via SweetAlert
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Akun Karyawan?',
            text: "Seluruh riwayat absensi log milik karyawan ini akan ikut terhapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#da1e28',
            cancelButtonColor: '#6f6f6f',
            confirmButtonText: 'Ya, Hapus Tetap!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        })
    }
</script>
@endsection