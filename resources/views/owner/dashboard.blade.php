@extends('layouts.owner')
@section('page-title', 'Dashboard Owner')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; background:linear-gradient(135deg,#4f46e5,#7c3aed); color:white;">
            <div style="font-size:12px; opacity:0.85;">Total User</div>
            <div style="font-size:28px; font-weight:800;">{{ $totalUser }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; background:linear-gradient(135deg,#0d9488,#14b8a6); color:white;">
            <div style="font-size:12px; opacity:0.85;">Kendaraan</div>
            <div style="font-size:28px; font-weight:800;">{{ $totalVehicle }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; background:linear-gradient(135deg,#1d4ed8,#3b82f6); color:white;">
            <div style="font-size:12px; opacity:0.85;">Total Booking</div>
            <div style="font-size:28px; font-weight:800;">{{ $totalBooking }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; background:linear-gradient(135deg,#059669,#10b981); color:white;">
            <div style="font-size:12px; opacity:0.85;">Selesai</div>
            <div style="font-size:28px; font-weight:800;">{{ $bookingSelesai }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; background:linear-gradient(135deg,#d97706,#f59e0b); color:white;">
            <div style="font-size:12px; opacity:0.85;">Transaksi</div>
            <div style="font-size:28px; font-weight:800;">{{ $totalTransaction }}</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; background:linear-gradient(135deg,#dc2626,#ef4444); color:white;">
            <div style="font-size:12px; opacity:0.85;">Pendapatan</div>
            <div style="font-size:15px; font-weight:800;">Rp {{ number_format($totalIncome,0,',','.') }}</div>
        </div>
    </div>
</div>

<div class="alert" style="background:#ede9fe; border:1px solid #c4b5fd; border-radius:12px; color:#5b21b6; font-size:13px;">
    <i class="bi bi-eye me-2"></i><strong>Mode Monitoring:</strong> Anda hanya dapat melihat data, tidak dapat mengubah apapun.
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <div class="p-4" style="border-bottom:1px solid #f1f5f9;">
            <h6 class="fw-bold mb-0">Booking Terbaru</h6>
        </div>
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;"><tr><th>Customer</th><th>Kendaraan</th><th>Tanggal</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recentBooking as $b)
                <tr>
                    <td>{{ $b->user?->name ?? '-' }}</td>
                    <td>{{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model ?? '' }}</td>
                    <td>{{ $b->booking_date }}</td>
                    <td>
                        @if($b->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($b->status == 'dikerjakan') <span class="badge bg-primary">Dikerjakan</span>
                        @elseif($b->status == 'selesai') <span class="badge bg-success">Selesai</span>
                        @else <span class="badge bg-secondary">{{ $b->status }}</span> @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
