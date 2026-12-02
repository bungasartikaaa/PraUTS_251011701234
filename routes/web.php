<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::view('/', 'home')->name('home');

Route::view('/profile', 'profile')->name('profile');

Route::get('/menus', [MenuController::class, 'index'])
    ->name('menus.index');

Route::get('/menus/{menu}', [MenuController::class, 'show'])
    ->name('menus.show');

Route::view('/contact', 'contact')->name('contact');