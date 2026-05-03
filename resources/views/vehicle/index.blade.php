@extends('layouts.admin')
@section('page-title', 'Data Kendaraan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">🚗 Data Kendaraan</h5><small class="text-muted">Semua kendaraan terdaftar</small></div>
    <a href="/admin/vehicle/create" class="btn btn-dark" style="border-radius:10px; padding:8px 18px;"><i class="bi bi-plus-lg me-1"></i>Tambah Kendaraan</a>
</div>
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#1f2937; color:white;">
                <tr><th style="padding:14px 16px;">No</th><th style="padding:14px 16px;">Pemilik</th><th style="padding:14px 16px;">Brand</th><th style="padding:14px 16px;">Model</th><th style="padding:14px 16px;">Tahun</th><th style="padding:14px 16px;">Plat</th><th style="padding:14px 16px;">Warna</th><th style="padding:14px 16px; text-align:center;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($data as $i => $v)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:14px 16px;" class="fw-semibold">{{ $v->user?->name ?? '-' }}</td>
                    <td style="padding:14px 16px;">{{ $v->brand }}</td>
                    <td style="padding:14px 16px;">{{ $v->model }}</td>
                    <td style="padding:14px 16px;">{{ $v->year }}</td>
                    <td style="padding:14px 16px;"><span class="badge" style="background:#e0e7ff; color:#3730a3; border-radius:8px; padding:5px 12px; font-weight:700;">{{ $v->license_plate }}</span></td>
                    <td style="padding:14px 16px;">{{ $v->color }}</td>
                    <td style="padding:14px 16px; text-align:center;">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="/admin/vehicle/{{ $v->id }}/edit" class="btn btn-sm" style="background:#eff6ff; color:#2563eb; border-radius:8px;"><i class="bi bi-pencil"></i></a>
                            <form action="/admin/vehicle/{{ $v->id }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background:#fef2f2; color:#dc2626; border-radius:8px;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada kendaraan terdaftar</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
