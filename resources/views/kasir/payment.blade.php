@extends('layouts.kasir')
@section('page-title', 'Riwayat Pembayaran')
@section('content')

<div class="mb-4">
    <h5 class="fw-bold mb-0">💳 Riwayat Pembayaran</h5>
    <small class="text-muted">Rekap semua transaksi yang telah lunas</small>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 p-3" style="border-radius:12px; background:#dcfce7; border-left:4px solid #10b981;">
            <div style="font-size:12px; color:#166534;">Total Transaksi Lunas</div>
            <div style="font-size:26px; font-weight:800; color:#14532d;">{{ $data->count() }}</div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 p-3" style="border-radius:12px; background:#fef9c3; border-left:4px solid #f59e0b;">
            <div style="font-size:12px; color:#854d0e;">Total Pendapatan</div>
            <div style="font-size:26px; font-weight:800; color:#78350f;">
                Rp {{ number_format($data->sum('amount_paid'), 0, ',', '.') }}
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#78350f; color:white;">
                <tr>
                    <th style="padding:14px 16px;">No</th>
                    <th style="padding:14px 16px;">Booking ID</th>
                    <th style="padding:14px 16px;">Customer</th>
                    <th style="padding:14px 16px;">Jumlah</th>
                    <th style="padding:14px 16px;">Metode</th>
                    <th style="padding:14px 16px;">Tanggal Lunas</th>
                    <th style="padding:14px 16px; text-align:center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $p)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:14px 16px;">#{{ $p->transaction?->booking_id ?? '-' }}</td>
                    <td style="padding:14px 16px;">{{ $p->transaction?->booking?->user?->name ?? '-' }}</td>
                    <td style="padding:14px 16px;" class="fw-semibold">Rp {{ number_format($p->amount_paid,0,',','.') }}</td>
                    <td style="padding:14px 16px;">
                        <span class="badge" style="background:#e0e7ff; color:#3730a3; border-radius:8px; padding:5px 10px;">
                            {{ ucfirst($p->payment_method ?? '-') }}
                        </span>
                    </td>
                    <td style="padding:14px 16px;">{{ $p->payment_date }}</td>
                    <td style="padding:14px 16px; text-align:center;">
                        <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:5px 12px;">
                            <i class="bi bi-check-circle me-1"></i>Lunas
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <div style="font-size:40px; margin-bottom:10px;">💳</div>
                        Belum ada pembayaran lunas
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection