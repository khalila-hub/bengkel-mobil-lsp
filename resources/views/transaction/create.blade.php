@extends('layouts.admin')
@section('page-title', 'Tambah Transaksi')
@section('content')
<div class="mb-3"><a href="/admin/transaction" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:600px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Tambah Transaksi Baru</h5>
        <form action="/admin/transaction" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Booking</label>
                <select name="booking_id" class="form-select" style="border-radius:10px;" required>
                    <option value="">-- Pilih Booking --</option>
                    @foreach($bookings as $b)
                    <option value="{{ $b->id }}">#{{ $b->id }} - {{ $b->user?->name }} ({{ $b->booking_date }})</option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label fw-semibold">Total Service</label><input type="number" name="total_service" class="form-control" style="border-radius:10px;" value="0" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Total Sparepart</label><input type="number" name="total_sparepart" class="form-control" style="border-radius:10px;" value="0" required></div>
                <div class="col-md-4"><label class="form-label fw-semibold">Grand Total</label><input type="number" name="grand_total" class="form-control" style="border-radius:10px;" value="0" required></div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <a href="/admin/transaction" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-dark" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
