<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403 - Akses Ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height:100vh; background:linear-gradient(135deg,#0f172a,#1e3a5f); display:flex; align-items:center; justify-content:center; font-family:'Segoe UI',sans-serif; }
        .box { background:white; border-radius:24px; padding:50px 40px; text-align:center; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,0.4); }
        .icon { font-size:70px; margin-bottom:16px; }
        h2 { font-weight:800; color:#0f172a; margin-bottom:8px; }
        p { color:#64748b; font-size:14px; margin-bottom:24px; }
    </style>
</head>
<body>
<div class="box">
    <div class="icon">🚫</div>
    <h2>Akses Ditolak</h2>
    <p>Anda tidak memiliki izin untuk mengakses halaman ini.<br>Silakan gunakan akun dengan role yang sesuai.</p>
    <a href="javascript:history.back()" class="btn btn-dark me-2" style="border-radius:10px;">← Kembali</a>
    <a href="/logout" class="btn btn-outline-danger" style="border-radius:10px;">Logout</a>
</div>
</body>
</html>
