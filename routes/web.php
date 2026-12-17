<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShowtimeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/filmler');
Route::get('/filmler', [MovieController::class, 'index'])->name('movies.index');
Route::get('/filmler/detay/{movie}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/sinemalar', [CinemaController::class, 'index'])->name('cinemas.index');
Route::get('/sinemalar/{cinema}', [CinemaController::class, 'show'])->name('cinemas.show');

Route::middleware('guest')->group(function () {
Route::get('/giris', [AuthController::class, 'showLogin'])->name('login');
Route::post('/giris', [AuthController::class, 'login'])->name('login.submit');
Route::get('/kayit', [AuthController::class, 'showRegister'])->name('register');
Route::post('/verify-code', [AuthController::class, 'verifyCode'])->name('verification.verify-code');
Route::post('/kayit', [AuthController::class, 'register']);
Route::get('/auth/google', [AuthController::class, 'googleRedirect'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('google.callback');
Route::get('/two-factor', [AuthController::class, 'showVerifyCodeForm'])->name('auth.two-factor');
Route::get('/şifremi-unuttum', [AuthController::class, 'showForgotPasswordForm'])->name('auth.forgot-password');
Route::post('/şifremi-unuttum', [AuthController::class, 'sendResetPasswordEmail'])->name('auth.send-reset-password-email');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('auth.reset-password');
Route::post('/reset-password', [AuthController::class, 'resetPasswordForm'])->name('auth.reset-password.submit');
});


Route::middleware('auth')->group(function () {
    Route::post('/cikis', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [UserController::class, 'showProfile'])->name('user.profile');
    Route::get('/rezervasyonlarım', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/rezervasyon/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::put('/rezervasyon/{booking}/update',[BookingController::class,'update'])->name('bookings.update');
    Route::get('/seans/{showtime}/koltuklar', [ShowtimeController::class, 'seats'])->name('showtimes.seats');
    Route::get('/seans/{booking}/koltuklar/guncelle',[ShowtimeController::class,'edit'])->name('showtimes.seats.edit');
    Route::get('/rezervasyon/{booking}/odeme', [BookingController::class, 'checkout'])->name('bookings.checkout');
    Route::get('/rezervasyon/{booking}/success', [BookingController::class, 'success'])->name('bookings.success');
    Route::post('/seans/{showtime}/rezervasyon', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/rezervasyon/{booking}/odeme', [PaymentController::class, 'pay'])->name('bookings.pay');
    Route::post('/rezervasyon/{booking}/kupon', [BookingController::class, 'applyCoupon'])->name('bookings.coupon');
    Route::delete('/rezervasyon/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

Route::delete('/rezervasyon/{booking}/koltuk/{ticket}', [BookingController::class, 'removeTicket'])->name('bookings.tickets.destroy');
});
