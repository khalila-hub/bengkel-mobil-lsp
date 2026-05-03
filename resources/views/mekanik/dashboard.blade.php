@extends('layouts.mekanik')
@section('page-title', 'Dashboard Mekanik')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; border-left:4px solid #3b82f6;">
            <div style="font-size:12px; color:#64748b;">Total Booking</div>
            <div style="font-size:28px; font-weight:800; color:#0f172a;">{{ $totalBooking }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; border-left:4px solid #f59e0b;">
            <div style="font-size:12px; color:#64748b;">Pending</div>
            <div style="font-size:28px; font-weight:800; color:#d97706;">{{ $pending }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; border-left:4px solid #6366f1;">
            <div style="font-size:12px; color:#64748b;">Dikerjakan</div>
            <div style="font-size:28px; font-weight:800; color:#4f46e5;">{{ $dikerjakan }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3" style="border-radius:14px; border-left:4px solid #10b981;">
            <div style="font-size:12px; color:#64748b;">Selesai</div>
            <div style="font-size:28px; font-weight:800; color:#059669;">{{ $selesai }}</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Booking Terbaru</h6>
            <a href="/mekanik/booking" class="btn btn-sm btn-outline-success" style="border-radius:8px;">Lihat Semua</a>
        </div>
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;"><tr><th>Customer</th><th>Kendaraan</th><th>Tanggal</th><th>Keluhan</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recentBooking as $b)
                <tr>
                    <td>{{ $b->user?->name ?? '-' }}</td>
                    <td>{{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model ?? '' }}</td>
                    <td>{{ $b->booking_date }}</td>
                    <td>{{ Str::limit($b->complaint, 30) ?? '-' }}</td>
                    <td>
                        @if($b->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($b->status == 'dikerjakan') <span class="badge bg-primary">Dikerjakan</span>
                        @elseif($b->status == 'selesai') <span class="badge bg-success">Selesai</span>
                        @else <span class="badge bg-secondary">{{ $b->status }}</span> @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada booking</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
