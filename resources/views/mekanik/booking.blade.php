@extends('layouts.mekanik')
@section('page-title', 'Data Booking')
@section('content')
<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid #f1f5f9;">
            <div>
                <h6 class="fw-bold mb-0">Semua Booking</h6>
                <small class="text-muted">Update status pekerjaan di sini</small>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success mx-4 mt-3 mb-0" style="border-radius:10px;">{{ session('success') }}</div>
        @endif
        <table class="table table-hover mb-0">
            <thead style="background:#f8fafc;">
                <tr><th>No</th><th>Customer</th><th>Kendaraan</th><th>Tanggal</th><th>Jam</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($data as $i => $b)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $b->user?->name ?? '-' }}</td>
                    <td>
                        {{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model ?? '' }}<br>
                        <small class="text-muted">{{ $b->vehicle?->license_plate }}</small>
                    </td>
                    <td>{{ $b->booking_date }}</td>
                    <td>{{ $b->booking_time }}</td>
                    <td>{{ Str::limit($b->complaint, 35) ?? '-' }}</td>
                    <td>
                        @if($b->status=='pending') <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($b->status=='dikerjakan') <span class="badge bg-primary">Dikerjakan</span>
                        @elseif($b->status=='selesai') <span class="badge bg-success">Selesai</span>
                        @else <span class="badge bg-secondary">{{ $b->status }}</span>
                        @endif
                    </td>
                    <td>
                        @if($b->status=='selesai')
                            <span class="text-success fw-semibold" style="font-size:13px;">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        @else
                            <form action="/mekanik/booking/{{ $b->id }}/status" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="selesai">
                                <button type="submit" class="btn btn-sm btn-success fw-semibold"
                                    style="border-radius:8px; white-space:nowrap; font-size:13px;"
                                    onclick="return confirm('Tandai booking ini sebagai selesai dikerjakan?')">
                                    <i class="bi bi-check2-circle me-1"></i>Selesai Dikerjakan
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada booking</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
