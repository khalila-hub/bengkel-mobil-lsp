@extends('layouts.customer')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Booking Saya</h4>
        <small class="text-muted">Status booking dan riwayat servis kendaraan</small>
    </div>
    <a href="/customer/booking/create" class="btn btn-primary" style="border-radius:10px;">
        <i class="bi bi-plus-lg me-1"></i>Booking Baru
    </a>
</div>

{{-- Booking Pending (menunggu konfirmasi) --}}
@php $pending = $data->where('status', 'pending'); @endphp
@if($pending->count() > 0)
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">
    <div class="p-3 px-4" style="background:#fef9c3; border-bottom:1px solid #fde68a;">
        <div class="fw-semibold" style="color:#92400e; font-size:14px;">
            <i class="bi bi-clock me-1"></i>Menunggu Konfirmasi Kasir
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;">
                <tr><th>Kendaraan</th><th>Tanggal</th><th>Jam</th><th>Keluhan</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($pending as $b)
                <tr>
                    <td>{{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model }}<br><small class="text-muted">{{ $b->vehicle?->license_plate }}</small></td>
                    <td>{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</td>
                    <td>{{ $b->booking_time }}</td>
                    <td>{{ Str::limit($b->complaint, 35) ?? '-' }}</td>
                    <td><span class="badge bg-warning text-dark">⏳ Pending</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Riwayat (hanya yang sudah diterima / dikerjakan / selesai) --}}
@php $history = $data->whereNotIn('status', ['pending']); @endphp
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="p-4" style="border-bottom:1px solid #f1f5f9;">
        <h6 class="fw-bold mb-0">📋 Riwayat Booking Diterima</h6>
        <small class="text-muted">Hanya tampil setelah booking dikonfirmasi oleh kasir</small>
    </div>
    <div class="card-body p-0">
        @if($history->count() == 0)
        <div class="text-center py-5 text-muted">
            <div style="font-size:48px; margin-bottom:12px;">📭</div>
            <div class="fw-semibold">Belum ada riwayat</div>
            <small>Riwayat muncul setelah booking dikonfirmasi kasir</small>
        </div>
        @else
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;">
                <tr><th>No</th><th>Kendaraan</th><th>Tanggal</th><th>Jam</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($history as $i => $b)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model }}<br><small class="text-muted">{{ $b->vehicle?->license_plate }}</small></td>
                    <td>{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</td>
                    <td>{{ $b->booking_time }}</td>
                    <td>{{ Str::limit($b->complaint, 35) ?? '-' }}</td>
                    <td>
                        @if($b->status=='dikerjakan') <span class="badge bg-primary">🔧 Dikerjakan</span>
                        @elseif($b->status=='selesai') <span class="badge bg-success">✅ Selesai</span>
                        @else <span class="badge bg-secondary">{{ $b->status }}</span>
                        @endif
                    </td>
                    <td>
                        @if($b->status=='selesai' && $b->transaction?->payment?->payment_status=='lunas')
                        <a href="/customer/struk/{{ $b->transaction->id }}"
                           class="btn btn-sm btn-outline-success" style="border-radius:8px; font-size:12px;">
                            <i class="bi bi-receipt me-1"></i>Struk
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
