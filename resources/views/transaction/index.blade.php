@extends('layouts.admin')
@section('page-title', 'Data Transaksi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">🧾 Data Transaksi</h5><small class="text-muted">Kelola semua transaksi servis</small></div>
    <a href="/admin/transaction/create" class="btn btn-dark" style="border-radius:10px; padding:8px 18px;"><i class="bi bi-plus-lg me-1"></i>Tambah Transaksi</a>
</div>
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#1f2937; color:white;">
                <tr><th style="padding:14px 16px;">No</th><th style="padding:14px 16px;">Booking ID</th><th style="padding:14px 16px;">Total Service</th><th style="padding:14px 16px;">Total Sparepart</th><th style="padding:14px 16px;">Grand Total</th><th style="padding:14px 16px;">Tanggal</th><th style="padding:14px 16px; text-align:center;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($data as $i => $t)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:14px 16px;">#{{ $t->booking_id }}</td>
                    <td style="padding:14px 16px;">Rp {{ number_format($t->total_service,0,',','.') }}</td>
                    <td style="padding:14px 16px;">Rp {{ number_format($t->total_sparepart,0,',','.') }}</td>
                    <td style="padding:14px 16px;" class="fw-bold">Rp {{ number_format($t->grand_total,0,',','.') }}</td>
                    <td style="padding:14px 16px;">{{ $t->created_at?->format('d M Y') ?? '-' }}</td>
                    <td style="padding:14px 16px; text-align:center;">
                        <form action="/admin/transaction/{{ $t->id }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:#fef2f2; color:#dc2626; border-radius:8px;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
