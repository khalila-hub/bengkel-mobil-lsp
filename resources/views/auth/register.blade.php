<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - LuxDrive Auto Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a, #1e3a5f, #0f172a);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            width: 460px; border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4); border: none; padding: 40px;
        }
        .brand { font-weight: 800; color: #1d4ed8; font-size: 18px; margin-bottom: 6px; }
        h4 { font-weight: 700; color: #0f172a; }
        .sub { color: #64748b; font-size: 13px; margin-bottom: 24px; }
        .form-control { border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 11px 14px; font-size: 14px; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.12); }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; }
        .btn-register {
            background: linear-gradient(90deg, #1d4ed8, #2563eb);
            color: white; border: none; border-radius: 10px;
            padding: 12px; font-weight: 600; width: 100%; font-size: 15px;
        }
        .btn-register:hover { opacity: 0.9; }
    </style>
</head>
<body>
<div class="card">
    <div class="brand">LuxDrive Auto Care</div>
    <h4>Buat Akun Baru</h4>
    <p class="sub">Daftar sebagai Customer untuk booking servis</p>

    @if($errors->any())
    <div class="alert alert-danger py-2 px-3" style="border-radius:10px; font-size:13px;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="/register-proses" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@example.com" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn-register">Daftar Sekarang</button>
    </form>
    <p style="text-align:center; margin-top:16px; font-size:13px; color:#64748b;">
        Sudah punya akun? <a href="/login" style="color:#2563eb; font-weight:600;">Login</a>
    </p>
</div>
</body>
</html>
