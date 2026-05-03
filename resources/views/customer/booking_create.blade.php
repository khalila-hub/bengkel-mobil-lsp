@extends('layouts.customer')
@section('content')

<style>
.step-badge {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; flex-shrink: 0;
}
.form-select, .form-control {
    border: 1.5px solid #e2e8f0;
    border-radius: 12px !important;
    padding: 12px 14px;
    font-size: 14px;
    transition: 0.2s;
}
.form-select:focus, .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
}
.vehicle-option-card {
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px 18px;
    cursor: pointer;
    transition: 0.2s;
    display: flex; align-items: center; gap: 14px;
}
.vehicle-option-card:hover { border-color: #93c5fd; background: #eff6ff; }
.vehicle-option-card.selected { border-color: #2563eb; background: #eff6ff; }
.vehicle-option-card input[type=radio] { display: none; }
.car-icon {
    width: 48px; height: 48px; border-radius: 12px;
    background: #dbeafe; display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
}
</style>

<div class="mb-4">
    <a href="/customer/booking" class="text-muted text-decoration-none" style="font-size:14px;">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Booking
    </a>
</div>

<div class="row g-4">

    {{-- FORM KIRI --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4 p-md-5">

                {{-- Header --}}
                <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1.5px solid #f1f5f9;">
                    <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg,#1d4ed8,#3b82f6); display:flex; align-items:center; justify-content:center; color:white; font-size:22px;">
                        <i class="bi bi-calendar-plus"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="font-size:18px;">Buat Booking Servis</h5>
                        <small class="text-muted">Isi detail booking kendaraan Anda</small>
                    </div>
                </div>

                @if($errors->any())
                <div class="alert alert-danger mb-4" style="border-radius:12px; font-size:13px; border:none; background:#fef2f2;">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    <ul class="mb-0 ps-3 mt-1">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
                @endif

                @if($vehicles->count() == 0)
                <div class="text-center py-5">
                    <div style="font-size:64px; margin-bottom:16px;">🚗</div>
                    <h6 class="fw-bold">Belum ada kendaraan</h6>
                    <p class="text-muted" style="font-size:14px;">Tambahkan kendaraan dulu sebelum bisa booking servis</p>
                    <a href="/customer/vehicle/create" class="btn btn-primary mt-2" style="border-radius:10px;">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Kendaraan
                    </a>
                </div>

                @else
                <form action="/customer/booking" method="POST" id="bookingForm">
                    @csrf

                    {{-- STEP 1 --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="step-badge" style="background:#dbeafe; color:#1d4ed8;">1</div>
                            <span class="fw-semibold" style="font-size:15px;">Pilih Kendaraan</span>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            @foreach($vehicles as $v)
                            <label class="vehicle-option-card"
                                   onclick="selectVehicle(this)">
                                <input type="radio" name="vehicle_id" value="{{ $v->id }}" required>
                                <div class="car-icon">🚗</div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold" style="font-size:15px;">{{ $v->brand }} {{ $v->model }}</div>
                                    <div style="font-size:12px; color:#64748b; margin-top:3px;">
                                        <span class="me-2">📅 {{ $v->year }}</span>
                                        <span class="me-2">🎨 {{ $v->color }}</span>
                                        <span style="background:#e0e7ff; color:#3730a3; border-radius:6px; padding:2px 8px; font-size:11px; font-weight:700;">{{ $v->license_plate }}</span>
                                    </div>
                                </div>
                                <div id="check-{{ $v->id }}" style="color:#2563eb; font-size:20px; display:none;">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- STEP 2 --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="step-badge" style="background:#dbeafe; color:#1d4ed8;">2</div>
                            <span class="fw-semibold" style="font-size:15px;">Pilih Tanggal & Jam</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:13px; color:#374151;">
                                    <i class="bi bi-calendar3 me-1 text-primary"></i>Tanggal Servis
                                </label>
                                <input type="date" name="booking_date" class="form-control"
                                       value="{{ old('booking_date') }}"
                                       min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:13px; color:#374151;">
                                    <i class="bi bi-clock me-1 text-primary"></i>Jam Servis
                                </label>
                                @php
                                $jamList = ['08:00','08:30','09:00','09:30','10:00','10:30','11:00','11:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30'];
                                @endphp
                                <select name="booking_time" class="form-select" required>
                                    <option value="">-- Pilih Jam --</option>
                                    @foreach($jamList as $jam)
                                    <option value="{{ $jam }}" {{ old('booking_time') == $jam ? 'selected' : '' }}>{{ $jam }} WIB</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- STEP 3 --}}
                    <div class="mb-5">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="step-badge" style="background:#dbeafe; color:#1d4ed8;">3</div>
                            <span class="fw-semibold" style="font-size:15px;">Keluhan / Catatan</span>
                        </div>
                        <textarea name="complaint" class="form-control" rows="4"
                                  placeholder="Ceritakan masalah kendaraan Anda... contoh: mesin bunyi kasar, AC tidak dingin, dll.">{{ old('complaint') }}</textarea>
                        <small class="text-muted mt-1 d-block">
                            <i class="bi bi-info-circle me-1"></i>Opsional — semakin detail semakin mudah mekanik mempersiapkan diri
                        </small>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex gap-3">
                        <a href="/customer/booking" class="btn btn-outline-secondary flex-grow-1" style="border-radius:12px; padding:12px;">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary flex-grow-1 fw-bold"
                                style="border-radius:12px; padding:12px; background:linear-gradient(90deg,#1d4ed8,#2563eb); border:none;">
                            <i class="bi bi-calendar-check me-2"></i>Kirim Booking
                        </button>
                    </div>

                </form>
                @endif

            </div>
        </div>
    </div>

    {{-- INFO KANAN --}}
    <div class="col-lg-4">

        {{-- Jam Operasional --}}
        <div class="card border-0 shadow-sm mb-3" style="border-radius:16px; overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1d4ed8,#3b82f6); padding:16px 20px; color:white;">
                <div style="font-size:13px; font-weight:700;">🕐 Jam Operasional</div>
            </div>
            <div class="card-body p-3">
                @php
                $jadwal = [
                    'Senin – Jumat' => '08.00 – 17.00',
                    'Sabtu'         => '08.00 – 15.00',
                    'Minggu'        => 'Tutup',
                ];
                @endphp
                @foreach($jadwal as $hari => $jam)
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #f1f5f9; font-size:13px;">
                    <span class="text-muted">{{ $hari }}</span>
                    <span class="fw-semibold {{ $jam == 'Tutup' ? 'text-danger' : '' }}">{{ $jam }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Tips --}}
        <div class="card border-0" style="border-radius:16px; background:#fffbeb; border:1.5px solid #fde68a !important;">
            <div class="card-body p-3">
                <div class="fw-bold mb-2" style="font-size:13px; color:#92400e;">💡 Tips Booking</div>
                @php
                $tips = [
                    'Datang 10 menit sebelum jam booking',
                    'Bawa STNK kendaraan Anda',
                    'Ceritakan keluhan sejelas mungkin',
                    'Booking bisa dibatalkan H-1',
                ];
                @endphp
                @foreach($tips as $tip)
                <div class="d-flex gap-2 mb-1" style="font-size:12px; color:#78350f;">
                    <i class="bi bi-check2 mt-1" style="color:#d97706;"></i>
                    <span>{{ $tip }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function selectVehicle(label) {
    document.querySelectorAll('.vehicle-option-card').forEach(function(c) {
        c.classList.remove('selected');
        var radio = c.querySelector('input[type=radio]');
        var check = document.getElementById('check-' + radio.value);
        if (check) check.style.display = 'none';
    });
    label.classList.add('selected');
    var radio = label.querySelector('input[type=radio]');
    radio.checked = true;
    var check = document.getElementById('check-' + radio.value);
    if (check) check.style.display = '';
}
</script>
@endpush

@endsection