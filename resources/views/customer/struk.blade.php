@extends('layouts.customer')
@section('content')
<div class="mb-3">
    <a href="/customer/booking" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:500px; margin:auto;" id="strukCard">
    <div class="card-body p-4">
        {{-- Header --}}
        <div class="text-center mb-4 pb-3" style="border-bottom:2px dashed #e2e8f0;">
            <div class="fw-bold" style="font-size:20px; color:#0f172a;">LuxDrive Auto Care</div>
            <div class="text-muted" style="font-size:12px; margin-top:2px;">Struk Pembayaran Resmi</div>
        </div>

        {{-- Info --}}
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                <span class="text-muted">No. Transaksi</span>
                <span class="fw-semibold">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                <span class="text-muted">Tanggal</span>
                <span class="fw-semibold">{{ $transaction->payment?->payment_date ? \Carbon\Carbon::parse($transaction->payment->payment_date)->format('d M Y') : '-' }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                <span class="text-muted">Customer</span>
                <span class="fw-semibold">{{ $transaction->booking?->user?->name ?? '-' }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                <span class="text-muted">Kendaraan</span>
                <span class="fw-semibold">{{ $transaction->booking?->vehicle?->brand }} {{ $transaction->booking?->vehicle?->model }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                <span class="text-muted">Metode Bayar</span>
                <span class="fw-semibold">{{ ucfirst($transaction->payment?->payment_method ?? '-') }}</span>
            </div>
        </div>

        {{-- Rincian --}}
        <div style="border-top:1px dashed #e2e8f0; border-bottom:1px dashed #e2e8f0; padding:12px 0; margin-bottom:12px;">
            @if($transaction->total_service > 0)
            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                <span>Jasa Service</span>
                <span>Rp {{ number_format($transaction->total_service,0,',','.') }}</span>
            </div>
            @endif
            @if($transaction->total_sparepart > 0)
            <div class="d-flex justify-content-between mb-1" style="font-size:13px;">
                <span>Sparepart</span>
                <span>Rp {{ number_format($transaction->total_sparepart,0,',','.') }}</span>
            </div>
            @endif
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold" style="font-size:16px;">TOTAL</span>
            <span class="fw-black" style="font-size:22px; color:#059669;">Rp {{ number_format($transaction->grand_total,0,',','.') }}</span>
        </div>

        <div class="text-center mt-4 pt-3" style="border-top:2px dashed #e2e8f0;">
            <div style="font-size:12px; color:#94a3b8;">Terima kasih telah mempercayakan kendaraan Anda</div>
            <div style="font-size:12px; color:#94a3b8;">kepada <strong>LuxDrive Auto Care</strong> 🚗</div>
        </div>
    </div>
</div>

<div class="text-center mt-3">
    <button onclick="window.print()" class="btn btn-sm btn-outline-dark" style="border-radius:8px;">
        <i class="bi bi-printer me-1"></i>Cetak Struk
    </button>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #strukCard, #strukCard * { visibility: visible; }
    #strukCard { position: fixed; top: 0; left: 0; width: 100%; }
}
</style>
@endsection
