@extends('layouts.admin')
@section('page-title', 'Edit User')
@section('content')
<div class="mb-3"><a href="/admin/users" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>
<div class="card border-0 shadow-sm" style="border-radius:16px; max-width:600px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Edit User</h5>
        <form action="/admin/users/{{ $data->id }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Nama</label><input type="text" name="name" class="form-control" style="border-radius:10px;" value="{{ $data->name }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" style="border-radius:10px;" value="{{ $data->email }}" required></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label><input type="password" name="password" class="form-control" style="border-radius:10px;"></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select" style="border-radius:10px;" required>
                        <option value="admin" {{ $data->role=='admin'?'selected':'' }}>Admin</option>
                        <option value="mekanik" {{ $data->role=='mekanik'?'selected':'' }}>Mekanik</option>
                        <option value="kasir" {{ $data->role=='kasir'?'selected':'' }}>Kasir</option>
                        <option value="customer" {{ $data->role=='customer'?'selected':'' }}>Customer</option>
                        <option value="owner" {{ $data->role=='owner'?'selected':'' }}>Owner</option>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label fw-semibold">Telepon</label><input type="text" name="phone" class="form-control" style="border-radius:10px;" value="{{ $data->phone }}"></div>
                <div class="col-12"><label class="form-label fw-semibold">Alamat</label><textarea name="address" class="form-control" style="border-radius:10px;" rows="2">{{ $data->address }}</textarea></div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <a href="/admin/users" class="btn btn-secondary" style="border-radius:10px;">Batal</a>
                <button type="submit" class="btn btn-primary" style="border-radius:10px;"><i class="bi bi-check2 me-1"></i>Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
