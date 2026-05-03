@extends('layouts.owner')
@section('page-title', 'Data User')
@section('content')
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <div class="p-4" style="border-bottom:1px solid #f1f5f9;"><h6 class="fw-bold mb-0">Semua User <span class="badge bg-secondary ms-2" style="font-size:11px;">Read Only</span></h6></div>
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;"><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Telepon</th></tr></thead>
            <tbody>
                @forelse($data as $i => $u)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @php $colors = ['admin'=>'danger','mekanik'=>'success','kasir'=>'warning','customer'=>'primary','owner'=>'purple']; @endphp
                        <span class="badge bg-{{ $colors[$u->role] ?? 'secondary' }}">{{ ucfirst($u->role) }}</span>
                    </td>
                    <td>{{ $u->phone ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
