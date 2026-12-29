<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('catalogue', [HomeController::class, 'catalogue'])->name('catalogue')->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);

    Route::get('forgot-password', [PasswordResetController::class, 'showRequest'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('logout', fn () => redirect()->route('home'));

Route::middleware('auth')->group(function () {
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/read', [OrderController::class, 'read'])->name('orders.read');
    Route::get('orders/{order}/pdf', [OrderController::class, 'downloadPdf'])->name('orders.pdf');

    Route::get('checkout/{book}', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('orders/{book}', [OrderController::class, 'store'])->name('orders.store');
    Route::post('purchase/{book}', [OrderController::class, 'purchase'])->name('orders.purchase');

    Route::get('books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::get('books/{book}/audio', [BookController::class, 'audio'])->name('books.audio');
    Route::get('library', [OrderController::class, 'library'])->name('library');

    Route::get('dealers', [DealerController::class, 'index'])->name('dealers.index');

    Route::get('payments/{payment}/pay', [PaymentController::class, 'pay'])->name('payments.pay');
    Route::post('payments/{payment}', [PaymentController::class, 'process'])->name('payments.process');
});

Route::get('contact', [ContactMessageController::class, 'show'])->name('contact.show');
Route::post('contact', [ContactMessageController::class, 'store'])->name('contact.store');

Route::get('membership/contact', [ContactMessageController::class, 'showMembership'])->name('membership.contact');
Route::post('membership/contact', [ContactMessageController::class, 'storeMembership'])->name('membership.contact.store');


Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
    });
 
   Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout')->middleware('auth');

   Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('dashboard');

        Route::get('orders', [AdminController::class, 'orders'])->name('orders.index');
        Route::get('orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
        Route::get('users', [AdminController::class, 'users'])->name('users.index');
        Route::get('users/{user}', [AdminController::class, 'showUser'])->name('users.show');
        Route::delete('users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        Route::get('books', [BookController::class, 'index'])->name('books.index');
        Route::get('books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('books', [BookController::class, 'store'])->name('books.store');
        Route::get('books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
        Route::get('books/{book}/files/{type}', [BookController::class, 'file'])->whereIn('type', ['pdf', 'audio'])->name('books.file');

        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::post('messages/{message}/read', [ContactMessageController::class, 'markRead'])->name('messages.read');
    });
});
    
// Categories (admin only) — kept at its original URL
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
});
