<?php

use App\Http\Controllers\Api\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Dashboard API routes
Route::prefix('dashboard')->middleware(['auth'])->group(function () {
    Route::get('/revenue-chart', [DashboardController::class, 'getRevenueChart']);
});
