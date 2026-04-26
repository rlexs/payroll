<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= $app_name ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d2137 0%, #1a3a5c 50%, #2557a7 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-wrap {
            display: flex;
            width: 900px;
            max-width: 95vw;
            min-height: 540px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        }
        .login-left {
            flex: 1;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 50px 40px;
            display: flex; flex-direction: column; justify-content: space-between;
            color: white;
        }
        .login-left .brand { display: flex; align-items: center; gap: 14px; }
        .brand-icon {
            width: 52px; height: 52px;
            background: #f4a261; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: white;
        }
        .brand h3 { margin: 0; font-weight: 800; font-size: 20px; }
        .brand small { color: rgba(255,255,255,0.6); font-size: 12px; }
        .login-hero h2 { font-size: 28px; font-weight: 800; line-height: 1.3; }
        .login-hero p { color: rgba(255,255,255,0.65); font-size: 14px; margin-top: 10px; }
        .features { display: flex; flex-direction: column; gap: 10px; }
        .feature-item { display: flex; align-items: center; gap: 10px; font-size: 13px; color: rgba(255,255,255,0.75); }
        .feature-item i { color: #f4a261; width: 16px; }
        .login-right {
            width: 380px;
            background: white;
            padding: 50px 40px;
            display: flex; flex-direction: column; justify-content: center;
        }
        .login-right h4 { font-size: 22px; font-weight: 800; color: #1a3a5c; margin-bottom: 6px; }
        .login-right p { color: #888; font-size: 13px; margin-bottom: 28px; }
        .form-group label { font-size: 12px; font-weight: 700; color: #444; }
        .form-control {
            border-radius: 10px; border: 2px solid #eee;
            padding: 11px 14px; font-size: 14px;
            transition: border-color .2s;
        }
        .form-control:focus { border-color: #2557a7; box-shadow: none; }
        .input-group .form-control { border-right: none; }
        .input-group-text { background: white; border: 2px solid #eee; border-left: none; border-radius: 0 10px 10px 0; color: #aaa; cursor: pointer; }
        .btn-login {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, #1a3a5c, #2557a7);
            color: white; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; margin-top: 10px;
            transition: opacity .2s;
        }
        .btn-login:hover { opacity: .9; }
        .divider { text-align: center; margin: 20px 0; position: relative; }
        .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #eee; }
        .divider span { background: white; padding: 0 12px; font-size: 12px; color: #aaa; position: relative; }
        .demo-creds { background: #f8f9fa; border-radius: 10px; padding: 12px 14px; font-size: 12px; color: #666; }
        .demo-creds strong { color: #333; }
        @media (max-width: 700px) {
            .login-left { display: none; }
            .login-right { width: 100%; padding: 40px 28px; }
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <!-- Left Panel -->
    <div class="login-left">
        <div class="brand">
            <div class="brand-icon"><i class="fas fa-coins"></i></div>
            <div>
                <h3><?= $app_name ?></h3>
                <small>Human Resources & Payroll Management</small>
            </div>
        </div>
        <div class="login-hero">
            <h2>Kelola SDM &amp; Payroll<br>Lebih Mudah &amp; Efisien</h2>
            <p>Sistem informasi payroll terintegrasi dengan manajemen karyawan, absensi, dan laporan lengkap.</p>
        </div>
        <div class="features">
            <div class="feature-item"><i class="fas fa-users"></i> Manajemen data karyawan lengkap</div>
            <div class="feature-item"><i class="fas fa-calendar-check"></i> Rekap absensi multi-shift otomatis</div>
            <div class="feature-item"><i class="fas fa-money-check-alt"></i> Kalkulasi payroll akurat & cepat</div>
            <div class="feature-item"><i class="fas fa-file-excel"></i> Export laporan ke Excel</div>
            <div class="feature-item"><i class="fas fa-plug"></i> REST API untuk integrasi mesin absensi</div>
        </div>
    </div>
    <!-- Right Panel -->
    <div class="login-right">
        <h4>Selamat Datang!</h4>
        <p>Masuk untuk mengakses sistem payroll</p>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger py-2 px-3" style="font-size:13px;border-radius:8px">
            <i class="fas fa-exclamation-circle mr-1"></i><?= $this->session->flashdata('error') ?>
        </div>
        <?php endif; ?>

        <?= form_open('login', ['id' => 'loginForm']) ?>
            <div class="form-group">
                <label>USERNAME</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-group">
                <label>PASSWORD</label>
                <div class="input-group">
                    <input type="password" name="password" id="pwdInput" class="form-control" placeholder="Masukkan password" required>
                    <div class="input-group-text" onclick="togglePwd()"><i class="fas fa-eye" id="eyeIcon"></i></div>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt mr-2"></i>MASUK
            </button>
        <?= form_close() ?>

        <div class="divider"><span>Info Akses Demo</span></div>
        <div class="demo-creds">
            <strong>Username:</strong> admin &nbsp;|&nbsp; <strong>Password:</strong> password
        </div>
    </div>
</div>

<script>
function togglePwd() {
    var inp = document.getElementById('pwdInput');
    var ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        ico.className = 'fas fa-eye';
    }
}
</script>
</body>
</html>
