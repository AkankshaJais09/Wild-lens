<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Wild Lens — Web Routes
|--------------------------------------------------------------------------
| Simple Route::view mappings for all pages.
| Each route points directly to its Blade template.
|--------------------------------------------------------------------------
*/

Route::view('/',          'pages.home')->name('home');
Route::view('/tour',      'pages.virtual-tour')->name('tour');
Route::view('/animal',    'pages.animal-detail')->name('animal');
Route::view('/habitats',  'pages.habitats')->name('habitats');
Route::view('/auth',      'pages.auth')->name('auth');
Route::view('/dashboard', 'pages.dashboard')->name('dashboard');
