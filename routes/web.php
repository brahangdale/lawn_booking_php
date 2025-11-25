<?php

use App\Http\Controllers\bookings\HomeController;
use App\Http\Controllers\bookings\LawnBookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index']);
Route::get('/up_comming', [HomeController::class, 'up_comming']);
Route::get('/past_booking', [HomeController::class, 'past_booking']);
Route::get('/notification', [HomeController::class, 'notification']);

Route::get('/lawn_booking', [LawnBookingController::class, 'lawn_booking']);
Route::post('/lawn_booking', [LawnBookingController::class, 'store']);
Route::get('/lawn_booking/delete/{id}', [LawnBookingController::class, 'delete'])->name('lawn_booking.delete');
