<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ListingController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Listing;

Route::get('/', function () {
    return Inertia::render('Landing');
});

Route::get('/browse', function () {
    $listings = Listing::with('user')->latest()->get();
    return Inertia::render('Browse', [
        'listings' => $listings
    ]);
})->name('browse');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ListingController::class, 'index'])->name('dashboard');
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';