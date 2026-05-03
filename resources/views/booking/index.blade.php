@extends('layouts.admin')
@section('page-title', 'Data Booking')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">📅 Data Booking</h5>
        <small class="text-muted">Kelola semua booking pelanggan</small>
    </div>
    <a href="/admin/booking/create" class="btn btn-dark" style="border-radius:10px; padding:8px 18px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Booking
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:16px; overflow:hidden;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background:#1f2937; color:white;">
                <tr>
                    <th style="padding:14px 16px;">No</th>
                    <th style="padding:14px 16px;">Customer</th>
                    <th style="padding:14px 16px;">Kendaraan</th>
                    <th style="padding:14px 16px;">Tanggal</th>
                    <th style="padding:14px 16px;">Jam</th>
                    <th style="padding:14px 16px;">Keluhan</th>
                    <th style="padding:14px 16px;">Status</th>
                    <th style="padding:14px 16px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $b)
                <tr>
                    <td style="padding:14px 16px; color:#64748b;">{{ $i + 1 }}</td>
                    <td style="padding:14px 16px;" class="fw-semibold">{{ $b->user?->name ?? '-' }}</td>
                    <td style="padding:14px 16px;">
                        {{ $b->vehicle?->brand ?? '-' }} {{ $b->vehicle?->model ?? '' }}
                        <br><small class="text-muted">{{ $b->vehicle?->license_plate }}</small>
                    </td>
                    <td style="padding:14px 16px;">{{ $b->booking_date }}</td>
                    <td style="padding:14px 16px;">{{ $b->booking_time }}</td>
                    <td style="padding:14px 16px;"><small>{{ Str::limit($b->complaint, 35) ?? '-' }}</small></td>
                    <td style="padding:14px 16px;">
                        @if($b->status == 'pending')
                            <span class="badge" style="background:#fef9c3; color:#854d0e; border-radius:8px; padding:5px 12px;">Pending</span>
                        @elseif($b->status == 'dikerjakan')
                            <span class="badge" style="background:#dbeafe; color:#1e40af; border-radius:8px; padding:5px 12px;">Dikerjakan</span>
                        @elseif($b->status == 'selesai')
                            <span class="badge" style="background:#dcfce7; color:#166534; border-radius:8px; padding:5px 12px;">Selesai</span>
                        @else
                            <span class="badge bg-secondary" style="border-radius:8px; padding:5px 12px;">{{ $b->status }}</span>
                        @endif
                    </td>
                    <td style="padding:14px 16px; text-align:center;">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="/admin/booking/{{ $b->id }}/edit"
                               class="btn btn-sm" style="background:#eff6ff; color:#2563eb; border-radius:8px;">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="/admin/booking/{{ $b->id }}" method="POST"
                                  onsubmit="return confirm('Hapus booking ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                        style="background:#fef2f2; color:#dc2626; border-radius:8px;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <div style="font-size:48px; margin-bottom:10px;">📅</div>
                        Belum ada data booking
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
