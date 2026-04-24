<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/notifications/read', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.read');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Trip Routes
    Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
    Route::get('/trips/create', [TripController::class, 'create'])->name('trips.create');
    Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
    Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');
    Route::get('/trips/{trip}/edit', [TripController::class, 'edit'])->name('trips.edit');
    Route::put('/trips/{trip}', [TripController::class, 'update'])->name('trips.update');
    Route::delete('/trips/{trip}', [TripController::class, 'destroy'])->name('trips.destroy');
    Route::post('/trips/{trip}/book', [TripController::class, 'book'])->name('trips.book');
    Route::get('/my-trips', [TripController::class, 'myTrips'])->name('trips.my');
    Route::post('/trips/{trip}/complete', [TripController::class, 'complete'])->name('trips.complete');
    Route::post('/trips/{trip}/review', [App\Http\Controllers\ReviewController::class, 'store'])->name('trips.review');
    Route::post('/bookings/{booking}/confirm', [TripController::class, 'confirmBooking'])->name('bookings.confirm');
Route::post('/bookings/{booking}/cancel', [TripController::class, 'cancelBooking'])->name('bookings.cancel');


});
// بدلاً من كتابة المسار الطويل، نستخدم كلمة 'admin' فقط
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/trips', [AdminController::class, 'trips'])->name('trips.index');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings.index');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::delete('/trips/{trip}', [AdminController::class, 'destroyTrip'])->name('trips.destroy');
});



require __DIR__.'/auth.php';
