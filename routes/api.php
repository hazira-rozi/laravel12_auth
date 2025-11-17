<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\UserApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Semua route di file ini otomatis berada dalam prefix "/api"
| contoh: route('users') = http://localhost/api/users
|
| File ini tidak memakai session (tanpa middleware web),
| sehingga cocok untuk aplikasi mobile, SPA, atau Postman.
|
*/

/*
|--------------------------------------------------------------------------
| Route Public (Tanpa Login)
|--------------------------------------------------------------------------
*/

Route::get('/status', function () {
    return response()->json([
        'status' => 'API Laravel 12 berjalan dengan baik',
        'version' => '1.0',
    ]);
});

// Contoh register & login API (opsional)
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Route Protected (Wajib Autentikasi Token)
|--------------------------------------------------------------------------
|
| Untuk mengaktifkan bagian ini, Anda bisa menggunakan Laravel Sanctum.
| Jika nanti ingin dipakai dalam project siswa, saya bisa buatkan.
|
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/profile', [UserApiController::class, 'profile']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

});
