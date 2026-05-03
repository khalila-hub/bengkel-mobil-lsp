@extends('layouts.admin')
@section('page-title', 'Edit Sparepart')
@section('content')
<div class="mb-3"><a href="/admin/sparepart" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:600px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Edit Sparepart</h5>
        <form action="/admin/sparepart/{{ $data->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Nama Sparepart</label><input type="text" name="name" class="form-control" style="border-radius:10px;" value="{{ $data->name }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Brand</label><input type="text" name="brand" class="form-control" style="border-radius:10px;" value="{{ $data->brand }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Harga (Rp)</label><input type="number" name="price" class="form-control" style="border-radius:10px;" value="{{ $data->price }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Stok</label><input type="number" name="stock" class="form-control" style="border-radius:10px;" value="{{ $data->stock }}" required></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/admin/sparepart" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-primary" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
