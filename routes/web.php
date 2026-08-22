<?php

use App\Http\Controllers\Admin\DisputeController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ListingController::class, 'index'])->name('listings.landing');

Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');

Route::get('/create-listing', function () {
    return redirect()->route('listings.create');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/my-listings', [ListingController::class, 'mine'])->name('listings.mine');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');

    Route::post('/listings/{listing}/bids', [BidController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('bids.store');

    Route::post('/listings/{listing}/checkout', [OrderController::class, 'checkout'])
        ->middleware('throttle:10,1')
        ->name('orders.checkout');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/pay', [OrderController::class, 'processPayment'])
        ->middleware('throttle:10,1')
        ->name('orders.pay.store');

    Route::post('/orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
    Route::post('/orders/{order}/confirm-delivery', [OrderController::class, 'confirmDelivery'])->name('orders.confirm-delivery');
    Route::post('/orders/{order}/return', [OrderController::class, 'requestReturn'])->name('orders.return.request');
    Route::post('/orders/{order}/return/approve', [OrderController::class, 'approveReturn'])->name('orders.return.approve');
    Route::post('/orders/{order}/return/reject', [OrderController::class, 'rejectReturn'])->name('orders.return.reject');

    Route::get('/wallet', [WalletController::class, 'show'])->name('wallet.show');
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw'])
        ->middleware('throttle:5,1')
        ->name('wallet.withdraw');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/disputes', [DisputeController::class, 'index'])->name('disputes.index');
    Route::post('/disputes/{order}/resolve', [DisputeController::class, 'resolve'])->name('disputes.resolve');
});

Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

require __DIR__.'/auth.php';
