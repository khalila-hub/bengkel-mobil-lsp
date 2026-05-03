@extends('layouts.admin')
@section('page-title', 'Data Sparepart')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">⚙️ Data Sparepart</h5>
        <small class="text-muted">Kelola inventori sparepart bengkel</small>
    </div>
    <a href="/admin/sparepart/create" class="btn btn-dark" style="border-radius:10px; padding:8px 18px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Sparepart
    </a>
</div>

{{-- SEARCH + FILTER --}}
<div class="card border-0 shadow-sm mb-3" style="border-radius:14px;">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group" style="border-radius:10px; overflow:hidden;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari nama atau brand..." style="box-shadow:none;">
                </div>
            </div>
            <div class="col-md-3">
                <select id="stockFilter" class="form-select" style="border-radius:10px;">
                    <option value="">Semua Stok</option>
                    <option value="high">Stok Tinggi (>20)</option>
                    <option value="medium">Stok Sedang (6-20)</option>
                    <option value="low">Stok Rendah (≤5)</option>
                </select>
            </div>
            <div class="col-md-2">
                <select id="sortBy" class="form-select" style="border-radius:10px;">
                    <option value="">Urut: Default</option>
                    <option value="name">Nama A-Z</option>
                    <option value="price-asc">Harga ↑</option>
                    <option value="price-desc">Harga ↓</option>
                    <option value="stock-asc">Stok ↑</option>
                </select>
            </div>
            <div class="col-md-2">
                <span id="countBadge" class="badge bg-secondary" style="font-size:12px; padding:8px 12px; border-radius:8px;">
                    {{ count($data) }} item
                </span>
            </div>
        </div>
    </div>
</div>

{{-- SUMMARY CARDS --}}
<div class="row g-2 mb-3">
    <div class="col-md-3">
        <div class="card border-0 p-3" style="border-radius:12px; background:#eff6ff;">
            <div style="font-size:11px; color:#3b82f6;">Total Sparepart</div>
            <div style="font-size:22px; font-weight:800; color:#1d4ed8;">{{ count($data) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 p-3" style="border-radius:12px; background:#f0fdf4;">
            <div style="font-size:11px; color:#10b981;">Stok Tinggi</div>
            <div style="font-size:22px; font-weight:800; color:#059669;">{{ $data->where('stock', '>', 20)->count() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 p-3" style="border-radius:12px; background:#fffbeb;">
            <div style="font-size:11px; color:#f59e0b;">Stok Sedang</div>
            <div style="font-size:22px; font-weight:800; color:#d97706;">{{ $data->whereBetween('stock', [6, 20])->count() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 p-3" style="border-radius:12px; background:#fef2f2;">
            <div style="font-size:11px; color:#ef4444;">Stok Rendah</div>
            <div style="font-size:22px; font-weight:800; color:#dc2626;">{{ $data->where('stock', '<=', 5)->count() }}</div>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="sparepartTable">
            <thead style="background:#1f2937; color:white;">
                <tr>
                    <th style="width:50px; padding:14px 16px;">No</th>
                    <th style="padding:14px 16px;">Nama Sparepart</th>
                    <th style="padding:14px 16px;">Brand</th>
                    <th style="padding:14px 16px;">Harga</th>
                    <th style="padding:14px 16px;">Stok</th>
                    <th style="padding:14px 16px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="sparepartBody">
                @forelse($data as $index => $s)
                <tr class="sparepart-row"
                    data-name="{{ strtolower($s->name) }}"
                    data-brand="{{ strtolower($s->brand) }}"
                    data-stock="{{ $s->stock }}"
                    data-price="{{ $s->price }}">
                    <td style="padding:14px 16px; color:#64748b;">{{ $index + 1 }}</td>
                    <td style="padding:14px 16px;">
                        <div class="fw-semibold">{{ $s->name }}</div>
                    </td>
                    <td style="padding:14px 16px;">
                        <span class="badge" style="background:#e0e7ff; color:#4338ca; border-radius:8px; padding:5px 10px; font-size:12px;">{{ $s->brand }}</span>
                    </td>
                    <td style="padding:14px 16px;">
                        <span class="fw-semibold">Rp {{ number_format($s->price, 0, ',', '.') }}</span>
                    </td>
                    <td style="padding:14px 16px;">
                        @if($s->stock > 20)
                            <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:6px 12px; font-size:12px;">
                                <i class="bi bi-circle-fill me-1" style="font-size:7px;"></i>Tinggi ({{ $s->stock }})
                            </span>
                        @elseif($s->stock > 5)
                            <span class="badge" style="background:#fef9c3; color:#854d0e; border-radius:8px; padding:6px 12px; font-size:12px;">
                                <i class="bi bi-circle-fill me-1" style="font-size:7px;"></i>Sedang ({{ $s->stock }})
                            </span>
                        @else
                            <span class="badge" style="background:#fee2e2; color:#991b1b; border-radius:8px; padding:6px 12px; font-size:12px;">
                                <i class="bi bi-circle-fill me-1" style="font-size:7px;"></i>Rendah ({{ $s->stock }})
                            </span>
                        @endif
                    </td>
                    <td style="padding:14px 16px; text-align:center;">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="/admin/sparepart/{{ $s->id }}/edit"
                               class="btn btn-sm" style="background:#eff6ff; color:#2563eb; border-radius:8px; padding:6px 12px;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="/admin/sparepart/{{ $s->id }}" method="POST"
                                  onsubmit="return confirm('Hapus sparepart ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                        style="background:#fef2f2; color:#dc2626; border-radius:8px; padding:6px 12px;">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <div style="font-size:48px; margin-bottom:10px;">⚙️</div>
                        <div>Belum ada data sparepart.</div>
                        <a href="/admin/sparepart/create" class="btn btn-sm btn-primary mt-2" style="border-radius:8px;">Tambah Sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div id="noResult" class="text-center py-5 text-muted d-none">
            <div style="font-size:40px; margin-bottom:10px;">🔍</div>
            <div>Tidak ada data yang cocok</div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const rows = document.querySelectorAll('.sparepart-row');
const searchInput = document.getElementById('searchInput');
const stockFilter = document.getElementById('stockFilter');
const sortBy = document.getElementById('sortBy');
const countBadge = document.getElementById('countBadge');
const noResult = document.getElementById('noResult');
const tbody = document.getElementById('sparepartBody');

function filterAndSort() {
    const q = searchInput.value.toLowerCase();
    const stock = stockFilter.value;
    let visible = [];

    rows.forEach(r => {
        const name = r.dataset.name;
        const brand = r.dataset.brand;
        const s = parseInt(r.dataset.stock);
        let show = true;

        if (q && !name.includes(q) && !brand.includes(q)) show = false;
        if (stock === 'high' && s <= 20) show = false;
        if (stock === 'medium' && (s <= 5 || s > 20)) show = false;
        if (stock === 'low' && s > 5) show = false;

        if (show) visible.push(r);
        r.style.display = show ? '' : 'none';
    });

    // Sort
    const sort = sortBy.value;
    if (sort && visible.length > 1) {
        visible.sort((a, b) => {
            if (sort === 'name') return a.dataset.name.localeCompare(b.dataset.name);
            if (sort === 'price-asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if (sort === 'price-desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            if (sort === 'stock-asc') return parseInt(a.dataset.stock) - parseInt(b.dataset.stock);
        });
        visible.forEach(r => tbody.appendChild(r));
    }

    // Update no. urut
    let no = 1;
    rows.forEach(r => {
        if (r.style.display !== 'none') {
            r.querySelector('td:first-child').textContent = no++;
        }
    });

    countBadge.textContent = visible.length + ' item';
    noResult.classList.toggle('d-none', visible.length > 0);
}

searchInput.addEventListener('input', filterAndSort);
stockFilter.addEventListener('change', filterAndSort);
sortBy.addEventListener('change', filterAndSort);
</script>
@endpush
