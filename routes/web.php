<?php



use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| AUTH / DEFAULT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE (BREEZE DEFAULT)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| HOTEL MANAGEMENT ROUTES (FIXED + NAMED PROPERLY)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // 🔥 BOOKING
    Route::get('/booking-view', [BookingController::class, 'create'])->name('bookingView');
    Route::get('/booking-list', [BookingController::class, 'index'])->name('bookingListView');

    Route::post('/bookings/store', [BookingController::class, 'store']);
    Route::get('/bookings/edit/{id}', [BookingController::class, 'edit']);
    Route::post('/bookings/update/{id}', [BookingController::class, 'update']);
    Route::get('/bookings/delete/{id}', [BookingController::class, 'destroy']);

    // 🔥 CUSTOMER
    Route::get('/customer-view', [CustomerController::class, 'index'])->name('customerView');

    Route::post('/customers/store', [CustomerController::class, 'store']);
    Route::get('/customers/edit/{id}', [CustomerController::class, 'edit']);
    Route::post('/customers/update/{id}', [CustomerController::class, 'update']);
    Route::get('/customers/delete/{id}', [CustomerController::class, 'destroy']);

    // 🔥 ROOMS
    Route::get('/rooms-view', [RoomController::class, 'index'])->name('roomsView');

    Route::post('/rooms/store', [RoomController::class, 'store']);
    Route::get('/rooms/edit/{id}', [RoomController::class, 'edit']);
    Route::post('/rooms/update/{id}', [RoomController::class, 'update']);
    Route::get('/rooms/delete/{id}', [RoomController::class, 'destroy']);

    // 🔥 PAYMENTS
    Route::get('/payment-view', [PaymentController::class, 'index'])->name('paymentView');

    Route::post('/payments/store', [PaymentController::class, 'store']);
    Route::get('/payments/edit/{id}', [PaymentController::class, 'edit']);
    Route::post('/payments/update/{id}', [PaymentController::class, 'update']);
    Route::get('/payments/delete/{id}', [PaymentController::class, 'destroy']);
});

require __DIR__.'/auth.php';