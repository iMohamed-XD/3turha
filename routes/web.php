<?php

use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerfumeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Middleware\LogRequest;

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/perfumes/search',[PerfumeController::class,'search'])->name('perfume.search');
Route::resource('/perfumes', PerfumeController::class)
    ->middleware('auth')
    ->only(['create', 'store', 'edit', 'update', 'destroy']);

Route::resource('/perfumes', PerfumeController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy']);

Route::middleware('guest')->group( function(){
    Route::get('/register',[RegisterController::class, 'register'])
        ->name('register')->middleware(LogRequest::class);

    Route::post('/register',[RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/login',[LoginController::class, 'login'])
        ->name('login')->middleware(LogRequest::class);

    Route::post('/login',[LoginController::class, 'authenticate'])
        ->name('login.authenticate');
});

Route::get('/bookmarks',[BookmarkController::class,'index'])->name('bookmarks')->middleware('auth');
Route::post('/bookmarks/{perfume}',[BookmarkController::class,'add'])->name('bookmarks.add')->middleware('auth');

Route::delete('/bookmarks/{perfume}',[BookmarkController::class,'remove'])->name('bookmarks.remove')->middleware('auth');

Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard')->middleware('auth');

Route::post('/logout',[LoginController::class, 'logout'])
->name('logout');

Route::put('/profile',[ProfileController::class,'update'])->name('profile.update')->middleware('auth');

Route::post('/perfumes/{perfume}/buy',[BuyerController::class,'store'])->name('buyer.store')->middleware('auth');

Route::delete('/dashboard/{buyer}',[BuyerController::class,'destroy'])->name('buyer.destroy')->middleware('auth');
