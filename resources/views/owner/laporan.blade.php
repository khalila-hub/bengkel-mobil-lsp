@extends('layouts.owner')
@section('page-title', 'Laporan Keuangan')
@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">📊 Laporan Keuangan & Analisa</h5>
        <small class="text-muted">Data hanya dapat diakses oleh Owner</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('owner.laporan', array_merge(request()->all(), ['export'=>'pdf'])) }}"
           class="btn btn-sm btn-danger fw-semibold" style="border-radius:8px;">
            <i class="bi bi-file-pdf me-1"></i>Export PDF
        </a>
        <a href="{{ route('owner.laporan', array_merge(request()->all(), ['export'=>'excel'])) }}"
           class="btn btn-sm btn-success fw-semibold" style="border-radius:8px;">
            <i class="bi bi-file-excel me-1"></i>Export Excel
        </a>
    </div>
</div>

{{-- FILTER --}}
<div class="card border-0 shadow-sm mb-4 p-4" style="border-radius:16px;">
    <form method="GET" action="{{ route('owner.laporan') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label fw-semibold" style="font-size:12px; letter-spacing:1px; color:#64748b;">MULAI TANGGAL</label>
                <input type="date" name="date_from" class="form-control" style="border-radius:10px; font-weight:600;"
                       value="{{ $dateFrom }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" style="font-size:12px; letter-spacing:1px; color:#64748b;">SAMPAI TANGGAL</label>
                <input type="date" name="date_to" class="form-control" style="border-radius:10px; font-weight:600;"
                       value="{{ $dateTo }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" style="font-size:12px; letter-spacing:1px; color:#64748b;">JENIS KENDARAAN</label>
                <select name="vehicle_brand" class="form-select" style="border-radius:10px;">
                    <option value="">Semua Kendaraan</option>
                    @foreach($vehicleBrands as $brand)
                    <option value="{{ $brand }}" {{ $vehicleBrand==$brand?'selected':'' }}>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" style="font-size:12px; letter-spacing:1px; color:#64748b;">LAYANAN SERVICE</label>
                <select name="service_filter" class="form-select" style="border-radius:10px;">
                    <option value="">Semua Layanan</option>
                    @foreach($serviceList as $s)
                    <option value="{{ $s->id }}" {{ $serviceFilter==$s->id?'selected':'' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" style="font-size:12px; letter-spacing:1px; color:#64748b;">SPAREPART</label>
                <select name="sparepart_filter" class="form-select" style="border-radius:10px;">
                    <option value="">Semua Sparepart</option>
                    @foreach($sparepartList as $sp)
                    <option value="{{ $sp->id }}" {{ $sparepartFilter==$sp->id?'selected':'' }}>{{ $sp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100 fw-semibold" style="border-radius:10px;">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </div>
    </form>
</div>

{{-- SUMMARY CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 p-4" style="border-radius:14px; background:linear-gradient(135deg,#059669,#10b981); color:white;">
            <div style="font-size:11px; opacity:0.85;">TOTAL PEMASUKAN</div>
            <div style="font-size:22px; font-weight:800; margin-top:4px;">Rp {{ number_format($totalPemasukan,0,',','.') }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">{{ $periodLabel }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 p-4" style="border-radius:14px; background:linear-gradient(135deg,#1d4ed8,#3b82f6); color:white;">
            <div style="font-size:11px; opacity:0.85;">PENDAPATAN SERVICE</div>
            <div style="font-size:22px; font-weight:800; margin-top:4px;">Rp {{ number_format($totalService,0,',','.') }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">Jasa servis kendaraan</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 p-4" style="border-radius:14px; background:linear-gradient(135deg,#d97706,#f59e0b); color:white;">
            <div style="font-size:11px; opacity:0.85;">PENJUALAN SPAREPART</div>
            <div style="font-size:22px; font-weight:800; margin-top:4px;">Rp {{ number_format($totalSparepart,0,',','.') }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">Penjualan part</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 p-4" style="border-radius:14px; background:linear-gradient(135deg,#7c3aed,#8b5cf6); color:white;">
            <div style="font-size:11px; opacity:0.85;">MOBIL DILAYANI</div>
            <div style="font-size:22px; font-weight:800; margin-top:4px;">{{ $totalMobil }}</div>
            <div style="font-size:11px; opacity:0.7; margin-top:2px;">Kendaraan dalam periode</div>
        </div>
    </div>
</div>

{{-- GRAFIK --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-3">Grafik Pemasukan</h6>
        <canvas id="chartLaporan" height="90"></canvas>
    </div>
</div>

{{-- TABEL DETAIL TRANSAKSI --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">
    <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid #f1f5f9;">
        <h6 class="fw-bold mb-0">Detail Transaksi</h6>
        <span class="badge" style="background:#e0e7ff; color:#3730a3; border-radius:8px; padding:5px 14px; font-size:12px;">
            {{ $transaksiDetail->count() }} transaksi
        </span>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;">
                <tr>
                    <th style="padding:12px 16px;">No</th>
                    <th style="padding:12px 16px;">Customer</th>
                    <th style="padding:12px 16px;">Kendaraan</th>
                    <th style="padding:12px 16px;">Jasa Service</th>
                    <th style="padding:12px 16px;">Sparepart</th>
                    <th style="padding:12px 16px;">Grand Total</th>
                    <th style="padding:12px 16px;">Metode</th>
                    <th style="padding:12px 16px;">Status</th>
                    <th style="padding:12px 16px;">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiDetail as $i => $t)
                <tr>
                    <td style="padding:12px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:12px 16px;">{{ $t->booking?->user?->name ?? 'Umum' }}</td>
                    <td style="padding:12px 16px;">
                        @if($t->booking?->vehicle)
                            <div style="font-size:13px; font-weight:600;">{{ $t->booking->vehicle->brand }} {{ $t->booking->vehicle->model }}</div>
                            <span style="background:#e0e7ff; color:#3730a3; border-radius:5px; padding:1px 7px; font-size:11px;">{{ $t->booking->vehicle->license_plate }}</span>
                        @else
                            <span class="text-muted" style="font-size:12px;">— penjualan langsung —</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;">Rp {{ number_format($t->total_service,0,',','.') }}</td>
                    <td style="padding:12px 16px;">Rp {{ number_format($t->total_sparepart,0,',','.') }}</td>
                    <td style="padding:12px 16px; font-weight:700;">Rp {{ number_format($t->grand_total,0,',','.') }}</td>
                    <td style="padding:12px 16px; font-size:13px;">{{ ucfirst($t->payment?->payment_method ?? '-') }}</td>
                    <td style="padding:12px 16px;">
                        @if($t->payment?->payment_status === 'lunas')
                            <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:4px 10px;">✅ Lunas</span>
                        @else
                            <span class="badge" style="background:#fee2e2; color:#991b1b; border-radius:8px; padding:4px 10px;">⏳ Belum</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px; font-size:13px; color:#64748b;">{{ $t->created_at?->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada transaksi dalam periode ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- TOP 5 SPAREPART --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
            <div class="p-4" style="border-bottom:1px solid #f1f5f9;">
                <h6 class="fw-bold mb-0">🏆 Top 5 Sparepart Terlaris</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8fafc;"><tr><th style="padding:10px 16px;">#</th><th style="padding:10px 16px;">Sparepart</th><th style="padding:10px 16px; text-align:right;">Terjual</th></tr></thead>
                    <tbody>
                        @forelse($topSpareparts as $i => $sp)
                        <tr>
                            <td style="padding:10px 16px; color:#64748b;">{{ $i+1 }}</td>
                            <td style="padding:10px 16px;">
                                <div class="fw-semibold" style="font-size:13px;">{{ $sp->name }}</div>
                                <div style="font-size:11px; color:#94a3b8;">{{ $sp->brand }}</div>
                            </td>
                            <td style="padding:10px 16px; text-align:right; font-weight:700; color:#059669;">{{ $sp->total_terjual }} pcs</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
            <div class="p-4" style="border-bottom:1px solid #f1f5f9;">
                <h6 class="fw-bold mb-0">⚙️ Top 5 Layanan Terlaris</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8fafc;"><tr><th style="padding:10px 16px;">#</th><th style="padding:10px 16px;">Layanan</th><th style="padding:10px 16px; text-align:right;">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse($topServices as $i => $sv)
                        <tr>
                            <td style="padding:10px 16px; color:#64748b;">{{ $i+1 }}</td>
                            <td style="padding:10px 16px; font-weight:600; font-size:13px;">{{ $sv->name }}</td>
                            <td style="padding:10px 16px; text-align:right; font-weight:700; color:#1d4ed8;">Rp {{ number_format($sv->price,0,',','.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- STOK SPAREPART --}}
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="p-4" style="border-bottom:1px solid #f1f5f9;">
        <h6 class="fw-bold mb-0">📦 Kondisi Stok Sparepart</h6>
        <small class="text-muted">Diurutkan dari stok paling sedikit</small>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;">
                <tr><th style="padding:12px 16px;">No</th><th style="padding:12px 16px;">Nama</th><th style="padding:12px 16px;">Brand</th><th style="padding:12px 16px;">Harga</th><th style="padding:12px 16px;">Stok</th><th style="padding:12px 16px;">Kondisi</th></tr>
            </thead>
            <tbody>
                @forelse($sparepartStok as $i => $s)
                <tr>
                    <td style="padding:12px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:12px 16px; font-weight:600;">{{ $s->name }}</td>
                    <td style="padding:12px 16px; color:#64748b;">{{ $s->brand ?? '-' }}</td>
                    <td style="padding:12px 16px;">Rp {{ number_format($s->price,0,',','.') }}</td>
                    <td style="padding:12px 16px; font-weight:700;">{{ $s->stock }}</td>
                    <td style="padding:12px 16px;">
                        @if($s->stock<=0) <span class="badge" style="background:#fee2e2; color:#dc2626; border-radius:8px; padding:4px 10px;"><i class="bi bi-x-circle me-1"></i>Habis</span>
                        @elseif($s->stock<=5) <span class="badge" style="background:#fef9c3; color:#854d0e; border-radius:8px; padding:4px 10px;"><i class="bi bi-exclamation-triangle me-1"></i>Menipis</span>
                        @else <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:4px 10px;"><i class="bi bi-check-circle me-1"></i>Aman</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data sparepart</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartLaporan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [
            { label: 'Total Pemasukan', data: @json($income), backgroundColor: 'rgba(16,185,129,0.7)', borderRadius: 6 },
            { label: 'Jasa Service',    data: @json($serviceChart), backgroundColor: 'rgba(59,130,246,0.7)', borderRadius: 6 },
            { label: 'Sparepart',       data: @json($sparepartChart), backgroundColor: 'rgba(245,158,11,0.7)', borderRadius: 6 }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: { callbacks: { label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') } }
        },
        scales: { y: { ticks: { callback: val => 'Rp ' + val.toLocaleString('id-ID') } } }
    }
});
</script>
@endsection
