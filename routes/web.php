<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\DonationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Camp Routes
Route::resource('camps', CampController::class);

// Donor Routes
Route::resource('donors', DonorController::class);

// Donation Routes
Route::resource('donations', DonationController::class);

// Dashboard Route
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
