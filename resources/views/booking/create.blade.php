@extends('layouts.admin')
@section('page-title', 'Tambah Booking')

@section('content')
<div class="mb-3"><a href="/admin/booking" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:650px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Tambah Booking Baru</h5>
        @if($errors->any())
        <div class="alert alert-danger" style="border-radius:10px;">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif
        <form action="/admin/booking" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Customer</label>
                    <select name="user_id" class="form-select" style="border-radius:10px;" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kendaraan</label>
                    <select name="vehicle_id" class="form-select" style="border-radius:10px;" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach($vehicles as $v)
                        <option value="{{ $v->id }}" {{ old('vehicle_id')==$v->id?'selected':'' }}>{{ $v->brand }} {{ $v->model }} ({{ $v->license_plate }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Booking</label>
                    <input type="date" name="booking_date" class="form-control" style="border-radius:10px;" value="{{ old('booking_date') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jam Booking</label>
                    <input type="time" name="booking_time" class="form-control" style="border-radius:10px;" value="{{ old('booking_time') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" style="border-radius:10px;" required>
                        <option value="pending" {{ old('status')=='pending'?'selected':'' }}>Pending</option>
                        <option value="dikerjakan" {{ old('status')=='dikerjakan'?'selected':'' }}>Dikerjakan</option>
                        <option value="selesai" {{ old('status')=='selesai'?'selected':'' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Keluhan / Keterangan</label>
                    <textarea name="complaint" class="form-control" style="border-radius:10px;" rows="3" placeholder="Deskripsikan keluhan kendaraan...">{{ old('complaint') }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/admin/booking" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-dark" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
