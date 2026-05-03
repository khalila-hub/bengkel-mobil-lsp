@extends('layouts.owner')
@section('page-title', 'Laporan Transaksi')
@section('content')
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <div class="p-4" style="border-bottom:1px solid #f1f5f9;"><h6 class="fw-bold mb-0">Semua Transaksi <span class="badge bg-secondary ms-2" style="font-size:11px;">Read Only</span></h6></div>
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;"><tr><th>No</th><th>Booking ID</th><th>Total Service</th><th>Total Sparepart</th><th>Grand Total</th><th>Tanggal</th></tr></thead>
            <tbody>
                @forelse($data as $i => $t)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>#{{ $t->booking_id }}</td>
                    <td>Rp {{ number_format($t->total_service,0,',','.') }}</td>
                    <td>Rp {{ number_format($t->total_sparepart,0,',','.') }}</td>
                    <td><strong>Rp {{ number_format($t->grand_total,0,',','.') }}</strong></td>
                    <td>{{ $t->created_at?->format('d M Y') ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
