@extends('layouts.owner')
@section('page-title', 'Semua Booking')
@section('content')
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <div class="p-4" style="border-bottom:1px solid #f1f5f9;"><h6 class="fw-bold mb-0">Semua Booking <span class="badge bg-secondary ms-2" style="font-size:11px;">Read Only</span></h6></div>
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;"><tr><th>No</th><th>Customer</th><th>Kendaraan</th><th>Tanggal</th><th>Jam</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($data as $i => $b)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $b->user?->name ?? '-' }}</td>
                    <td>{{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model ?? '' }}</td>
                    <td>{{ $b->booking_date }}</td>
                    <td>{{ $b->booking_time }}</td>
                    <td>
                        @if($b->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($b->status == 'dikerjakan') <span class="badge bg-primary">Dikerjakan</span>
                        @elseif($b->status == 'selesai') <span class="badge bg-success">Selesai</span>
                        @else <span class="badge bg-secondary">{{ $b->status }}</span> @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
