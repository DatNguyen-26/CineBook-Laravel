<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingPromotionController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// ===== TRANG NGƯỜI DÙNG =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/movies/{movie}', [HomeController::class, 'show'])->name('movies.show');
Route::get('/cinemas', [CinemaController::class, 'index'])->name('cinemas.index');
Route::get('/city/{city}', [CityController::class, 'select'])->name('city.select');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('home'))->name('dashboard'); // Breeze redirect về đây
    Route::get('/showtimes/{showtime}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/showtimes/{showtime}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/my-bookings/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/my-bookings/{booking}/payment', [BookingController::class, 'pay'])->name('bookings.pay');
    Route::delete('/my-bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/my-bookings/{booking}/promotion', [BookingPromotionController::class, 'apply'])->name('bookings.promotion.apply');
    Route::delete('/my-bookings/{booking}/promotion', [BookingPromotionController::class, 'remove'])->name('bookings.promotion.remove');
    Route::post('/movies/{movie}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// ===== TRANG QUẢN TRỊ (chỉ admin) =====
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('home');
    Route::resource('movies', Admin\MovieController::class)->except('show');
    Route::resource('genres', Admin\GenreController::class)->except('show');
    Route::resource('showtimes', Admin\ShowtimeController::class)->except('show');
    Route::resource('cinemas', Admin\CinemaController::class)->except('show');
    Route::resource('rooms', Admin\RoomController::class)->except('show');
    Route::post('bookings/{booking}/confirm', [Admin\BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('bookings/{booking}/revoke', [Admin\BookingController::class, 'revoke'])->name('bookings.revoke');
    Route::resource('bookings', Admin\BookingController::class)->only(['index', 'show', 'destroy']);
    Route::resource('customers', Admin\CustomerController::class)->only(['index', 'show', 'destroy']);
    Route::resource('promotions', Admin\PromotionController::class)->except('show');
    Route::resource('reviews', Admin\ReviewController::class)->only(['index', 'destroy']);
    Route::get('revenue', [Admin\RevenueController::class, 'index'])->name('revenue');
    Route::resource('accounts', Admin\AdminAccountController::class)->except('show');
});

require __DIR__.'/auth.php'; // route đăng nhập/đăng ký do Breeze sinh ra
