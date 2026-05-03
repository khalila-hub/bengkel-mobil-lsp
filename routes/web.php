<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardController::class, 'index']);

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login-proses', [AuthController::class, 'loginProses']);
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register-proses', [AuthController::class, 'registerProses']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN (full access)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::resource('vehicle', VehicleController::class);
    Route::resource('booking', BookingController::class);
    Route::resource('service', ServiceController::class);
    Route::resource('sparepart', SparepartController::class);
    Route::resource('transaction', TransactionController::class);
    Route::resource('payment', PaymentController::class);
    Route::resource('users', UserManagementController::class);
});

/*
|--------------------------------------------------------------------------
| MEKANIK
|--------------------------------------------------------------------------
*/
Route::prefix('mekanik')->middleware(['auth', 'role:mekanik'])->group(function () {
    Route::get('/', [MekanikController::class, 'index'])->name('mekanik.dashboard');
    Route::get('/booking', [MekanikController::class, 'bookingIndex'])->name('mekanik.booking');
    Route::post('/booking/{id}/status', [MekanikController::class, 'updateStatus'])->name('mekanik.booking.status');
});

/*
|--------------------------------------------------------------------------
| KASIR
|--------------------------------------------------------------------------
*/
Route::prefix('kasir')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('kasir.dashboard');

    // Transaksi
    Route::get('/transaction',                      [KasirController::class, 'transactionIndex'])->name('kasir.transaction');
    Route::get('/transaction/create',               [KasirController::class, 'transactionCreate'])->name('kasir.transaction.create');
    Route::post('/transaction',                     [KasirController::class, 'transactionStore'])->name('kasir.transaction.store');
    Route::post('/transaction/{id}/bayar',          [KasirController::class, 'bayar'])->name('kasir.transaction.bayar');

    // Pembayaran (read-only, hanya riwayat lunas)
    Route::get('/payment', [KasirController::class, 'paymentIndex'])->name('kasir.payment');

    // Antrian
    Route::post('/antrian/{bookingId}/selesaikan',  [KasirController::class, 'selesaikan'])->name('kasir.selesaikan');
    Route::post('/jual-sparepart',  [KasirController::class, 'jualSparepart'])->name('kasir.jual.sparepart');
    Route::get('/midtrans/pay/{id}', [KasirController::class, 'midtransPay'])->name('kasir.midtrans.pay');
    Route::get('/midtrans/finish',   [KasirController::class, 'midtransFinish'])->name('kasir.midtrans.finish');
});

// Midtrans notification callback — di luar auth
Route::post('/midtrans/notification', [KasirController::class, 'midtransNotification'])->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| OWNER (read only)
|--------------------------------------------------------------------------
*/
Route::prefix('owner')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/', [OwnerController::class, 'index'])->name('owner.dashboard');
    Route::get('/users', [OwnerController::class, 'users'])->name('owner.users');
    Route::get('/bookings', [OwnerController::class, 'bookings'])->name('owner.bookings');
    Route::get('/transactions', [OwnerController::class, 'transactions'])->name('owner.transactions');
    Route::get('/laporan', [OwnerController::class, 'laporan'])->name('owner.laporan');
});

/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/
Route::prefix('customer')->middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('customer.dashboard');
    Route::get('/booking', [CustomerController::class, 'bookingIndex'])->name('customer.booking');
    Route::get('/booking/create', [CustomerController::class, 'bookingCreate'])->name('customer.booking.create');
    Route::post('/booking', [CustomerController::class, 'bookingStore'])->name('customer.booking.store');
    Route::get('/vehicle', [CustomerController::class, 'vehicleIndex'])->name('customer.vehicle');
    Route::get('/vehicle/create', [CustomerController::class, 'vehicleCreate'])->name('customer.vehicle.create');
    Route::post('/vehicle', [CustomerController::class, 'vehicleStore'])->name('customer.vehicle.store');
    Route::get('/struk/{id}', [CustomerController::class, 'struk'])->name('customer.struk');
});

// Profile photo update (semua role)
Route::post('/profile/photo', [ProfileController::class, 'update'])->middleware('auth')->name('profile.photo');