@extends('layouts.admin')
@section('page-title', 'Data Layanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">🔧 Data Layanan</h5><small class="text-muted">Kelola semua layanan bengkel</small></div>
    <a href="/admin/service/create" class="btn btn-dark" style="border-radius:10px; padding:8px 18px;"><i class="bi bi-plus-lg me-1"></i>Tambah Layanan</a>
</div>
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#1f2937; color:white;">
                <tr><th style="padding:14px 16px;">No</th><th style="padding:14px 16px;">Nama Layanan</th><th style="padding:14px 16px;">Deskripsi</th><th style="padding:14px 16px;">Harga</th><th style="padding:14px 16px; text-align:center;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($data as $i => $s)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:14px 16px;" class="fw-semibold">{{ $s->name }}</td>
                    <td style="padding:14px 16px;"><small class="text-muted">{{ Str::limit($s->description, 50) }}</small></td>
                    <td style="padding:14px 16px;" class="fw-semibold">Rp {{ number_format($s->price,0,',','.') }}</td>
                    <td style="padding:14px 16px; text-align:center;">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="/admin/service/{{ $s->id }}/edit" class="btn btn-sm" style="background:#eff6ff; color:#2563eb; border-radius:8px;"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="/admin/service/{{ $s->id }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background:#fef2f2; color:#dc2626; border-radius:8px;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data layanan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
