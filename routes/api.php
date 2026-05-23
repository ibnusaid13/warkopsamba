<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\MenuApiController;
use Illuminate\Support\Facades\Route;

// ============================================================
// PUBLIC API ROUTES — Tidak memerlukan autentikasi
// ============================================================
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login',    [AuthApiController::class, 'login']);

Route::get('/menus',    [MenuApiController::class, 'index']);
Route::get('/galleries',[GalleryApiController::class, 'index']);
Route::post('/contact', [ContactApiController::class, 'store']);

// ============================================================
// PROTECTED API ROUTES — Memerlukan token Sanctum
// ============================================================
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/user',    [AuthApiController::class, 'user']);

    // Menu CRUD
    Route::post('/menus',         [MenuApiController::class, 'store']);
    Route::put('/menus/{menu}',   [MenuApiController::class, 'update']);
    Route::delete('/menus/{menu}',[MenuApiController::class, 'destroy']);

    // Gallery CRUD
    Route::post('/galleries',            [GalleryApiController::class, 'store']);
    Route::delete('/galleries/{gallery}',[GalleryApiController::class, 'destroy']);
});