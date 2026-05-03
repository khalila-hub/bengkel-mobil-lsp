@extends('layouts.kasir')
@section('page-title', 'Dashboard Kasir')
@section('content')

<style>
/* Fix tabel tidak overflow sidebar */
.table-responsive { overflow-x: auto; }
table { width: 100%; table-layout: auto; }
table td, table th { white-space: nowrap; }
.payment-option { transition: all 0.15s; border-color: #e2e8f0 !important; }
.payment-option:hover { border-color: #94a3b8 !important; background: #f8fafc; }
.payment-option.selected { border-color: #1d4ed8 !important; background: #eff6ff; }
.payment-option.selected span { color: #1d4ed8; }
</style>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 p-3" style="border-radius:14px; background:linear-gradient(135deg,#78350f,#92400e); color:white;">
            <div style="font-size:10px; opacity:0.8; letter-spacing:1px;">ANTRIAN</div>
            <div style="font-size:30px; font-weight:900; line-height:1.1; margin-top:4px;">{{ $antrian->count() }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">Menunggu diproses</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 p-3" style="border-radius:14px; background:linear-gradient(135deg,#d97706,#f59e0b); color:white;">
            <div style="font-size:10px; opacity:0.8; letter-spacing:1px;">TOTAL TRANSAKSI</div>
            <div style="font-size:30px; font-weight:900; line-height:1.1; margin-top:4px;">{{ $totalTransaksi }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">Semua transaksi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 p-3" style="border-radius:14px; background:linear-gradient(135deg,#059669,#10b981); color:white;">
            <div style="font-size:10px; opacity:0.8; letter-spacing:1px;">LUNAS</div>
            <div style="font-size:30px; font-weight:900; line-height:1.1; margin-top:4px;">{{ $lunas }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">Pembayaran selesai</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 p-3" style="border-radius:14px; background:linear-gradient(135deg,#1d4ed8,#3b82f6); color:white;">
            <div style="font-size:10px; opacity:0.8; letter-spacing:1px;">TOTAL PEMASUKAN</div>
            <div style="font-size:16px; font-weight:900; line-height:1.2; margin-top:4px;">Rp {{ number_format($totalIncome,0,',','.') }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">Dari pembayaran lunas</div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success mb-3" style="border-radius:10px;">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger mb-3" style="border-radius:10px;">{{ session('error') }}</div>
@endif

{{-- TABEL ANTRIAN SERVICE --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">
    <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid #f1f5f9;">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-bell-fill text-warning me-1"></i>Antrian Booking Service</h6>
            <small class="text-muted">Booking selesai dikerjakan mekanik — siap ditagih</small>
        </div>
        <span class="badge" style="background:#fef9c3; color:#854d0e; border-radius:8px; padding:6px 14px; font-size:12px; font-weight:700;">
            {{ $antrian->count() }} antrian
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:#1f2937; color:white;">
                <tr>
                    <th style="padding:13px 16px;">No</th>
                    <th style="padding:13px 16px;">Customer</th>
                    <th style="padding:13px 16px;">Kendaraan</th>
                    <th style="padding:13px 16px;">Tanggal</th>
                    <th style="padding:13px 16px;">Keluhan</th>
                    <th style="padding:13px 16px;">Status</th>
                    <th style="padding:13px 16px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($antrian as $i => $b)
                <tr>
                    <td style="padding:13px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:13px 16px;">
                        <div class="fw-semibold" style="font-size:13px;">{{ $b->user?->name ?? '-' }}</div>
                        <div style="font-size:11px; color:#94a3b8;">{{ $b->user?->email ?? '' }}</div>
                    </td>
                    <td style="padding:13px 16px;">
                        <div class="fw-semibold" style="font-size:13px;">{{ $b->vehicle?->brand }} {{ $b->vehicle?->model }}</div>
                        <span style="background:#e0e7ff; color:#3730a3; border-radius:6px; padding:2px 8px; font-size:11px; font-weight:700;">{{ $b->vehicle?->license_plate ?? '-' }}</span>
                    </td>
                    <td style="padding:13px 16px;">
                        <div style="font-size:12px; font-weight:600;">{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</div>
                        <div style="font-size:11px; color:#94a3b8;">{{ $b->booking_time }}</div>
                    </td>
                    <td style="padding:13px 16px; font-size:12px; color:#64748b; max-width:150px; white-space:normal;">{{ $b->complaint ? Str::limit($b->complaint, 35) : '-' }}</td>
                    <td style="padding:13px 16px;">
                        @if($b->status=='pending')
                            <span class="badge" style="background:#fef9c3; color:#854d0e; border-radius:8px; padding:5px 10px; font-size:11px;">Pending</span>
                        @elseif($b->status=='dikerjakan')
                            <span class="badge" style="background:#dbeafe; color:#1e40af; border-radius:8px; padding:5px 10px; font-size:11px;">Dikerjakan</span>
                        @elseif($b->status=='selesai')
                            <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:5px 10px; font-size:11px;">Selesai</span>
                        @endif
                    </td>
                    <td style="padding:13px 16px; text-align:center;">
                        @if($b->status=='selesai')
                        <button class="btn btn-sm fw-bold"
                            style="background:#dcfce7; color:#166534; border-radius:8px; font-size:12px; white-space:nowrap;"
                            data-bs-toggle="modal" data-bs-target="#modalTagih{{ $b->id }}">
                            <i class="bi bi-cash-coin me-1"></i>Tagih
                        </button>
                        @else
                        <span style="font-size:11px; color:#94a3b8;">Menunggu mekanik</span>
                        @endif
                    </td>
                </tr>

                {{-- MODAL TAGIH --}}
                @if($b->status=='selesai')
                <div class="modal fade" id="modalTagih{{ $b->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered" style="max-width:580px;">
                        <div class="modal-content" style="border-radius:16px; border:none;">
                            <div class="modal-header" style="border-bottom:1px solid #f1f5f9; padding:18px 24px;">
                                <div>
                                    <h6 class="modal-title fw-bold mb-0">💰 Buat Tagihan Service</h6>
                                    <small class="text-muted">{{ $b->user?->name }} — {{ $b->vehicle?->brand }} {{ $b->vehicle?->model }}</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="/kasir/antrian/{{ $b->id }}/selesaikan" method="POST">
                                @csrf
                                <div class="modal-body p-4">
                                    {{-- Total besar --}}
                                    <div class="text-center mb-3 py-3" style="background:linear-gradient(135deg,#1f2937,#374151); border-radius:14px; color:white;">
                                        <div style="font-size:11px; opacity:0.7; letter-spacing:1px;">TOTAL TAGIHAN</div>
                                        <div id="grandDisplay{{ $b->id }}" style="font-size:32px; font-weight:900; margin-top:4px;">Rp 0</div>
                                    </div>

                                    {{-- Biaya Service --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:13px;">Biaya Service (Rp)</label>
                                        <input type="number" name="total_service" id="svc{{ $b->id }}"
                                               class="form-control" style="border-radius:10px; font-size:15px; font-weight:600;"
                                               placeholder="0" value="0" min="0"
                                               oninput="hitungTotal('{{ $b->id }}')">
                                    </div>

                                    {{-- Sparepart --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" style="font-size:13px;">Sparepart Digunakan</label>
                                        <div style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
                                            <table class="table table-sm mb-0">
                                                <thead style="background:#f8fafc;">
                                                    <tr>
                                                        <th style="padding:8px 12px; font-size:12px;">Nama</th>
                                                        <th style="padding:8px 12px; font-size:12px; text-align:center;">Qty</th>
                                                        <th style="padding:8px 12px; font-size:12px; text-align:right;">Subtotal</th>
                                                        <th style="padding:8px 12px;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="sparepartRows{{ $b->id }}">
                                                    <tr><td colspan="4" class="text-center text-muted py-3" style="font-size:12px;">Belum ada sparepart</td></tr>
                                                </tbody>
                                                <tfoot style="background:#f8fafc; border-top:1px solid #e2e8f0;">
                                                    <tr>
                                                        <td colspan="3" style="padding:8px 12px; font-size:13px; font-weight:700;">Total Sparepart</td>
                                                        <td style="padding:8px 12px; font-size:13px; font-weight:700; text-align:right;" id="sprTotal{{ $b->id }}">Rp 0</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                        <input type="hidden" name="total_sparepart" id="spr{{ $b->id }}" value="0">
                                        {{-- Tambah sparepart --}}
                                        <div class="mt-2 p-3" style="background:#f8fafc; border-radius:10px; border:1px dashed #cbd5e1;">
                                            <div class="row g-2 align-items-end">
                                                <div class="col-6">
                                                    <select id="spSelect{{ $b->id }}" class="form-select form-select-sm" style="border-radius:8px;">
                                                        <option value="">-- Pilih Sparepart --</option>
                                                        @foreach($spareparts as $sp)
                                                        <option value="{{ $sp->id }}" data-price="{{ $sp->price }}" data-name="{{ $sp->name }}" data-brand="{{ $sp->brand }}">
                                                            {{ $sp->name }} — Rp {{ number_format($sp->price,0,',','.') }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <input type="number" id="spQty{{ $b->id }}" class="form-control form-control-sm" style="border-radius:8px;" placeholder="Qty" value="1" min="1">
                                                </div>
                                                <div class="col-3">
                                                    <button type="button" class="btn btn-sm btn-dark w-100" style="border-radius:8px;" onclick="tambahSparepart('{{ $b->id }}')">
                                                        <i class="bi bi-plus"></i> Tambah
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Metode Pembayaran --}}
                                    <div class="mb-1">
                                        <label class="form-label fw-semibold" style="font-size:13px;">Metode Pembayaran</label>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <label class="payment-option w-100 text-center p-2 border rounded-3 selected" style="cursor:pointer; display:block;">
                                                    <input type="radio" name="payment_method" value="tunai" checked class="d-none payment-radio">
                                                    <i class="bi bi-cash-stack d-block mb-1" style="font-size:20px; color:#059669;"></i>
                                                    <span style="font-size:12px; font-weight:600;">Tunai</span>
                                                </label>
                                            </div>
                                            <div class="col-4">
                                                <label class="payment-option w-100 text-center p-2 border rounded-3" style="cursor:pointer; display:block;">
                                                    <input type="radio" name="payment_method" value="transfer" class="d-none payment-radio">
                                                    <i class="bi bi-bank d-block mb-1" style="font-size:20px; color:#1d4ed8;"></i>
                                                    <span style="font-size:12px; font-weight:600;">Transfer</span>
                                                </label>
                                            </div>
                                            <div class="col-4">
                                                <label class="payment-option w-100 text-center p-2 border rounded-3" style="cursor:pointer; display:block;">
                                                    <input type="radio" name="payment_method" value="midtrans" class="d-none payment-radio">
                                                    <i class="bi bi-credit-card-2-front d-block mb-1" style="font-size:20px; color:#7c3aed;"></i>
                                                    <span style="font-size:12px; font-weight:600;">Midtrans</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top:1px solid #f1f5f9; padding:14px 24px;">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
                                    <button type="submit" class="btn btn-warning fw-bold" style="border-radius:10px; color:#0f172a;">
                                        <i class="bi bi-check-circle me-1"></i>Buat Tagihan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif

                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle-fill d-block mb-2" style="font-size:40px; color:#10b981;"></i>
                        <div class="fw-semibold">Tidak ada antrian</div>
                        <small>Semua booking sudah diproses</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PENJUALAN SPAREPART LANGSUNG --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">
    <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid #f1f5f9;">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-1 text-dark"></i>Penjualan Sparepart Langsung</h6>
            <small class="text-muted">Customer beli sparepart tanpa booking service</small>
        </div>
        <button class="btn btn-sm btn-dark fw-semibold" style="border-radius:8px;"
            data-bs-toggle="modal" data-bs-target="#modalJualSparepart">
            <i class="bi bi-plus me-1"></i>Jual Sparepart
        </button>
    </div>
</div>

{{-- Modal Jual Sparepart --}}
<div class="modal fade" id="modalJualSparepart" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:540px;">
        <div class="modal-content" style="border-radius:16px; border:none;">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9; padding:18px 24px;">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-cart3 me-1"></i>Penjualan Sparepart</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/kasir/jual-sparepart" method="POST" id="formJualSparepart">
                @csrf
                <div class="modal-body p-4">
                    <div class="text-center mb-3 py-3" style="background:linear-gradient(135deg,#1f2937,#374151); border-radius:14px; color:white;">
                        <div style="font-size:11px; opacity:0.7; letter-spacing:1px;">TOTAL PEMBAYARAN</div>
                        <div id="jualGrand" style="font-size:32px; font-weight:900; margin-top:4px;">Rp 0</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Nama Pembeli <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="text" name="buyer_name" class="form-control" style="border-radius:10px;" placeholder="Umum / nama customer">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Detail Sparepart</label>
                        <div style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
                            <table class="table table-sm mb-0">
                                <thead style="background:#f8fafc;">
                                    <tr>
                                        <th style="padding:8px 12px; font-size:12px;">Sparepart</th>
                                        <th style="padding:8px 12px; font-size:12px; text-align:center;">Qty</th>
                                        <th style="padding:8px 12px; font-size:12px; text-align:right;">Subtotal</th>
                                        <th style="padding:8px 12px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="jualRows">
                                    <tr id="jualEmptyRow">
                                        <td colspan="4" class="text-center text-muted py-3" style="font-size:12px;">Belum ada sparepart dipilih</td>
                                    </tr>
                                </tbody>
                                <tfoot style="background:#f8fafc; border-top:1px solid #e2e8f0;">
                                    <tr>
                                        <td colspan="3" style="padding:8px 12px; font-size:13px; font-weight:700;">Total</td>
                                        <td style="padding:8px 12px; font-size:13px; font-weight:700; text-align:right;" id="jualTotalDisplay">Rp 0</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <input type="hidden" name="total_sparepart" id="jualTotal" value="0">
                        <input type="hidden" name="sparepart_data" id="jualSparepartData" value="[]">

                        {{-- Tambah sparepart --}}
                        <div class="mt-2 p-3" style="background:#f8fafc; border-radius:10px; border:1px dashed #cbd5e1;">
                            <div class="row g-2 align-items-end">
                                <div class="col-6">
                                    <select id="jualSelect" class="form-select form-select-sm" style="border-radius:8px;">
                                        <option value="">-- Pilih Sparepart --</option>
                                        @foreach($spareparts as $sp)
                                        <option value="{{ $sp->id }}" data-price="{{ $sp->price }}" data-name="{{ $sp->name }}" data-brand="{{ $sp->brand }}" data-stock="{{ $sp->stock }}">
                                            {{ $sp->name }} — Rp {{ number_format($sp->price,0,',','.') }} (stok: {{ $sp->stock }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3">
                                    <input type="number" id="jualQty" class="form-control form-control-sm" style="border-radius:8px;" placeholder="Qty" value="1" min="1">
                                </div>
                                <div class="col-3">
                                    <button type="button" class="btn btn-sm btn-dark w-100" style="border-radius:8px;" onclick="tambahJual()">
                                        <i class="bi bi-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold" style="font-size:13px;">Metode Pembayaran</label>
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="payment-option w-100 text-center p-2 border rounded-3 selected" style="cursor:pointer; display:block;">
                                    <input type="radio" name="payment_method" value="tunai" checked class="d-none payment-radio">
                                    <i class="bi bi-cash-stack d-block mb-1" style="font-size:20px; color:#059669;"></i>
                                    <span style="font-size:12px; font-weight:600;">Tunai</span>
                                </label>
                            </div>
                            <div class="col-4">
                                <label class="payment-option w-100 text-center p-2 border rounded-3" style="cursor:pointer; display:block;">
                                    <input type="radio" name="payment_method" value="transfer" class="d-none payment-radio">
                                    <i class="bi bi-bank d-block mb-1" style="font-size:20px; color:#1d4ed8;"></i>
                                    <span style="font-size:12px; font-weight:600;">Transfer</span>
                                </label>
                            </div>
                            <div class="col-4">
                                <label class="payment-option w-100 text-center p-2 border rounded-3" style="cursor:pointer; display:block;">
                                    <input type="radio" name="payment_method" value="midtrans" class="d-none payment-radio">
                                    <i class="bi bi-credit-card-2-front d-block mb-1" style="font-size:20px; color:#7c3aed;"></i>
                                    <span style="font-size:12px; font-weight:600;">Midtrans</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9; padding:14px 24px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius:10px;">Batal</button>
                    <button type="button" class="btn btn-warning fw-bold" style="border-radius:10px; color:#0f172a;" onclick="submitJual()">
                        <i class="bi bi-bag-check me-1"></i>Proses Penjualan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- STOK SPAREPART --}}
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid #f1f5f9;">
        <div>
            <h6 class="fw-bold mb-0"><i class="bi bi-box-seam me-1"></i>Stok Sparepart</h6>
            <small class="text-muted">Kondisi stok saat ini</small>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;">
                <tr>
                    <th style="padding:12px 16px; font-size:12px;">No</th>
                    <th style="padding:12px 16px; font-size:12px;">Nama Sparepart</th>
                    <th style="padding:12px 16px; font-size:12px;">Brand</th>
                    <th style="padding:12px 16px; font-size:12px;">Harga</th>
                    <th style="padding:12px 16px; font-size:12px;">Stok</th>
                    <th style="padding:12px 16px; font-size:12px;">Kondisi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($spareparts as $i => $sp)
                <tr>
                    <td style="padding:12px 16px; font-size:13px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:12px 16px; font-size:13px; font-weight:600;">{{ $sp->name }}</td>
                    <td style="padding:12px 16px; font-size:13px; color:#64748b;">{{ $sp->brand ?? '-' }}</td>
                    <td style="padding:12px 16px; font-size:13px; font-weight:700;">Rp {{ number_format($sp->price,0,',','.') }}</td>
                    <td style="padding:12px 16px; font-size:13px; font-weight:700;">{{ $sp->stock }}</td>
                    <td style="padding:12px 16px;">
                        @if($sp->stock <= 0)
                            <span class="badge" style="background:#fee2e2; color:#dc2626; border-radius:8px; padding:4px 10px; font-size:11px;"><i class="bi bi-x-circle me-1"></i>Habis</span>
                        @elseif($sp->stock <= 5)
                            <span class="badge" style="background:#fef9c3; color:#854d0e; border-radius:8px; padding:4px 10px; font-size:11px;"><i class="bi bi-exclamation-triangle me-1"></i>Menipis</span>
                        @else
                            <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:4px 10px; font-size:11px;"><i class="bi bi-check-circle me-1"></i>Aman</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data sparepart</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
// ===== PAYMENT OPTION HIGHLIGHT =====
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('payment-radio')) {
        var container = e.target.closest('.modal-body') || e.target.closest('.modal-content');
        if (container) {
            container.querySelectorAll('.payment-option').forEach(function(el) { el.classList.remove('selected'); });
            e.target.closest('.payment-option').classList.add('selected');
        }
    }
});

// ===== TAGIH SERVICE =====
var sparepartItems = {};

function tambahSparepart(bookingId) {
    var sel = document.getElementById('spSelect' + bookingId);
    var qty = parseInt(document.getElementById('spQty' + bookingId).value) || 1;
    var opt = sel.options[sel.selectedIndex];
    if (!opt.value) { alert('Pilih sparepart dulu!'); return; }

    var id = opt.value, name = opt.dataset.name + ' (' + opt.dataset.brand + ')',
        price = parseFloat(opt.dataset.price), sub = price * qty;

    if (!sparepartItems[bookingId]) sparepartItems[bookingId] = {};
    if (sparepartItems[bookingId][id]) {
        sparepartItems[bookingId][id].qty += qty;
        sparepartItems[bookingId][id].sub += sub;
    } else {
        sparepartItems[bookingId][id] = { name, price, qty, sub, id };
    }
    renderSparepartRows(bookingId);
}

function hapusSp(bookingId, id) {
    delete sparepartItems[bookingId][id];
    renderSparepartRows(bookingId);
}

function renderSparepartRows(bookingId) {
    var tbody = document.getElementById('sparepartRows' + bookingId);
    var items = sparepartItems[bookingId] || {};
    var total = 0, rows = '';
    Object.values(items).forEach(function(sp) {
        total += sp.sub;
        rows += '<tr><td style="padding:8px 12px; font-size:13px;">' + sp.name + '</td>' +
            '<td style="padding:8px 12px; font-size:13px; text-align:center;">' + sp.qty + '</td>' +
            '<td style="padding:8px 12px; font-size:13px; text-align:right;">Rp ' + sp.sub.toLocaleString('id-ID') + '</td>' +
            '<td style="padding:8px 12px; text-align:center;"><button type="button" onclick="hapusSp(\'' + bookingId + '\',\'' + sp.id + '\')" style="background:#fee2e2;color:#dc2626;border:none;border-radius:6px;padding:2px 7px;font-size:11px;">✕</button></td></tr>';
    });
    tbody.innerHTML = rows || '<tr><td colspan="4" class="text-center text-muted py-3" style="font-size:12px;">Belum ada sparepart</td></tr>';
    document.getElementById('spr' + bookingId).value = total;
    document.getElementById('sprTotal' + bookingId).textContent = 'Rp ' + total.toLocaleString('id-ID');
    hitungTotal(bookingId);
}

function hitungTotal(bookingId) {
    var svc = parseFloat(document.getElementById('svc' + bookingId).value) || 0;
    var spr = parseFloat(document.getElementById('spr' + bookingId).value) || 0;
    document.getElementById('grandDisplay' + bookingId).textContent = 'Rp ' + (svc + spr).toLocaleString('id-ID');
}

// ===== JUAL SPAREPART LANGSUNG =====
var jualItems = {};

function tambahJual() {
    var sel = document.getElementById('jualSelect');
    var qty = parseInt(document.getElementById('jualQty').value) || 1;
    var opt = sel.options[sel.selectedIndex];
    if (!opt.value) { alert('Pilih sparepart dulu!'); return; }

    var id = opt.value, name = opt.dataset.name, brand = opt.dataset.brand,
        price = parseFloat(opt.dataset.price), stock = parseInt(opt.dataset.stock);

    if (qty > stock) { alert('Stok tidak cukup! Stok tersedia: ' + stock); return; }

    if (jualItems[id]) {
        if (jualItems[id].qty + qty > stock) { alert('Stok tidak cukup!'); return; }
        jualItems[id].qty += qty;
        jualItems[id].sub += price * qty;
    } else {
        jualItems[id] = { id, name, brand, price, qty, sub: price * qty };
    }
    renderJualRows();
}

function hapusJual(id) {
    delete jualItems[id];
    renderJualRows();
}

function renderJualRows() {
    var tbody = document.getElementById('jualRows');
    var total = 0, rows = '', dataArr = [];
    Object.values(jualItems).forEach(function(sp) {
        total += sp.sub;
        dataArr.push({ id: sp.id, qty: sp.qty, price: sp.price });
        rows += '<tr><td style="padding:8px 12px; font-size:13px;">' + sp.name + ' <small class="text-muted">(' + sp.brand + ')</small></td>' +
            '<td style="padding:8px 12px; font-size:13px; text-align:center;">' + sp.qty + '</td>' +
            '<td style="padding:8px 12px; font-size:13px; text-align:right;">Rp ' + sp.sub.toLocaleString('id-ID') + '</td>' +
            '<td style="padding:8px 12px; text-align:center;"><button type="button" onclick="hapusJual(\'' + sp.id + '\')" style="background:#fee2e2;color:#dc2626;border:none;border-radius:6px;padding:2px 7px;font-size:11px;">✕</button></td></tr>';
    });
    tbody.innerHTML = rows || '<tr id="jualEmptyRow"><td colspan="4" class="text-center text-muted py-3" style="font-size:12px;">Belum ada sparepart dipilih</td></tr>';
    document.getElementById('jualTotal').value = total;
    document.getElementById('jualTotalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('jualGrand').textContent = 'Rp ' + total.toLocaleString('id-ID');
    // Update hidden field langsung setiap kali render
    document.getElementById('jualSparepartData').value = JSON.stringify(dataArr);
}

function submitJual() {
    // Validasi ada sparepart
    if (Object.keys(jualItems).length === 0) {
        alert('Tambahkan sparepart dulu sebelum proses penjualan!');
        return;
    }
    // Validasi total > 0
    var total = parseFloat(document.getElementById('jualTotal').value) || 0;
    if (total <= 0) {
        alert('Total pembayaran harus lebih dari 0!');
        return;
    }
    // Pastikan data sudah ter-update lalu submit
    var dataArr = [];
    Object.values(jualItems).forEach(function(sp) {
        dataArr.push({ id: sp.id, qty: sp.qty, price: sp.price });
    });
    document.getElementById('jualSparepartData').value = JSON.stringify(dataArr);
    document.getElementById('formJualSparepart').submit();
}
</script>
@endpush

@endsection