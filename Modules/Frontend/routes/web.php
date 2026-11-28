<?php

use Illuminate\Support\Facades\Route;
use Modules\Frontend\Http\Controllers\BlogController;
use Modules\Frontend\Http\Controllers\ContactUsController;
use Modules\Frontend\Http\Controllers\HomeController;
use Modules\Frontend\Http\Controllers\LegalDocumentController;
use Modules\Frontend\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::name('frontend.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/watches', [ProductController::class, 'index'])->name('products.index');
    Route::get('/watches/{slug}', [ProductController::class, 'show'])->name('products.show');

    Route::get('/legal/{slug?}', [LegalDocumentController::class, 'show'])->name('legal.details');

    Route::controller(ContactUsController::class)->name('contact_us.')->prefix('contact-us')->group(function () {
        Route::get('/', 'index')->name('index');
        // Rate limited: 5 enquiries per minute per IP
        Route::post('store', 'store')->middleware('throttle:5,1')->name('store');
    });

    Route::controller(BlogController::class)->name('blogs.')->prefix('blogs')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{slug}', 'show')->name('show');
    });
});
