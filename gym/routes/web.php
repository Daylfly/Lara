<?php

use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProductCardController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/product-cards');
    Route::resource('/product-cards', ProductCardController::class)->except(['show']);
    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
    Route::put('/promotions/{promotion}', [PromotionController::class, 'update'])->name('promotions.update');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::resource('/reviews', ReviewController::class)->except(['show']);
});
