<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('/login', 'App\Http\Controllers\Api\LoginController@login');
Route::post('/register', 'App\Http\Controllers\Api\RegisterController@NewUserRegistration');
Route::post('/otp-verify', 'App\Http\Controllers\Api\RegisterController@check_otp');
Route::post('/resend-otp', 'App\Http\Controllers\Api\RegisterController@resend_otp');

// Forgot password.......
Route::post('/password-reset', 'App\Http\Controllers\Api\RegisterController@password_reset');
Route::post('/forgot-otp-verify', 'App\Http\Controllers\Api\RegisterController@check_reset_otp');
Route::post('/reset-password', 'App\Http\Controllers\Api\RegisterController@password_change');

Route::get('/test_otp', 'App\Http\Controllers\Api\RegisterController@checkOtp');
