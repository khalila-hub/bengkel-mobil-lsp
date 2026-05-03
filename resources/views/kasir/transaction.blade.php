@extends('layouts.kasir')
@section('page-title', 'Data Transaksi')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">🧾 Data Transaksi</h5>
        <small class="text-muted">Daftar semua transaksi booking selesai</small>
    </div>
    <a href="/kasir/transaction/create" class="btn btn-warning fw-bold" style="border-radius:10px; color:#0f172a;">
        <i class="bi bi-plus-lg me-1"></i>Buat Transaksi
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#78350f; color:white;">
                <tr>
                    <th style="padding:14px 16px;">No</th>
                    <th style="padding:14px 16px;">Booking ID</th>
                    <th style="padding:14px 16px;">Customer</th>
                    <th style="padding:14px 16px;">Total Service</th>
                    <th style="padding:14px 16px;">Total Sparepart</th>
                    <th style="padding:14px 16px;">Grand Total</th>
                    <th style="padding:14px 16px;">Tanggal</th>
                    <th style="padding:14px 16px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $t)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:14px 16px;">#{{ $t->booking_id }}</td>
                    <td style="padding:14px 16px;">{{ $t->booking?->user?->name ?? '-' }}</td>
                    <td style="padding:14px 16px;">Rp {{ number_format($t->total_service,0,',','.') }}</td>
                    <td style="padding:14px 16px;">Rp {{ number_format($t->total_sparepart,0,',','.') }}</td>
                    <td style="padding:14px 16px;" class="fw-bold">Rp {{ number_format($t->grand_total,0,',','.') }}</td>
                    <td style="padding:14px 16px;">{{ $t->created_at?->format('d M Y') ?? '-' }}</td>
                    <td style="padding:14px 16px; text-align:center;">
                        @if($t->payment?->payment_status === 'lunas')
                            <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:6px 14px;">
                                <i class="bi bi-check-circle me-1"></i>Lunas
                            </span>
                        @else
                            <button type="button"
                                    class="btn btn-sm fw-semibold"
                                    style="background:#fef9c3; color:#854d0e; border-radius:8px; padding:6px 14px;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBayar"
                                    data-id="{{ $t->id }}"
                                    data-total="Rp {{ number_format($t->grand_total,0,',','.') }}"
                                    data-customer="{{ $t->booking?->user?->name ?? '-' }}">
                                <i class="bi bi-credit-card me-1"></i>Bayar
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <div style="font-size:40px; margin-bottom:10px;">🧾</div>
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Konfirmasi Bayar --}}
<div class="modal fade" id="modalBayar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px; border:none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">💳 Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formBayar" method="POST">
                @csrf
                <div class="modal-body pt-2">
                    <p class="text-muted mb-3">Selesaikan pembayaran untuk:</p>
                    <div class="p-3 mb-3" style="background:#fef9c3; border-radius:12px;">
                        <div style="font-size:13px; color:#854d0e;">Customer</div>
                        <div id="modalCustomer" class="fw-bold" style="color:#78350f;"></div>
                        <div style="font-size:13px; color:#854d0e; margin-top:8px;">Total Tagihan</div>
                        <div id="modalTotal" class="fw-bold fs-5" style="color:#78350f;"></div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:13px;">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" style="border-radius:10px;">
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold" style="border-radius:10px; color:#0f172a;">
                        <i class="bi bi-check-lg me-1"></i>Selesaikan Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modalBayar = document.getElementById('modalBayar');
    modalBayar.addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        document.getElementById('modalCustomer').textContent = btn.dataset.customer;
        document.getElementById('modalTotal').textContent    = btn.dataset.total;
        document.getElementById('formBayar').action = '/kasir/transaction/' + btn.dataset.id + '/bayar';
    });
</script>

@endsection