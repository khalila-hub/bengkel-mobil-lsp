<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Customer - LuxDrive Auto Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { margin:0; background:#f1f5f9; font-family:'Segoe UI',sans-serif; }
        .topnav { position:fixed; top:0; left:0; right:0; height:60px; background:linear-gradient(90deg,#0f172a,#1e3a5f); display:flex; align-items:center; justify-content:space-between; padding:0 30px; z-index:100; box-shadow:0 2px 10px rgba(0,0,0,0.3); }
        .brand { font-size:16px; font-weight:800; color:#fff; }
        .nav-links { display:flex; gap:8px; }
        .nav-links a { color:#94a3b8; padding:8px 14px; border-radius:8px; text-decoration:none; font-size:13px; font-weight:500; transition:0.2s; }
        .nav-links a:hover, .nav-links a.active { background:rgba(255,255,255,0.1); color:#fff; }
        .user-area { display:flex; align-items:center; gap:10px; }
        .avatar-wrap { cursor:pointer; }
        .avatar-wrap img { width:34px; height:34px; border-radius:50%; object-fit:cover; }
        .avatar { width:34px; height:34px; background:#2563eb; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:13px; cursor:pointer; }
        .role-chip { background:rgba(255,255,255,0.15); color:#bfdbfe; font-size:11px; padding:3px 10px; border-radius:50px; }
        .main { margin-top:60px; padding:30px; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="topnav">
    <div class="brand">🚗 LuxDrive Auto Care</div>
    <div class="nav-links">
        <a href="/customer" class="{{ request()->is('customer') ? 'active' : '' }}"><i class="bi bi-house me-1"></i>Home</a>
        <a href="/customer/booking" class="{{ request()->is('customer/booking*') ? 'active' : '' }}"><i class="bi bi-calendar-check me-1"></i>Booking Saya</a>
        <a href="/customer/vehicle" class="{{ request()->is('customer/vehicle*') ? 'active' : '' }}"><i class="bi bi-car-front me-1"></i>Kendaraan</a>
    </div>
    <div class="user-area">
        <span class="role-chip">👤 Customer</span>
        <div class="avatar-wrap" data-bs-toggle="modal" data-bs-target="#modalFoto">
            @if(auth()->user()->photo)
                <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="foto">
            @else
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            @endif
        </div>
        <a href="/logout" style="color:#f87171; font-size:13px; text-decoration:none;"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>
<div class="main">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius:12px;">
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
                <div style="font-size:12px; color:#64748b;" class="mb-3">Customer</div>
                <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="photo" class="form-control" accept="image/*" style="border-radius:10px;">
                    </div>
                    <button type="submit" class="btn w-100 fw-bold" style="background:#2563eb; color:white; border-radius:10px;">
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