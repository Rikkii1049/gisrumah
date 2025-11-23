<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Giscontroller;
// use App\Http\Controllers\RestoDataController;

// Route::get('/', function () {
//     return view('home');
// });

// Route::get('/api/restos', [RestoController::class, 'getAllRestos']);

// // homepage
// Route::get('/home', [Giscontroller::class, 'homepage'])->name('home');

// // login page
// Route::get('/login', [Giscontroller::class, 'login'])->name('login');

// // login process
// Route::post('/login', [Giscontroller::class, 'loginPost'])->name('login.post');

// Route::middleware(['checkLogin'])->group(function() {
//     Route::get('/admin', [Giscontroller::class, 'adminpage'])->name('admin');
// });

// // admin page
// Route::get('/admin', [Giscontroller::class, 'adminpage'])->name('admin');

// Route::resource('resto', RestoDataController::class);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Giscontroller;
use App\Http\Controllers\RestoDataController;

Route::get('/', function () {
    return view('home');
});

// REST API endpoint for Leaflet
Route::get('/api/restos', [RestoDataController::class, 'getAllRestos']);

// Homepage
Route::get('/home', [Giscontroller::class, 'homepage'])->name('home');

// Login
Route::get('/login', [Giscontroller::class, 'login'])->name('login');
Route::post('/login', [Giscontroller::class, 'loginPost'])->name('login.post');

Route::get('/admin', [Giscontroller::class, 'adminpage'])->name('admin');

// RESTO resource CRUD
Route::resource('resto', RestoDataController::class);

Route::get('/logout', [Giscontroller::class, 'logout'])->name('logout');
