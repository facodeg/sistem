<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
|
| CATATAN: Route API legacy "sikontras" dinonaktifkan karena controllernya
| (App\Http\Controllers\Api\SikontrasMenuController,
|  App\Http\Controllers\Api\SikontrasLaporanController,
|  App\Http\Controllers\Auth\Api\ClientLoginController) tidak ada di codebase
| dan menyebabkan error pada route:list / routing. Aktifkan kembali bila
| controller terkait sudah tersedia.
|
*/

// use App\Http\Controllers\Api\SikontrasMenuController;
// use App\Http\Controllers\Api\SikontrasLaporanController;
// use App\Http\Controllers\Auth\Api\ClientLoginController;

// Route::controller(ClientLoginController::class)->group(function () {
//     Route::post('v1/login/auth', 'login');
//     Route::post('v1/login/register', 'created');
//     Route::post('v1/login/logout', 'logout');
//     Route::post('v1/login/refresh', 'refresh');
//     Route::post('v1/login/me', 'me');
// });

// Route::middleware('auth:clients')->group(function () {
//     Route::controller(SikontrasMenuController::class)->group(function () {
//         Route::get('v1/sikontras/category', 'category');
//         Route::get('v1/sikontras/jenis', 'jenis');
//         Route::post('v1/sikontras/kirim', 'created');
//         Route::get('v1/sikontras/activity/{id}', 'activity');
//     });
//     Route::controller(SikontrasLaporanController::class)->group(function () {
//         Route::get('v1/sikontras/info', 'info');
//     });
// });
