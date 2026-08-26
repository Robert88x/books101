<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;

use App\Http\Controllers\ProfileController;
use App\Services\FirebaseBookService;

Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/books/{book}/wishlist', [\App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
Route::delete('/books/{book}/wishlist', [\App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');

Route::get('/books/{book}/payment', [\App\Http\Controllers\PaymentController::class, 'page'])->name('payment.page');
Route::get('/books/{book}/payment/card', [\App\Http\Controllers\PaymentController::class, 'cardForm'])->name('payment.card.form');
Route::post('/books/{book}/payment/card', [\App\Http\Controllers\PaymentController::class, 'card'])->name('payment.card');
Route::post('/books/{book}/checkout', [\App\Http\Controllers\PaymentController::class, 'checkout'])->name('payment.checkout');
Route::get('/books/{book}/payment/success', [\App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
Route::get('/books/{book}/payment/cancel', [\App\Http\Controllers\PaymentController::class, 'cancel'])->name('payment.cancel');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (FirebaseBookService $books) {
        return view('dashboard', ['bookCount' => count($books->all())]);
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('books', \App\Http\Controllers\Admin\BookController::class);
    });
});

require __DIR__.'/auth.php';
