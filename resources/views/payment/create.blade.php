@extends('layouts.admin')
@section('page-title', 'Tambah Pembayaran')
@section('content')
<div class="mb-3"><a href="/admin/payment" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:550px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Tambah Pembayaran Baru</h5>
        <form action="/admin/payment" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Transaksi</label>
                <select name="transaction_id" class="form-select" style="border-radius:10px;" required>
                    <option value="">-- Pilih Transaksi --</option>
                    @foreach($transactions as $t)
                    <option value="{{ $t->id }}">#{{ $t->id }} - Rp {{ number_format($t->grand_total,0,',','.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Tanggal Bayar</label><input type="date" name="payment_date" class="form-control" style="border-radius:10px;" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Jumlah (Rp)</label><input type="number" name="amount_paid" class="form-control" style="border-radius:10px;" required></div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Metode</label>
                    <select name="payment_method" class="form-select" style="border-radius:10px;">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                        <option value="debit">Kartu Debit</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="payment_status" class="form-select" style="border-radius:10px;">
                        <option value="unpaid">Belum Bayar</option>
                        <option value="lunas">Lunas</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <a href="/admin/payment" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-dark" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
