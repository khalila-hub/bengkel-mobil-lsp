@extends('layouts.kasir')
@section('page-title', 'Edit Pembayaran')
@section('content')

<div class="mb-3">
    <a href="/kasir/payment" class="text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:560px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Edit Pembayaran</h5>
        <form action="/kasir/payment/{{ $data->id }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Transaksi</label>
                <select name="transaction_id" class="form-select" style="border-radius:10px;" required>
                    @foreach($transactions as $t)
                    <option value="{{ $t->id }}" {{ $data->transaction_id==$t->id?'selected':'' }}>
                        #{{ $t->id }} — Rp {{ number_format($t->grand_total,0,',','.') }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Bayar</label>
                    <input type="date" name="payment_date" class="form-control" style="border-radius:10px;"
                           value="{{ $data->payment_date }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jumlah (Rp)</label>
                    <input type="number" name="amount_paid" class="form-control" style="border-radius:10px;"
                           value="{{ $data->amount_paid }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" style="border-radius:10px;">
                        <option value="tunai"   {{ $data->payment_method=='tunai'   ?'selected':'' }}>💵 Tunai</option>
                        <option value="transfer"{{ $data->payment_method=='transfer'?'selected':'' }}>🏦 Transfer Bank</option>
                        <option value="qris"    {{ $data->payment_method=='qris'    ?'selected':'' }}>📱 QRIS</option>
                        <option value="debit"   {{ $data->payment_method=='debit'   ?'selected':'' }}>💳 Kartu Debit</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="payment_status" class="form-select" style="border-radius:10px;">
                        <option value="lunas"  {{ $data->payment_status=='lunas'  ?'selected':'' }}>✅ Lunas</option>
                        <option value="unpaid" {{ $data->payment_status=='unpaid' ?'selected':'' }}>⏳ Belum Bayar</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/kasir/payment" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-primary" style="border-radius:10px;">
                    <i class="bi bi-check2 me-1"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
