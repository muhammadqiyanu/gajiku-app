<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Fungsi pembungkus semua endpoint API
$apiRoutes = function () {
    Route::get('/health', fn() => response()->json(['status' => 'ok']));
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', fn(Request $request) => response()->json($request->user()));
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/categories', [CategoryController::class, 'index']);
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        Route::get('/transactions', [TransactionController::class, 'index']);
        Route::post('/transactions', [TransactionController::class, 'store']);
        Route::put('/transactions/{id}', [TransactionController::class, 'update']);
        Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);

        Route::get('/summary', [TransactionController::class, 'summary']);
    });
};

// Daftarkan DUA-DUANYA (dengan prefix /api dan tanpa prefix /api) agar 100% tertangkap!
Route::prefix('api')->group($apiRoutes);
Route::group([], $apiRoutes);