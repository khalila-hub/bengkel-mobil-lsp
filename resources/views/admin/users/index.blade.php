@extends('layouts.admin')
@section('page-title', 'Manajemen User')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h5 class="fw-bold mb-0">👥 Manajemen User</h5><small class="text-muted">Kelola semua akun dan role pengguna</small></div>
    <a href="/admin/users/create" class="btn btn-dark" style="border-radius:10px;"><i class="bi bi-plus-lg me-1"></i>Tambah User</a>
</div>
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#1f2937; color:white;">
                <tr><th style="padding:14px 16px;">No</th><th style="padding:14px 16px;">Nama</th><th style="padding:14px 16px;">Email</th><th style="padding:14px 16px;">Role</th><th style="padding:14px 16px;">Telepon</th><th style="padding:14px 16px; text-align:center;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($data as $i => $u)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i+1 }}</td>
                    <td style="padding:14px 16px;" class="fw-semibold">{{ $u->name }}</td>
                    <td style="padding:14px 16px; color:#64748b;">{{ $u->email }}</td>
                    <td style="padding:14px 16px;">
                        @php
                            $roleStyle = [
                                'admin'    => 'background:#fee2e2; color:#991b1b;',
                                'mekanik'  => 'background:#dcfce7; color:#166534;',
                                'kasir'    => 'background:#fef9c3; color:#854d0e;',
                                'customer' => 'background:#dbeafe; color:#1e40af;',
                                'owner'    => 'background:#ede9fe; color:#5b21b6;',
                            ];
                        @endphp
                        <!-- <span class="badge" style="{{ $roleStyle[$u->role] ?? '' }} border-radius:8px; padding:5px 12px; font-size:12px;">
                            {{ ucfirst($u->role) }}
                        </span> -->
                    </td>
                    <td style="padding:14px 16px; color:#64748b;">{{ $u->phone ?? '-' }}</td>
                    <td style="padding:14px 16px; text-align:center;">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="/admin/users/{{ $u->id }}/edit" class="btn btn-sm" style="background:#eff6ff; color:#2563eb; border-radius:8px;"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="/admin/users/{{ $u->id }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background:#fef2f2; color:#dc2626; border-radius:8px;"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada user</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
