@extends('layouts.admin')
@section('page-title', 'Tambah User')
@section('content')
<div class="mb-3"><a href="/admin/users" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:600px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Tambah User Baru</h5>
        @if($errors->any())<div class="alert alert-danger" style="border-radius:10px;"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <form action="/admin/users" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Nama Lengkap</label><input type="text" name="name" class="form-control" style="border-radius:10px;" value="{{ old('name') }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" style="border-radius:10px;" value="{{ old('email') }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" style="border-radius:10px;" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select" style="border-radius:10px;" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
                        <option value="mekanik" {{ old('role')=='mekanik'?'selected':'' }}>Mekanik</option>
                        <option value="kasir" {{ old('role')=='kasir'?'selected':'' }}>Kasir</option>
                        <option value="customer" {{ old('role')=='customer'?'selected':'' }}>Customer</option>
                        <option value="owner" {{ old('role')=='owner'?'selected':'' }}>Owner</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Telepon</label><input type="text" name="phone" class="form-control" style="border-radius:10px;" value="{{ old('phone') }}"></div>
                <div class="col-12"><label class="form-label fw-semibold">Alamat</label><textarea name="address" class="form-control" style="border-radius:10px;" rows="2">{{ old('address') }}</textarea></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/admin/users" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-dark" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
