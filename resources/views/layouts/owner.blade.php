<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Owner - LuxDrive Auto Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { margin:0; background:#f1f5f9; font-family:'Segoe UI',sans-serif; }
        .sidebar { width:250px; height:100vh; position:fixed; top:0; left:0; background:linear-gradient(180deg,#312e81,#3730a3); display:flex; flex-direction:column; justify-content:space-between; }
        .sidebar-header { padding:24px 20px 10px; border-bottom:1px solid rgba(255,255,255,0.1); }
        .brand { font-size:16px; font-weight:800; color:#fff; }
        .role-badge { background:rgba(99,102,241,0.4); border:1px solid #818cf8; color:#c7d2fe; font-size:10px; padding:3px 10px; border-radius:50px; margin-top:8px; display:inline-block; }
        .nav-section { padding:16px 12px 0; }
        .nav-item a { display:flex; align-items:center; gap:10px; color:#c7d2fe; padding:10px 12px; border-radius:10px; text-decoration:none; font-size:13px; margin-bottom:3px; transition:0.2s; }
        .nav-item a:hover { background:rgba(255,255,255,0.1); color:#fff; }
        .nav-item a.active { background:linear-gradient(90deg,#4f46e5,#6366f1); color:white; }
        .sidebar-footer { padding:16px 12px 20px; border-top:1px solid rgba(255,255,255,0.1); }
        .sidebar-footer a { display:flex; align-items:center; gap:10px; color:#c7d2fe; padding:10px 12px; border-radius:10px; text-decoration:none; font-size:13px; margin-bottom:3px; }
        .logout-btn:hover { background:rgba(239,68,68,0.15) !important; color:#f87171 !important; }
        .main { margin-left:250px; padding:28px 30px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .avatar-wrap { cursor:pointer; }
        .avatar-wrap img { width:36px; height:36px; border-radius:50%; object-fit:cover; }
        .avatar { width:36px; height:36px; background:#6366f1; border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-weight:700; font-size:14px; }
        .readonly-badge { background:#e0e7ff; color:#4338ca; font-size:11px; padding:3px 10px; border-radius:50px; }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar">
    <div>
        <div class="sidebar-header">
            <div class="brand">LuxDrive Auto Care</div>
            <div class="role-badge">🧠 OWNER</div>
        </div>
        <div class="nav-section">
            <div class="nav-item"><a href="/owner" class="{{ request()->is('owner') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a></div>
            <div class="nav-item"><a href="/owner/bookings" class="{{ request()->is('owner/bookings*') ? 'active' : '' }}"><i class="bi bi-calendar-check"></i> Semua Booking</a></div>
            <div class="nav-item"><a href="/owner/transactions" class="{{ request()->is('owner/transactions*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Transaksi</a></div>
            <div class="nav-item"><a href="/owner/users" class="{{ request()->is('owner/users*') ? 'active' : '' }}"><i class="bi bi-people"></i> Data User</a></div>
            <div class="nav-item"><a href="/owner/laporan" class="{{ request()->is('owner/laporan*') ? 'active' : '' }}"><i class="bi bi-bar-chart-line"></i> Laporan</a></div>
        </div>
    </div>
    <div class="sidebar-footer">
        <a href="/logout" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</div>
<div class="main">
    <div class="topbar">
        <div>
            <h5 style="font-weight:700; color:#0f172a; margin:0; font-size:20px;">@yield('page-title', 'Dashboard Owner')</h5>
            <span class="readonly-badge"><i class="bi bi-eye me-1"></i>Mode Monitoring</span>
        </div>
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
                <div style="font-size:11px; color:#64748b;">Owner</div>
            </div>
        </div>
    </div>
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
                    <div style="width:100px; height:100px; background:#6366f1; border-radius:50%;
                                display:flex; align-items:center; justify-content:center;
                                color:white; font-weight:700; font-size:36px; margin:0 auto 16px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <div class="fw-bold">{{ auth()->user()->name }}</div>
                <div style="font-size:12px; color:#64748b;" class="mb-3">Owner</div>
                <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="photo" class="form-control" accept="image/*" style="border-radius:10px;">
                    </div>
                    <button type="submit" class="btn w-100 fw-bold" style="background:#6366f1; color:white; border-radius:10px;">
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