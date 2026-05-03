@extends('layouts.customer')
@section('content')
<div style="background:linear-gradient(135deg,#141E30,#243B55); border-radius:20px; padding:30px; color:white; margin-bottom:24px;">
    <h4 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}! 👋</h4>
    <p style="color:#94a3b8; margin:0;">Selamat datang di LuxDrive Auto Care</p>
    <div class="d-flex gap-4 mt-3">
        <div><div style="font-size:24px; font-weight:800;">{{ $myVehicles }}</div><div style="font-size:12px; color:#94a3b8;">Kendaraan</div></div>
        <div><div style="font-size:24px; font-weight:800;">{{ $myBookings }}</div><div style="font-size:12px; color:#94a3b8;">Total Booking</div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="/customer/booking/create" class="text-decoration-none">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius:16px; border-left:4px solid #2563eb;">
                <div style="margin-bottom:12px;">
                    <div style="width:52px; height:52px; background:#eff6ff; border-radius:14px;
                                display:flex; align-items:center; justify-content:center;">
                        <i class="bi bi-calendar-check-fill" style="font-size:24px; color:#2563eb;"></i>
                    </div>
                </div>
                <div class="fw-bold">Booking Service</div>
                <small class="text-muted">Jadwalkan servis kendaraan Anda</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="/customer/vehicle" class="text-decoration-none">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius:16px; border-left:4px solid #10b981;">
                <div style="margin-bottom:12px;">
                    <div style="width:52px; height:52px; background:#f0fdf4; border-radius:14px;
                                display:flex; align-items:center; justify-content:center;">
                        <i class="bi bi-car-front-fill" style="font-size:24px; color:#10b981;"></i>
                    </div>
                </div>
                <div class="fw-bold">Kendaraan Saya</div>
                <small class="text-muted">Kelola data kendaraan Anda</small>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="/customer/booking" class="text-decoration-none">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius:16px; border-left:4px solid #f59e0b;">
                <div style="margin-bottom:12px;">
                    <div style="width:52px; height:52px; background:#fffbeb; border-radius:14px;
                                display:flex; align-items:center; justify-content:center;">
                        <i class="bi bi-clock-history" style="font-size:24px; color:#f59e0b;"></i>
                    </div>
                </div>
                <div class="fw-bold">Histori Booking</div>
                <small class="text-muted">Lihat semua booking Anda</small>
            </div>
        </a>
    </div>
</div>

@if($recentBooking->count())
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <div class="p-4" style="border-bottom:1px solid #f1f5f9;"><h6 class="fw-bold mb-0">Booking Terbaru</h6></div>
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;"><tr><th>Kendaraan</th><th>Tanggal</th><th>Keluhan</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($recentBooking as $b)
                <tr>
                    <td>{{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model ?? '' }}</td>
                    <td>{{ $b->booking_date }}</td>
                    <td>{{ Str::limit($b->complaint, 40) ?? '-' }}</td>
                    <td>
                        @if($b->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($b->status == 'dikerjakan') <span class="badge bg-primary">Dikerjakan</span>
                        @elseif($b->status == 'selesai') <span class="badge bg-success">Selesai</span>
                        @else <span class="badge bg-secondary">{{ $b->status }}</span> @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection