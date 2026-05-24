<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ResidentController;
use App\Http\Controllers\API\HouseController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\ExpenseController;
use App\Http\Controllers\API\DashboardController;

// Route Public (Tanpa Login)
// Letakkan ini di bagian paling atas atau paling bawah file routes/api.php
Route::get('/unauthorized', function () {
    return response()->json(['message' => 'Unauthenticated / Token tidak valid atau kosong.'], 401);
})->name('login'); // <--- Ini yang dicari oleh Laravel

Route::post('/login', [AuthController::class, 'login']);

// Route Protected (Harus ada Token/Login)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Resident / Warga
    Route::apiResource('residents', ResidentController::class);

    // House / Rumah
    Route::apiResource('houses', HouseController::class);
    Route::post('houses/{id}/assign', [HouseController::class, 'assignResident']);
    Route::post('houses/{id}/empty', [HouseController::class, 'emptyHouse']);

    // Pembayaran & Pengeluaran
    Route::apiResource('payments', PaymentController::class);
    Route::apiResource('expenses', ExpenseController::class);

    // Dashboard Report
    Route::get('dashboard/summary', [DashboardController::class, 'getSummary']);
});
