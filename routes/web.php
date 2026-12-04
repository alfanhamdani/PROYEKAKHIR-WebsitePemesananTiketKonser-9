<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\DashboardController;
use App\Models\Concert;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Halaman Awal Dasar (Pakai welcome.blade.php)
Route::get('/', function () {
    $concerts = Concert::with('ticketCategories')
        ->where('is_published', true)
        ->latest()
        ->take(6)
        ->get();

    return view('welcome', compact('concerts'));
})->name('home');

// Autentikasi (Register -> arahkan ke Login; Login -> masuk sesuai role)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Sesuai Peran (Admin, Petugas, Event, User)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/petugas/dashboard', [DashboardController::class, 'petugas'])
        ->middleware('role:petugas')
        ->name('petugas.dashboard');

    Route::get('/event/dashboard', [DashboardController::class, 'event'])
        ->middleware('role:event')
        ->name('event.dashboard');

    Route::get('/user/dashboard', [DashboardController::class, 'user'])
        ->middleware('role:user')
        ->name('user.dashboard');
});

// Kelola Pengguna (Khusus Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::patch('/admin/users/{user}/role', [DashboardController::class, 'updateUserRole'])->name('admin.users.role');
    Route::delete('/admin/users/{user}', [DashboardController::class, 'destroyUser'])->name('admin.users.destroy');
});

// Manajemen Konser (Admin & Event)
Route::middleware(['auth', 'role:admin,event'])->group(function () {
    Route::get('/concerts/create', [ConcertController::class, 'create'])->name('concerts.create');
    Route::post('/concerts', [ConcertController::class, 'store'])->name('concerts.store');
    Route::get('/concerts/{concert}/edit', [ConcertController::class, 'edit'])->name('concerts.edit');
    Route::put('/concerts/{concert}', [ConcertController::class, 'update'])->name('concerts.update');
    Route::patch('/concerts/{concert}', [ConcertController::class, 'update']);
    Route::delete('/concerts/{concert}', [ConcertController::class, 'destroy'])->name('concerts.destroy');
});

// Daftar & Detail Konser
Route::get('/concerts', [ConcertController::class, 'index'])->name('concerts.index');
Route::get('/concerts/{concert}', [ConcertController::class, 'show'])->name('concerts.show');

// Pemesanan Tiket, Pembayaran QRIS & E-Ticket (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment/confirm', [BookingController::class, 'confirmPayment'])->name('bookings.payment.confirm');
    Route::get('/bookings/{booking}/download', [BookingController::class, 'downloadTicket'])->name('bookings.download');
});

// Rute untuk menyimpan petugas baru ke konser tertentu
Route::post('/concerts/{concert}/petugas', [ConcertController::class, 'storePetugas'])
    ->name('concerts.petugas.store')
    ->middleware(['auth', 'role:event']); // Sesuaikan middleware role Anda

Route::delete('/concerts/{concert}/petugas/{petugas}', [ConcertController::class, 'destroyPetugas'])
    ->name('concerts.petugas.destroy')
    ->middleware(['auth', 'role:event']);

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard');

    // Rute untuk memproses data hasil scan QR Code
    Route::post('/scan-ticket', [DashboardController::class, 'processScan'])->name('scan.ticket');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});