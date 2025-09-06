<?php

use App\Http\Controllers\TransactionController;
use App\Http\Controllers\QRController;
use App\Http\Middleware\CheckTableNumber;
use App\Livewire\Pages\AllFoodPage;
use App\Livewire\Pages\CartPage;
use App\Livewire\Pages\CheckoutPage;
use App\Livewire\Pages\DetailPage;
use App\Livewire\Pages\FavoritePage;
use App\Livewire\Pages\PromoPage;
use App\Livewire\Pages\HomePage;
use App\Livewire\Pages\ScanPage;
use App\Livewire\Pages\PaymentSuccessPage;
use App\Livewire\Pages\PaymentFailurePage;
use Illuminate\Support\Facades\Route;

// Halaman dengan validasi nomor meja
Route::middleware(CheckTableNumber::class)->group(function () {
    Route::get('/', HomePage::class)->name('home');
    Route::get('/food', AllFoodPage::class)->name('product.index');
    Route::get('/food/favorite', FavoritePage::class)->name('product.favorite');
    Route::get('/food/promo', PromoPage::class)->name('product.promo');
    Route::get('/food/{id}', DetailPage::class)->name('product.detail');

    Route::get('/cart', CartPage::class)->name('payment.cart');
    Route::get('/checkout', CheckoutPage::class)->name('payment.checkout');

    // Pembayaran manual
    Route::post('/manual-payment', [TransactionController::class, 'processManualPayment'])
    ->name('payment.manual');

});
// // Midtrans Payment
// Route::post('/payment/midtrans', [TransactionController::class, 'processMidtransPayment'])
//     ->name('payment.midtrans');

// Route::post('/midtrans/callback', [TransactionController::class, 'midtransCallback'])
//     ->name('midtrans.callback');

// // Halaman sukses/gagal
// Route::get('/payment/success/{transactionCode}', PaymentSuccessPage::class)
//     ->name('payment.success');
// Route::get('/payment/failure', PaymentFailurePage::class)
//     ->name('payment.failure');
// Route::get('/payment/pending', function () {
//     return view('payment.pending');
// })->name('payment.pending');


Route::post('/payment/midtrans', [TransactionController::class, 'processMidtransPayment'])->name('payment.midtrans');
Route::post('/midtrans/callback', [TransactionController::class, 'midtransCallback'])->name('midtrans.callback');
Route::get('/payment/success/{transactionCode}', PaymentSuccessPage::class)->name('payment.success');
Route::get('/payment/failure', PaymentFailurePage::class)->name('payment.failure');
Route::get('/payment/pending', function(){ return view('payment.pending'); })->name('payment.pending');

Route::get('/debug-midtrans', function () {
    return [
        'serverKey'    => config('midtrans.serverKey'),
        'clientKey'    => config('midtrans.clientKey'),
        'isProduction' => config('midtrans.isProduction'),
    ];
});

Route::get('/test-midtrans', [\App\Http\Controllers\TransactionController::class, 'testPayment']);


// QR Code Scanner
Route::controller(QRController::class)->group(function () {
    Route::post('/store-qr-result', 'storeResult')->name('product.scan.store');
    Route::get('/scan', ScanPage::class)->name('product.scan');
    Route::get('/{tableNumber}', 'checkCode')
        ->whereNumber('tableNumber')
        ->name('product.scan.table');
});
