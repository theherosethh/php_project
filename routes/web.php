<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WaitlistController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/calendar', [EventController::class, 'calendar'])->name('calendar');
Route::get('/events/{event}', [EventController::class, 'show'])->whereNumber('event')->name('events.show');
Route::get('/events/{event}/availability', [EventController::class, 'availability'])->whereNumber('event')->name('events.availability');

// Guests
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Signed-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/my-bookings', [BookingController::class, 'mine'])->name('bookings.mine');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');           // JSON (AJAX)
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/tickets/{reference}', [BookingController::class, 'ticket'])->name('tickets.show');
    Route::post('/events/{event}/waitlist', [WaitlistController::class, 'store'])->name('waitlist.store'); // JSON (AJAX)

    // Organizers and admins
    Route::middleware(EnsureRole::class . ':admin,organizer')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/manage/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/manage/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/manage/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/manage/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/manage/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::get('/manage/events/{event}/bookings', [DashboardController::class, 'bookings'])->name('events.bookings');
    });

    // Admins only
    Route::middleware(EnsureRole::class . ':admin')->group(function () {
        Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
        Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
