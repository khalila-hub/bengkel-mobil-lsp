@extends('layouts.customer')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 class="fw-bold mb-0">Kendaraan Saya</h4><small class="text-muted">Daftar kendaraan terdaftar</small></div>
    <a href="/customer/vehicle/create" class="btn btn-primary" style="border-radius:10px;"><i class="bi bi-plus-lg me-1"></i>Tambah Kendaraan</a>
</div>

<div class="row g-3">
    @forelse($data as $v)
    @php
        $brand = strtolower($v->brand);
        $carImage = match(true) {
            str_contains($brand, 'toyota')   => asset('images/toyota.jpg'),
            str_contains($brand, 'honda')    => asset('images/honda.jpg'),
            str_contains($brand, 'suzuki')   => asset('images/suzuki.jpg'),
            str_contains($brand, 'daihatsu') => asset('images/daihatsu.jpg'),
            str_contains($brand, 'mitsubishi') => asset('images/mitsubishi.jpg'),
            str_contains($brand, 'nissan')   => asset('images/nissan.jpg'),
            str_contains($brand, 'mazda')    => asset('images/mazda.jpg'),
            str_contains($brand, 'bmw')      => asset('images/bmw.jpg'),
            str_contains($brand, 'mercedes') => asset('images/mercedes.jpg'),
            default                          => asset('images/car-default.jpg'),
        };
    @endphp
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
            <div style="height:160px; overflow:hidden;">
                <img src="{{ $carImage }}"
                     alt="{{ $v->brand }}"
                     style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div class="p-4">
                <h6 class="fw-bold mb-2">{{ $v->brand }} {{ $v->model }}</h6>
                <div style="font-size:13px; color:#64748b;">
                    <div><i class="bi bi-calendar me-1"></i>Tahun: {{ $v->year }}</div>
                    <div><i class="bi bi-card-text me-1"></i>Plat: <strong>{{ $v->license_plate }}</strong></div>
                    <div><i class="bi bi-palette me-1"></i>Warna: {{ $v->color }}</div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <img src="{{ asset('images/car-default.jpg') }}" style="width:120px; opacity:0.4; margin-bottom:16px; border-radius:12px;">
        <h6>Belum ada kendaraan</h6>
        <p class="text-muted">Tambahkan kendaraan Anda untuk mulai booking</p>
        <a href="/customer/vehicle/create" class="btn btn-primary" style="border-radius:10px;">+ Tambah Kendaraan</a>
    </div>
    @endforelse
</div>
@endsection