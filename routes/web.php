<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityController as C;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [C::class, 'home'])->name('home');
Route::view('/about', 'about')->name('about');

Route::get('/artisans', [C::class, 'artisanIndex'])->name('artisans.index');
Route::get('/artisans/{id}', [C::class, 'artisanShow'])->whereNumber('id')->name('artisans.show');

Route::get('/market', [ListingController::class, 'index'])->name('market.index');
Route::get('/market/{id}', [ListingController::class, 'show'])->whereNumber('id')->name('market.show');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');

    Route::view('/signup', 'auth.register')->name('register');
    Route::post('/signup', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');

    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');

    Route::get('/reset-password/{token}', fn ($token) => view('auth.reset-password', [
        'token' => $token,
        'email' => request('email'),
    ]))->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/market/new', [ListingController::class, 'create'])->name('market.create');
    Route::post('/market', [ListingController::class, 'store'])->name('market.store');
    Route::delete('/listings/{id}', [ListingController::class, 'destroy'])->whereNumber('id')->name('listings.destroy');
    Route::post('/market/{id}/enquiries', [C::class, 'enquire'])->whereNumber('id')->middleware('throttle:10,1')->name('enquiries.store');
    Route::patch('/enquiries/{id}', [C::class, 'reply'])->whereNumber('id')->name('enquiries.reply');

    Route::get('/request', [C::class, 'requestForm'])->name('request.create');
    Route::post('/request', [C::class, 'requestStore'])->middleware('throttle:10,1')->name('request.store');
    Route::get('/requests/{id}/image', [C::class, 'photo'])->whereNumber('id')->name('requests.image');
    Route::patch('/requests/{id}/claim', [C::class, 'claim'])->whereNumber('id')->name('requests.claim');
    Route::delete('/requests/{id}', [C::class, 'requestDestroy'])->whereNumber('id')->name('requests.destroy');
    Route::patch('/requests/{id}', [C::class, 'requestUpdate'])->whereNumber('id')->name('requests.update');

    Route::get('/dashboard', [C::class, 'dashboard'])->name('dashboard');
    Route::patch('/profile', [C::class, 'profileUpdate'])->name('profile.update');

    Route::get('/admin', [C::class, 'adminDashboard'])->name('admin.index');
    Route::patch('/admin/listings/{id}', [C::class, 'toggleListingStatus'])->whereNumber('id')->name('admin.listings.toggle');
});
