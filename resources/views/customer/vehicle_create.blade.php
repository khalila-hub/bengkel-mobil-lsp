@extends('layouts.customer')
@section('content')
<div class="mb-4"><a href="/customer/vehicle" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Tambah Kendaraan Baru</h5>
        @if($errors->any())<div class="alert alert-danger" style="border-radius:10px;"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <form action="/customer/vehicle" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Brand / Merek</label><input type="text" name="brand" class="form-control" style="border-radius:10px;" placeholder="Toyota, Honda..." value="{{ old('brand') }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Model</label><input type="text" name="model" class="form-control" style="border-radius:10px;" placeholder="Avanza, Jazz..." value="{{ old('model') }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Tahun</label><input type="number" name="year" class="form-control" style="border-radius:10px;" placeholder="2020" value="{{ old('year') }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">No. Plat</label><input type="text" name="license_plate" class="form-control" style="border-radius:10px;" placeholder="B 1234 ABC" value="{{ old('license_plate') }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Warna</label><input type="text" name="color" class="form-control" style="border-radius:10px;" placeholder="Putih, Hitam..." value="{{ old('color') }}" required></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/customer/vehicle" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-primary" style="border-radius:10px;">Simpan Kendaraan</button>
            </div>
        </form>
    </div>
</div>
@endsection
