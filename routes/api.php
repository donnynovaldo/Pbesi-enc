<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\MatchScheduleController;
use App\Http\Controllers\StandingController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\StoreItemController;
use App\Http\Controllers\HeroBannerController;
use App\Http\Controllers\GameTitleController;

// ==========================================
// 🔓 RUTE PUBLIK (BISA DIAKSES PENGUNJUNG WEB)
// ==========================================
Route::post('/login', [AuthController::class, 'login']);

Route::get('/hero', [HeroBannerController::class, 'index']);
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);
Route::get('/players', [PlayerController::class, 'index']);
Route::get('/players/{id}', [PlayerController::class, 'show']);
Route::get('/matches', [MatchScheduleController::class, 'index']);
Route::get('/matches/{id}', [MatchScheduleController::class, 'show']);
Route::get('/standings', [StandingController::class, 'index']);
Route::get('/partners', [PartnerController::class, 'index']);
Route::get('/store', [StoreItemController::class, 'index']);
Route::get('/games', [GameTitleController::class, 'index']);


// ==========================================
// 🔒 RUTE TERLINDUNGI (WAJIB LOGIN / TOKEN)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // --- RUTE HERO BANNER ---
    Route::put('/hero', [HeroBannerController::class, 'update']);

    // --- RUTE NEWS ---
    Route::post('/news', [NewsController::class, 'store']);
    Route::put('/news/{id}', [NewsController::class, 'update']);
    Route::delete('/news/{id}', [NewsController::class, 'destroy']);

    // --- RUTE PLAYERS ---
    Route::post('/players', [PlayerController::class, 'store']);
    Route::put('/players/{id}', [PlayerController::class, 'update']);
    Route::delete('/players/{id}', [PlayerController::class, 'destroy']);

    // --- RUTE MATCH SCHEDULE ---
    Route::post('/matches', [MatchScheduleController::class, 'store']);
    Route::put('/matches/{id}', [MatchScheduleController::class, 'update']);
    Route::delete('/matches/{id}', [MatchScheduleController::class, 'destroy']);

    // --- RUTE STANDINGS ---
    Route::post('/standings', [StandingController::class, 'store']);
    Route::put('/standings/{id}', [StandingController::class, 'update']);
    Route::delete('/standings/{id}', [StandingController::class, 'destroy']);

    // --- RUTE PARTNERS ---
    Route::post('/partners', [PartnerController::class, 'store']);
    Route::put('/partners/{id}', [PartnerController::class, 'update']);
    Route::delete('/partners/{id}', [PartnerController::class, 'destroy']);

    // --- RUTE STORE ---
    Route::post('/store', [StoreItemController::class, 'store']);
    Route::put('/store/{id}', [StoreItemController::class, 'update']);
    Route::delete('/store/{id}', [StoreItemController::class, 'destroy']);

    // --- RUTE GAME TITLES ---
    Route::post('/games', [GameTitleController::class, 'store']);
    Route::put('/games/{id}', [GameTitleController::class, 'update']);
    Route::delete('/games/{id}', [GameTitleController::class, 'destroy']);
});
