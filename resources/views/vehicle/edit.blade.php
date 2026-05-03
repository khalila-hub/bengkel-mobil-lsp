@extends('layouts.admin')
@section('page-title', 'Edit Kendaraan')
@section('content')
<div class="mb-3"><a href="/admin/vehicle" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:600px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Edit Kendaraan</h5>
        <form action="/admin/vehicle/{{ $data->id }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pemilik</label>
                    <select name="user_id" class="form-select" style="border-radius:10px;" required>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ $data->user_id==$u->id?'selected':'' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Brand</label><input type="text" name="brand" class="form-control" style="border-radius:10px;" value="{{ $data->brand }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Model</label><input type="text" name="model" class="form-control" style="border-radius:10px;" value="{{ $data->model }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tahun</label><input type="number" name="year" class="form-control" style="border-radius:10px;" value="{{ $data->year }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">No. Plat</label><input type="text" name="license_plate" class="form-control" style="border-radius:10px;" value="{{ $data->license_plate }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Warna</label><input type="text" name="color" class="form-control" style="border-radius:10px;" value="{{ $data->color }}" required></div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <a href="/admin/vehicle" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-primary" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
