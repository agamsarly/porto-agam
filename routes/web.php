<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;



Route::get('/', [DashboardController::class, 'dashboard']);
Route::get('/projectmikrotik', [DashboardController::class, 'mikrotik']);
Route::get('/projectrouting', [DashboardController::class, 'routing']);

