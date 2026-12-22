<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BusinessProfileController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicCatalogueController;
use App\Http\Controllers\SubscriptionController;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/c/{catalogue:slug}', [PublicCatalogueController::class, 'show'])->name('public.catalogues.show');
Route::get('/c/{catalogue:slug}/p/{product:slug}', [PublicCatalogueController::class, 'product'])->name('public.products.show');
Route::get('/c/{catalogue:slug}/p/{product:slug}/enquire', [PublicCatalogueController::class, 'enquire'])->name('public.products.enquire');
Route::get('/store/{businessProfile}', [PublicCatalogueController::class, 'storefront'])->name('public.storefronts.show');

Route::get('/dashboard', function (SubscriptionService $subscriptions) {
    return view('dashboard', ['subscription' => $subscriptions->current(auth()->user())]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('catalogues', CatalogueController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');
    Route::patch('products/{product}/images/{image}/primary', [ProductController::class, 'setPrimary'])->name('products.images.primary');
    Route::patch('catalogues/{catalogue}/publish', [CatalogueController::class, 'publish'])->name('catalogues.publish');
    Route::patch('catalogues/{catalogue}/unpublish', [CatalogueController::class, 'unpublish'])->name('catalogues.unpublish');
    Route::get('/business-profile', [BusinessProfileController::class, 'edit'])->name('business-profile.edit');
    Route::patch('/business-profile', [BusinessProfileController::class, 'update'])->name('business-profile.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/subscription', [SubscriptionController::class, 'show'])->name('subscription.show');
});

require __DIR__.'/auth.php';
