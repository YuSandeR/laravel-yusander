<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Cache\RateLimiting\Limit;
use App\Http\Controllers\NewController;
use App\Http\Controllers\AController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello';
});

Route::get('/hello/world', function () {
    return 'Hello World';
});

Route::get('/products', function () {
    return 'This is my products page!';
});

Route::get('/cart', function () {
    return 'This is my cart page!';
});

Route::get('/checkout', function () {
    return 'This is my checkout page!';
});

Route::get('/abc', [NewController::class,'idx']);

Route::get('/bcd', [AController::class,'idex']);
// Route::get('/users/{user}', function (User $user) {
//     return 'Hello ' . $user;
// });

// Route::middleware(['throttle:10,1'])->group(function () {
//     Route::get('/data', function () {
//         return 'you are not rate limited';
//     });
// });