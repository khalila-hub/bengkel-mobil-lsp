@extends('layouts.kasir')
@section('page-title', 'Buat Transaksi')
@section('content')

<div class="mb-3">
    <a href="/kasir/transaction" class="text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:620px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Buat Transaksi Baru</h5>
        @if(session('success'))
        <div class="alert alert-success" style="border-radius:10px;">{{ session('success') }}</div>
        @endif
        <form action="/kasir/transaction" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Booking (Status: Selesai)</label>
                <select name="booking_id" class="form-select" style="border-radius:10px;" required>
                    <option value="">-- Pilih Booking --</option>
                    @foreach($bookings as $b)
                    <option value="{{ $b->id }}">#{{ $b->id }} — {{ $b->user?->name }} ({{ $b->booking_date }})</option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Total Service (Rp)</label>
                    <input type="number" name="total_service" id="totalService" class="form-control" style="border-radius:10px;" value="0" oninput="hitungTotal()">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Total Sparepart (Rp)</label>
                    <input type="number" name="total_sparepart" id="totalSparepart" class="form-control" style="border-radius:10px;" value="0" oninput="hitungTotal()">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Grand Total (Rp)</label>
                    <input type="number" name="grand_total" id="grandTotal" class="form-control fw-bold" style="border-radius:10px; background:#f0fdf4;" readonly>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/kasir/transaction" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-warning fw-bold" style="border-radius:10px; color:#0f172a;">
                    <i class="bi bi-check2 me-1"></i>Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function hitungTotal() {
    const s = parseInt(document.getElementById('totalService').value) || 0;
    const sp = parseInt(document.getElementById('totalSparepart').value) || 0;
    document.getElementById('grandTotal').value = s + sp;
}
hitungTotal();
</script>
@endpush
@endsection
