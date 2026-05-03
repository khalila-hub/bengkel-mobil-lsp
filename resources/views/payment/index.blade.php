@extends('layouts.admin')
@section('page-title', 'Data Pembayaran')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">💳 Data Pembayaran</h5><small class="text-muted">Kelola semua pembayaran</small></div>
    <a href="/admin/payment/create" class="btn btn-dark" style="border-radius:10px; padding:8px 18px;"><i class="bi bi-plus-lg me-1"></i>Tambah Pembayaran</a>
</div>
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#1f2937; color:white;">
                <tr><th style="padding:14px 16px;">No</th><th style="padding:14px 16px;">Transaksi ID</th><th style="padding:14px 16px;">Tanggal</th><th style="padding:14px 16px;">Jumlah</th><th style="padding:14px 16px;">Metode</th><th style="padding:14px 16px;">Status</th><th style="padding:14px 16px; text-align:center;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($data as $i => $p)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:14px 16px;">#{{ $p->transaction_id }}</td>
                    <td style="padding:14px 16px;">{{ $p->payment_date }}</td>
                    <td style="padding:14px 16px;" class="fw-semibold">Rp {{ number_format($p->amount_paid,0,',','.') }}</td>
                    <td style="padding:14px 16px;">{{ $p->payment_method ?? '-' }}</td>
                    <td style="padding:14px 16px;">
                        @if($p->payment_status == 'lunas')
                            <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:5px 12px;">Lunas</span>
                        @else
                            <span class="badge" style="background:#fee2e2; color:#991b1b; border-radius:8px; padding:5px 12px;">Belum Bayar</span>
                        @endif
                    </td>
                    <td style="padding:14px 16px; text-align:center;">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="/admin/payment/{{ $p->id }}/edit" class="btn btn-sm" style="background:#eff6ff; color:#2563eb; border-radius:8px;"><i class="bi bi-pencil"></i></a>
                            <form action="/admin/payment/{{ $p->id }}" method="POST" onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background:#fef2f2; color:#dc2626; border-radius:8px;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada pembayaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
