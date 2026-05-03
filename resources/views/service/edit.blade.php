@extends('layouts.admin')
@section('page-title', 'Edit Layanan')
@section('content')
<div class="mb-3"><a href="/admin/service" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:550px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Edit Layanan</h5>
        <form action="/admin/service/{{ $data->id }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-semibold">Nama Layanan</label><input type="text" name="name" class="form-control" style="border-radius:10px;" value="{{ $data->name }}" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Deskripsi</label><textarea name="description" class="form-control" style="border-radius:10px;" rows="3">{{ $data->description }}</textarea></div>
            <div class="mb-3"><label class="form-label fw-semibold">Harga (Rp)</label><input type="number" name="price" class="form-control" style="border-radius:10px;" value="{{ $data->price }}" required></div>
            <div class="d-flex gap-2 mt-4">
                <a href="/admin/service" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-primary" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
