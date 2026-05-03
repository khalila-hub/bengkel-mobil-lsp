@extends('layouts.kasir')
@section('page-title', 'Pembayaran Midtrans')
@section('content')

<div class="mb-3">
    <a href="/kasir" class="text-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:520px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-1">💳 Pembayaran via Midtrans</h5>
        <p class="text-muted mb-4" style="font-size:14px;">
            Customer dapat membayar via QRIS, Transfer Bank, atau Kartu Kredit/Debit.
        </p>
        <div class="p-3 mb-4 rounded-3" style="background:#f8fafc; border:1px solid #e2e8f0;">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:13px;">Customer</span>
                <span class="fw-semibold">{{ $transaction->booking?->user?->name ?? 'Umum' }}</span>
            </div>
            @if($transaction->total_service > 0)
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:13px;">Biaya Service</span>
                <span>Rp {{ number_format($transaction->total_service, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($transaction->total_sparepart > 0)
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:13px;">Biaya Sparepart</span>
                <span>Rp {{ number_format($transaction->total_sparepart, 0, ',', '.') }}</span>
            </div>
            @endif
            <hr class="my-2">
            <div class="d-flex justify-content-between">
                <span class="fw-bold">Grand Total</span>
                <span class="fw-bold text-success fs-5">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>
        <button id="pay-button" class="btn btn-warning fw-bold w-100" style="border-radius:10px; color:#0f172a; padding:12px; font-size:16px;">
            <i class="bi bi-credit-card me-2"></i>Bayar Sekarang
        </button>
        <p class="text-center text-muted mt-3 mb-0" style="font-size:12px;">
            Powered by <strong>Midtrans</strong> — Pembayaran aman & terenkripsi 🔒
        </p>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function () { window.location.href = '/kasir/midtrans/finish'; },
            onPending: function () { alert('Menunggu pembayaran...'); window.location.href = '/kasir'; },
            onError:   function () { alert('Pembayaran gagal. Silakan coba lagi.'); },
            onClose:   function () { alert('Popup ditutup sebelum pembayaran selesai.'); }
        });
    });
</script>
@endsection
