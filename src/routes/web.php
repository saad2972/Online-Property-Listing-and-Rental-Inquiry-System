<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\InquiryController as UserInquiryController;
use App\Http\Controllers\User\WishlistController as UserWishlistController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/properties', [HomeController::class, 'properties'])->name('properties.index');
Route::get('/properties/{property}', [HomeController::class, 'show'])->name('properties.show');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/blogs', function () {
    return view('blogs.index');
})->name('blogs');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::post('/properties/{property}/inquire', [UserInquiryController::class, 'store'])->name('inquiries.store');
    Route::resource('wishlist', UserWishlistController::class)->only(['index', 'store', 'destroy']);
    Route::get('/my-inquiries', [UserInquiryController::class, 'index'])->name('my-inquiries.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('properties', App\Http\Controllers\Admin\PropertyController::class);
    Route::resource('inquiries', App\Http\Controllers\Admin\InquiryController::class)->only(['index', 'show', 'update']);
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
});

require __DIR__.'/auth.php';
