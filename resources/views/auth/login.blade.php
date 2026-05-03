<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LuxDrive Auto Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-wrapper {
            display: flex;
            width: 860px;
            min-height: 520px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        }
        /* PANEL KIRI */
        .login-left {
            flex: 1;
            background: linear-gradient(160deg, #1d4ed8, #2563eb, #0ea5e9);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
        }
        .brand-logo { font-size: 22px; font-weight: 800; letter-spacing: 0.5px; }
        .brand-logo span { color: #bfdbfe; }
        .login-left h2 { font-size: 30px; font-weight: 700; line-height: 1.3; }
        .login-left p { color: #bfdbfe; font-size: 14px; margin-top: 10px; }
        .role-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
        .role-chip {
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }
        /* PANEL KANAN */
        .login-right {
            width: 380px;
            background: #fff;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-right h4 { font-weight: 700; font-size: 22px; color: #0f172a; }
        .login-right p.sub { color: #64748b; font-size: 13px; margin-top: 4px; margin-bottom: 28px; }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; }
        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            padding: 11px 14px;
            font-size: 14px;
            transition: 0.2s;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }
        .btn-login {
            background: linear-gradient(90deg, #1d4ed8, #2563eb);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 15px;
            width: 100%;
            transition: 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,0.3); }
        .divider { text-align: center; color: #94a3b8; font-size: 12px; margin: 16px 0; }
        .demo-table { width: 100%; font-size: 11px; color: #64748b; }
        .demo-table td { padding: 2px 0; }
        .demo-table td:last-child { color: #1e40af; font-weight: 600; text-align: right; }
        .input-icon-wrapper { position: relative; }
        .input-icon-wrapper .bi {
            position: absolute; top: 50%; left: 12px;
            transform: translateY(-50%); color: #94a3b8; font-size: 16px;
        }
        .input-icon-wrapper .form-control { padding-left: 38px; }
    </style>
</head>
<body>

<div class="login-wrapper">

    <!-- KIRI -->
    <div class="login-left">
        <div>
            <div class="brand-logo">LuxDrive <span>Auto Care</span></div>
        </div>
        <div>
            <h2>Sistem Manajemen Bengkel Online</h2>
            <p>Kelola booking, servis, pembayaran, dan laporan dalam satu platform terintegrasi.</p>
            <!-- <div class="role-chips">
                <span class="role-chip">👑 Admin</span>
                <span class="role-chip">🔧 Mekanik</span>
                <span class="role-chip">💰 Kasir</span>
                <span class="role-chip">👤 Customer</span>
                <span class="role-chip">🧠 Owner</span>
            </div> -->
        </div>
        <div>
            <small style="color:#93c5fd; font-size:11px;">© 2026 LuxDrive Auto Care. All rights reserved.</small>
        </div>
    </div>

    <!-- KANAN -->
    <div class="login-right">
        <h4>Selamat Datang! 👋</h4>
        <p class="sub">Masuk ke akun Anda untuk melanjutkan</p>

        @if($errors->any())
        <div class="alert alert-danger py-2 px-3" style="border-radius:10px; font-size:13px;">
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success py-2 px-3" style="border-radius:10px; font-size:13px;">
            {{ session('success') }}
        </div>
        @endif

        <form action="/login-proses" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" class="form-control"
                           placeholder="email@example.com"
                           value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-icon-wrapper">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <!-- <div class="divider">— Akun Demo —</div>
        <table class="demo-table">
            <tr><td>👑 Admin</td><td>admin@gmail.com / 123456</td></tr>
            <tr><td>🔧 Mekanik</td><td>mekanik@gmail.com / 123456</td></tr>
            <tr><td>💰 Kasir</td><td>kasir@gmail.com / 123456</td></tr>
            <tr><td>👤 Customer</td><td>customer@gmail.com / 123456</td></tr>
            <tr><td>🧠 Owner</td><td>owner@gmail.com / 123456</td></tr>
        </table> -->

        <p style="text-align:center; margin-top:20px; font-size:13px; color:#64748b;">
            Belum punya akun? <a href="/register" style="color:#2563eb; font-weight:600;">Daftar</a>
        </p>
    </div>

</div>

</body>
</html>
