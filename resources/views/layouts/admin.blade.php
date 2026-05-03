<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - LuxDrive Auto Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { margin:0; background:#f1f5f9; font-family:'Segoe UI',sans-serif; }
        .sidebar { width:250px; height:100vh; position:fixed; top:0; left:0; background:linear-gradient(180deg,#0f172a,#1e293b); color:white; display:flex; flex-direction:column; justify-content:space-between; overflow-y:auto; }
        .sidebar-header { padding:24px 20px 10px; border-bottom:1px solid rgba(255,255,255,0.07); }
        .brand { font-size:16px; font-weight:800; color:#fff; }
        .brand small { display:block; font-size:10px; font-weight:400; color:#64748b; margin-top:2px; }
        .role-badge { background:rgba(37,99,235,0.3); border:1px solid #2563eb; color:#93c5fd; font-size:10px; padding:3px 10px; border-radius:50px; margin-top:8px; display:inline-block; }
        .nav-section { padding:16px 12px 0; }
        .nav-label { font-size:10px; color:#475569; text-transform:uppercase; letter-spacing:1px; padding:0 8px; margin-bottom:6px; }
        .nav-item a { display:flex; align-items:center; gap:10px; color:#94a3b8; padding:10px 12px; border-radius:10px; text-decoration:none; font-size:13px; margin-bottom:3px; transition:0.2s; }
        .nav-item a:hover { background:rgba(255,255,255,0.07); color:#fff; }
        .nav-item a.active { background:linear-gradient(90deg,#1d4ed8,#2563eb); color:white; }
        .nav-item a i { width:18px; font-size:15px; }
        .sidebar-footer { padding:16px 12px 20px; border-top:1px solid rgba(255,255,255,0.07); }
        .sidebar-footer a { display:flex; align-items:center; gap:10px; color:#94a3b8; padding:10px 12px; border-radius:10px; text-decoration:none; font-size:13px; transition:0.2s; margin-bottom:3px; }
        .sidebar-footer a:hover { background:rgba(255,255,255,0.07); color:#fff; }
        .logout-btn:hover { background:rgba(239,68,68,0.15) !important; color:#f87171 !important; }
        .main { margin-left:250px; padding:28px 30px; min-height:100vh; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .topbar h5 { font-weight:700; color:#0f172a; margin:0; font-size:20px; }
        .avatar-wrap { cursor:pointer; }
        .avatar-wrap img { width:36px; height:36px; border-radius:50%; object-fit:cover; }
        .avatar { width:36px; height:36px; background:#2563eb; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:14px; }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar">
    <div>
        <div class="sidebar-header">
            <div class="brand">LuxDrive Auto Care <small>Management System</small></div>
            <div class="role-badge">👑 ADMIN</div>
        </div>
        <div class="nav-section">
            <div class="nav-label">Menu Utama</div>
            <div class="nav-item"><a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a></div>
            <div class="nav-item"><a href="/admin/booking" class="{{ request()->is('admin/booking*') ? 'active' : '' }}"><i class="bi bi-calendar-check"></i> Booking</a></div>
            <div class="nav-item"><a href="/admin/vehicle" class="{{ request()->is('admin/vehicle*') ? 'active' : '' }}"><i class="bi bi-car-front"></i> Kendaraan</a></div>
            <div class="nav-label mt-3">Master Data</div>
            <div class="nav-item"><a href="/admin/service" class="{{ request()->is('admin/service*') ? 'active' : '' }}"><i class="bi bi-tools"></i> Layanan</a></div>
            <div class="nav-item"><a href="/admin/sparepart" class="{{ request()->is('admin/sparepart*') ? 'active' : '' }}"><i class="bi bi-gear"></i> Sparepart</a></div>
            <div class="nav-label mt-3">Keuangan</div>
            <div class="nav-item"><a href="/admin/transaction" class="{{ request()->is('admin/transaction*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Transaksi</a></div>
            <div class="nav-item"><a href="/admin/payment" class="{{ request()->is('admin/payment*') ? 'active' : '' }}"><i class="bi bi-credit-card"></i> Pembayaran</a></div>
            <div class="nav-label mt-3">Sistem</div>
            <div class="nav-item"><a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}"><i class="bi bi-people"></i> Manajemen User</a></div>
        </div>
    </div>
    <div class="sidebar-footer">
        <a href="/"><i class="bi bi-globe"></i> Landing Page</a>
        <a href="/logout" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</div>
<div class="main">
    <div class="topbar">
        <h5>@yield('page-title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-2">
            <div class="avatar-wrap" data-bs-toggle="modal" data-bs-target="#modalFoto">
                @if(auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="foto">
                @else
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                @endif
            </div>
            <div>
                <div style="font-weight:600; font-size:13px; color:#0f172a;">{{ auth()->user()->name }}</div>
                <div style="font-size:11px; color:#64748b;">Administrator</div>
            </div>
        </div>
    </div>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius:12px;" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @yield('content')
</div>

{{-- Modal Foto Profil --}}
<div class="modal fade" id="modalFoto" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px; border:none;">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">🖼️ Foto Profil</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                @if(auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                         style="width:100px; height:100px; border-radius:50%; object-fit:cover; margin-bottom:16px;">
                @else
                    <div style="width:100px; height:100px; background:#2563eb; border-radius:50%;
                                display:flex; align-items:center; justify-content:center;
                                color:white; font-weight:700; font-size:36px; margin:0 auto 16px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <div class="fw-bold">{{ auth()->user()->name }}</div>
                <div style="font-size:12px; color:#64748b;" class="mb-3">Administrator</div>
                <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="photo" class="form-control" accept="image/*" style="border-radius:10px;">
                    </div>
                    <button type="submit" class="btn btn-primary w-100" style="border-radius:10px;">
                        <i class="bi bi-upload me-1"></i>Upload Foto
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>