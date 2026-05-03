@extends('layouts.admin')
@section('page-title', 'Tambah Kendaraan')
@section('content')
<div class="mb-3"><a href="/admin/vehicle" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:600px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Tambah Kendaraan Baru</h5>
        <form action="/admin/vehicle" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pemilik (User)</label>
                    <select name="user_id" class="form-select" style="border-radius:10px;" required>
                        <option value="">-- Pilih User --</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Brand</label><input type="text" name="brand" class="form-control" style="border-radius:10px;" placeholder="Toyota, Honda..." required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Model</label><input type="text" name="model" class="form-control" style="border-radius:10px;" placeholder="Avanza, Jazz..." required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tahun</label><input type="number" name="year" class="form-control" style="border-radius:10px;" placeholder="2020" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">No. Plat</label><input type="text" name="license_plate" class="form-control" style="border-radius:10px;" placeholder="B 1234 ABC" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Warna</label><input type="text" name="color" class="form-control" style="border-radius:10px;" placeholder="Putih, Hitam..." required></div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <a href="/admin/vehicle" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-dark" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
