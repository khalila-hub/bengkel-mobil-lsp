<!DOCTYPE html>
<html>
<head>
    <title>LuxDrive Auto Care</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #eef1f5;
            font-family: 'Segoe UI', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #0f172a, #1e293b);
            color: white;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar h4 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }

        /* MENU ATAS */
        .menu-top a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #cbd5e1;
            padding: 12px 15px;
            border-radius: 10px;
            text-decoration: none;
            margin-bottom: 8px;
            transition: 0.3s;
        }

        .menu-top a:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
            transform: translateX(5px);
        }

        .active {
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            color: white !important;
        }

        /* BAGIAN BAWAH */
        .sidebar-bottom {
            margin-bottom: 20px;
        }

        .sidebar-bottom a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 10px;
            text-decoration: none;
            margin-bottom: 10px;
            color: #e2e8f0;
            transition: 0.3s;
        }

        .sidebar-bottom a:hover {
            background: rgba(255,255,255,0.08);
            color: white;
        }

        .sidebar-bottom a:last-child {
            color: #f87171;
        }

        .sidebar-bottom a:last-child:hover {
            background: rgba(248,113,113,0.15);
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 30px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div>
        <h4>LuxDrive Auto Care</h4>

        <div class="menu-top">
            <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="/admin/vehicle" class="{{ request()->is('admin/vehicle*') ? 'active' : '' }}">
                <i class="bi bi-car-front"></i> Vehicle
            </a>

            <a href="/admin/booking" class="{{ request()->is('admin/booking*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Booking
            </a>

            <a href="/admin/service">
                <i class="bi bi-tools"></i> Service
            </a>

            <a href="/admin/sparepart">
                <i class="bi bi-gear"></i> Sparepart
            </a>

            <a href="/admin/transaction">
                <i class="bi bi-receipt"></i> Transaksi
            </a>

            <a href="/admin/payment">
                <i class="bi bi-credit-card"></i> Payment
            </a>
        </div>
    </div>

    <!-- BAWAH -->
    <div class="sidebar-bottom">
        <a href="/">
            <i class="bi bi-globe"></i> Landing Page
        </a>

        <a href="/logout">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

</body>
</html>