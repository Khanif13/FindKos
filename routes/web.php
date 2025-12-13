<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerKostController;
use App\Http\Controllers\HomeKosController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OwnerBookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/home', function () {
    return view('home');
});

// =============================================
// PENCARIAN KOS
// =============================================
Route::get('/cari-kos', [HomeKosController::class, 'search'])->name('cari.kos');
Route::get('/detail-kos/{id}', [HomeKosController::class, 'detail'])->name('detail.kos');
Route::get('/home', [HomeKosController::class, 'index']);

// PILIH ROLE
Route::get('/pilih-role', [AuthController::class, 'roleView'])->name('role.select');

// REGISTER
Route::get('/register/{role}', [AuthController::class, 'registerView'])->name('register');
Route::post('/register/{role}', [AuthController::class, 'register'])->name('register.post');

// LOGIN
Route::get('/login/{role}', [AuthController::class, 'loginView'])->name('login');
Route::post('/login/{role}', [AuthController::class, 'login'])->name('login.post');

// BLOCK direct /login => redirect ke pilih-role
Route::get('/login', function () {
    return redirect()->route('role.select');
});

// PROTECTED ROUTE
Route::middleware('auth')->group(function () {

    // --- Dashboard USER ---
    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard-user', [UserDashboardController::class, 'index'])
        ->name('dashboard-user');
        Route::get('/booking/{id}', [BookingController::class, 'form'])
            ->name('booking.form');

        Route::post('/booking/{id}', [BookingController::class, 'store'])
            ->name('booking.store');
        Route::get('/pesanan-saya', [BookingController::class, 'userBookings'])
            ->name('user.bookings');
        Route::get('/booking/{id}/upload', [BookingController::class, 'uploadForm'])
            ->name('booking.upload.form');

        Route::post('/booking/{id}/upload', [BookingController::class, 'uploadStore'])
            ->name('booking.upload.store');
        Route::post('/kos/{id}/review', [ReviewController::class, 'store'])
            ->name('review.store');
    });

    // --- Dashboard OWNER ---
    Route::middleware(['auth', 'role:owner'])->group(function () {

    // Dashboard versi yang kamu inginkan
    Route::get('/dashboard-owner', function () {
        return view('owner.dashboard');
    })->name('owner.dashboard');

    // Prefix resource kos
    Route::prefix('owner')->name('owner.')->group(function () {
        Route::resource('kost', OwnerKostController::class);
    });
    Route::get('/owner/bookings', [OwnerBookingController::class, 'index'])->name('owner.bookings.index');
    Route::patch('/owner/bookings/{id}/approve', [OwnerBookingController::class, 'approve'])->name('owner.bookings.approve');
    Route::patch('/owner/bookings/{id}/reject', [OwnerBookingController::class, 'reject'])->name('owner.bookings.reject');
    Route::get('/owner/bookings/history', [OwnerBookingController::class, 'history'])
        ->name('owner.bookings.history');
    // PESANAN MASUK
    Route::get('/owner/bookings', [OwnerBookingController::class, 'index'])
        ->name('owner.bookings.index');

    // RIWAYAT PENYEWA
    Route::get('/owner/bookings/history', [OwnerBookingController::class, 'history'])
        ->name('owner.bookings.history');



});

    // Dashboard ADMIN
    Route::middleware('role:admin')->group(function () {

        // Halaman (View)
        Route::get('/dashboard-admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/userManagement', [AdminController::class, 'userManagement'])->name('admin.users');
        Route::get('/validasiKos', [AdminController::class, 'validasiKos'])->name('admin.validasi');
        Route::get('/dataKos', [AdminController::class, 'dataKos'])->name('admin.datakos');
        Route::get('/dataPesanan', [AdminController::class, 'dataPesanan'])->name('admin.pesanan');

        // --- AKSI (Action) ---

        // Validasi Kos (Approve/Reject)
        Route::patch('/kos/{id}/approve', [AdminController::class, 'approveKos'])->name('admin.kos.approve');
        Route::patch('/kos/{id}/reject', [AdminController::class, 'rejectKos'])->name('admin.kos.reject');

        // Hapus User
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.delete');
    });
});

// LOGOUT
Route::post('/logout', function () {
    Auth::logout();

    return redirect('/pilih-role');
})->name('logout');
