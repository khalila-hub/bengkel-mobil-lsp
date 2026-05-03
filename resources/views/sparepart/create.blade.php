@extends('layouts.admin')
@section('page-title', 'Tambah Sparepart')
@section('content')
<div class="mb-3"><a href="/admin/sparepart" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:600px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Tambah Sparepart Baru</h5>
        <form action="/admin/sparepart" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Nama Sparepart</label><input type="text" name="name" class="form-control" style="border-radius:10px;" placeholder="Oli Mesin, Filter..." required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Brand</label><input type="text" name="brand" class="form-control" style="border-radius:10px;" placeholder="Shell, NGK..." required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Harga (Rp)</label><input type="number" name="price" class="form-control" style="border-radius:10px;" placeholder="150000" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Stok</label><input type="number" name="stock" class="form-control" style="border-radius:10px;" placeholder="10" required></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/admin/sparepart" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-dark" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
