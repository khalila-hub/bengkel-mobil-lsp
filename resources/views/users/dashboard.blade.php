@extends('master')

@section('content')

<style>
.profile-box {
    border-radius: 15px;
    padding: 20px;
    color: white;
    background: linear-gradient(135deg, #141E30, #243B55);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.role-badge {
    background: rgba(255,255,255,0.2);
    padding: 6px 12px;
    border-radius: 10px;
    font-size: 12px;
}

.menu-card {
    border-radius: 15px;
    padding: 20px;
    transition: 0.3s;
}

.menu-card:hover {
    transform: translateY(-5px);
}
</style>

<div class="container-fluid">

    <!-- PROFILE -->
    <div class="profile-box mb-4">
        <div>
            <h4 class="mb-1 text-capitalize">{{ $user->name }}</h4>
            <small>{{ $user->email }}</small>
        </div>

        <div class="text-end">
            <div class="role-badge text-uppercase">
                {{ $user->role }}
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="row g-4">

        {{-- ADMIN --}}
        @if($user->role == 'admin')

            <div class="col-md-3">
                <div class="card menu-card shadow">Kelola Semua Data</div>
            </div>

        {{-- CUSTOMER --}}
        @elseif($user->role == 'customer')

            <div class="col-md-4">
                <div class="card menu-card shadow">
                    Booking Service
                    <br><br>
                    <a href="/booking" class="btn btn-primary">Booking</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card menu-card shadow">
                    Kendaraan Saya
                    <br><br>
                    <a href="/vehicle" class="btn btn-success">Lihat</a>
                </div>
            </div>

        {{-- MEKANIK --}}
        @elseif($user->role == 'mekanik')

            <div class="col-md-4">
                <div class="card menu-card shadow">Service</div>
            </div>

            <div class="col-md-4">
                <div class="card menu-card shadow">Booking Masuk</div>
            </div>

        {{-- KASIR --}}
        @elseif($user->role == 'kasir')

            <div class="col-md-4">
                <div class="card menu-card shadow">Transaksi</div>
            </div>

            <div class="col-md-4">
                <div class="card menu-card shadow">Payment</div>
            </div>

        {{-- OWNER --}}
        @elseif($user->role == 'owner')

            <div class="col-md-6">
                <div class="card menu-card shadow">Laporan Pendapatan</div>
            </div>

            <div class="col-md-6">
                <div class="card menu-card shadow">Statistik Bengkel</div>
            </div>

        @endif

    </div>

</div>

@endsection