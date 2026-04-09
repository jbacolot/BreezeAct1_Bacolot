<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function(){

    Route::view('/rooms-view', 'roomsView')->name('roomsView');
    Route::view('/booking-view', 'bookingView')->name('bookingView');
    Route::view('/bookingList-view', 'bookingListView')->name('bookingListView');
    Route::view('/customer-view', 'customerView')->name('customerView');
    Route::view('/payment-view', 'paymentView')->name('paymentView');

});

require __DIR__.'/auth.php';
