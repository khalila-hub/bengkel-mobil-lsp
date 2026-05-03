@extends('layouts.admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<style>
.stat-card { border-radius:16px; padding:22px; color:white; transition:0.3s; }
.stat-card:hover { transform:translateY(-4px); box-shadow:0 12px 30px rgba(0,0,0,0.15); }
.stat-icon { width:50px; height:50px; border-radius:12px; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; font-size:22px; margin-bottom:12px; }
.bg-blue   { background:linear-gradient(135deg,#1d4ed8,#3b82f6); }
.bg-green  { background:linear-gradient(135deg,#059669,#10b981); }
.bg-orange { background:linear-gradient(135deg,#d97706,#f59e0b); }
.bg-red    { background:linear-gradient(135deg,#dc2626,#ef4444); }
.bg-purple { background:linear-gradient(135deg,#7c3aed,#8b5cf6); }
.bg-teal   { background:linear-gradient(135deg,#0d9488,#14b8a6); }
</style>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="stat-card bg-blue">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div style="font-size:28px;font-weight:800;">{{ $totalUser }}</div>
            <div style="font-size:12px;opacity:0.85;">Total User</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card bg-green">
            <div class="stat-icon"><i class="bi bi-car-front"></i></div>
            <div style="font-size:28px;font-weight:800;">{{ $totalVehicle }}</div>
            <div style="font-size:12px;opacity:0.85;">Kendaraan</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card bg-orange">
            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div style="font-size:28px;font-weight:800;">{{ $totalBooking }}</div>
            <div style="font-size:12px;opacity:0.85;">Booking</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card bg-purple">
            <div class="stat-icon"><i class="bi bi-gear"></i></div>
            <div style="font-size:28px;font-weight:800;">{{ $totalSparepart }}</div>
            <div style="font-size:12px;opacity:0.85;">Sparepart</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card bg-teal">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div style="font-size:28px;font-weight:800;">{{ $totalTransaction }}</div>
            <div style="font-size:12px;opacity:0.85;">Transaksi</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stat-card bg-red">
            <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
            <div style="font-size:18px;font-weight:800;">Rp {{ number_format($totalIncome,0,',','.') }}</div>
            <div style="font-size:12px;opacity:0.85;">Pendapatan</div>
        </div>
    </div>
</div>

{{-- PERFORMA BENGKEL (full width) --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Performa Bengkel</h6>
        <canvas id="perfChart" style="height:220px; max-height:220px;"></canvas>
    </div>
</div>

{{-- GRAFIK PENDAPATAN (full width, di bawah performa) --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Grafik Pendapatan</h6>
        <canvas id="incomeChart" style="height:200px; max-height:200px;"></canvas>
    </div>
</div>

{{-- SHORTCUT MENU --}}
<div class="row g-3">
    <div class="col-md-4">
        <a href="/admin/booking" class="text-decoration-none">
            <div class="card border-0 shadow-sm p-3" style="border-radius:14px; border-left:4px solid #3b82f6;">
                <div class="d-flex align-items-center gap-3">
                    <div style="font-size:30px;">📋</div>
                    <div><div class="fw-bold">Kelola Booking</div><small class="text-muted">Lihat & atur semua booking</small></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="/admin/sparepart" class="text-decoration-none">
            <div class="card border-0 shadow-sm p-3" style="border-radius:14px; border-left:4px solid #8b5cf6;">
                <div class="d-flex align-items-center gap-3">
                    <div style="font-size:30px;">⚙️</div>
                    <div><div class="fw-bold">Stok Sparepart</div><small class="text-muted">Manajemen inventori</small></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="/admin/users" class="text-decoration-none">
            <div class="card border-0 shadow-sm p-3" style="border-radius:14px; border-left:4px solid #10b981;">
                <div class="d-flex align-items-center gap-3">
                    <div style="font-size:30px;">👥</div>
                    <div><div class="fw-bold">Manajemen User</div><small class="text-muted">CRUD semua user & role</small></div>
                </div>
            </div>
        </a>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ── Performa Bengkel (Bar) ──────────────────────────────────────
new Chart(document.getElementById('perfChart'), {
    type: 'bar',
    data: {
        labels: ['Service', 'Sparepart', 'Booking', 'Transaksi'],
        datasets: [{
            label: 'Performa (%)',
            data: [85, 70, 90, 75],
            backgroundColor: ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b'],
            borderRadius: 10,
            barThickness: 50
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + ctx.parsed.y + '%'
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: val => val + '%',
                    font: { size: 12 }
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 13, weight: '600' } }
            }
        }
    }
});

// ── Grafik Pendapatan (Line) ────────────────────────────────────
new Chart(document.getElementById('incomeChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Pendapatan',
            data: [1200000, 1900000, 3000000, 2500000, 3200000, 4000000],
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#2563eb',
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: val => 'Rp ' + (val/1000000).toFixed(1) + 'jt',
                    font: { size: 11 }
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 12 } }
            }
        }
    }
});
</script>
@endpush