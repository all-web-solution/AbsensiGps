<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CV AllWebDev Presensi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f62fe;
            --primary-hover: #0043ce;
            --primary-light: #f0f5ff;
            --primary-gradient: linear-gradient(135deg, #0f62fe 0%, #0043ce 100%);
            --bg-main: #f4f7fc;
            --surface: #ffffff;
            --text-main: #1c2434;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --danger: #da1e28;
        }

        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-main);
            background-image: 
                radial-gradient(at 0% 0%, rgba(15, 98, 254, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(0, 67, 206, 0.05) 0px, transparent 50%);
            margin: 0; padding: 0;
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            box-sizing: border-box;
        }

        .login-card {
            background: var(--surface);
            border-radius: 28px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 40px rgba(15, 98, 254, 0.04), 0 1px 3px rgba(0, 0, 0, 0.02);
            padding: 40px;
            box-sizing: border-box;
            position: relative;
        }

        .login-header { 
            text-align: center; 
            margin-bottom: 35px; 
        }
        
        .login-header .icon-wrapper {
            width: 64px; height: 64px; 
            background: var(--primary-gradient);
            color: #ffffff; 
            border-radius: 18px;
            display: inline-flex; justify-content: center; align-items: center;
            font-size: 26px; margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(15, 98, 254, 0.2);
        }

        .login-header h2 { 
            margin: 0; 
            font-size: 24px; 
            color: var(--text-main); 
            font-weight: 700; 
            letter-spacing: -0.5px;
        }

        .login-header p { 
            margin: 8px 0 0 0; 
            font-size: 14px; 
            color: var(--text-muted); 
            font-weight: 500;
        }
        
        /* Pembungkus grup form input */
        .form-group { 
            margin-bottom: 24px; 
            position: relative; 
        }

        /* Pembungkus khusus untuk memposisikan icon relatif terhadap input abu-abu */
        .input-wrapper {
            position: relative;
            width: 100%;
        }

        /* PERBAIKAN: Posisi icon sekarang dikunci tepat di tengah kotak input */
        .input-wrapper .input-icon { 
            position: absolute; 
            left: 18px; 
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted); 
            font-size: 16px;
            pointer-events: none;
            transition: color 0.2s;
            z-index: 5;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .form-control {
            width: 100%; 
            padding: 16px 18px 16px 48px;
            border: 1px solid var(--border); 
            border-radius: 14px;
            font-size: 14px; 
            font-weight: 600;
            color: var(--text-main);
            background: #fafafa;
            box-sizing: border-box; 
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: #a0aec0;
            font-weight: 500;
        }

        .form-control:focus { 
            border-color: var(--primary); 
            background: var(--surface);
            box-shadow: 0 0 0 4px rgba(15, 98, 254, 0.1); 
        }

        .form-group:focus-within .input-icon {
            color: var(--primary);
        }
        
        .form-helper {
            display: block;
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 8px;
            font-weight: 500;
            line-height: 1.4;
        }
        .form-helper i {
            color: var(--primary);
            margin-right: 3px;
        }
        
        /* PERBAIKAN: Posisi tombol mata dikunci rapi di tengah sebelah kanan */
        .btn-toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0;
            font-size: 16px;
            transition: color 0.2s;
            z-index: 5;
        }
        .btn-toggle-password:hover {
            color: var(--primary);
        }

        .error-alert {
            background: rgba(218, 30, 40, 0.06); 
            color: var(--danger);
            padding: 14px 18px; 
            border-radius: 14px;
            font-size: 13px; 
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid rgba(218, 30, 40, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-login {
            width: 100%; 
            padding: 16px; 
            background: var(--primary-gradient);
            border: none; 
            border-radius: 14px; 
            color: white;
            font-size: 15px; 
            font-weight: 700; 
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(15, 98, 254, 0.15);
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .btn-login:hover { 
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(15, 98, 254, 0.25);
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="icon-wrapper"><i class="fa-solid fa-fingerprint"></i></div>
            <h2>Selamat Datang</h2>
            <p>Sistem Absensi Geolocation Lapangan</p>
        </div>

        @if($errors->any())
            <div class="error-alert">
                <i class="fa-solid fa-circle-exclamation"></i> 
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            <!-- GROUP NIK KARYAWAN -->
            <div class="form-group">
                <label class="form-label">Nomor Induk Karyawan</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input type="text" name="nik" class="form-control" placeholder="Contoh: 12345" value="{{ old('nik') }}" required autocomplete="off">
                </div>
                <small class="form-helper">
                    <i class="fa-solid fa-circle-info"></i> Gunakan kode NIK unik resmi yang didaftarkan oleh HRD.
                </small>
            </div>
            
            <!-- GROUP KATA SANDI -->
            <div class="form-group">
                <label class="form-label">Kata Sandi Akun</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" name="password" id="passwordField" class="form-control" placeholder="Masukkan password Anda" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility()">
                        <i class="fa-solid fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
                <small class="form-helper">
                    <i class="fa-solid fa-circle-info"></i> Password bersifat rahasia untuk memverifikasi absensi Anda.
                </small>
            </div>

            <button type="submit" class="btn-login">Masuk ke Sistem</button>
        </form>
    </div>
    
    <div class="footer-text">
        &copy; {{ date('Y') }} CV AllWebDev. All Rights Reserved.
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('passwordField');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

</body>
</html>