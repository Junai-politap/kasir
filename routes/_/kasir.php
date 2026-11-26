<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Kasir\DashboardController;

Route::get('/', [DashboardController::class, 'index']);
Route::post('/transaksi', [PenjualanController::class, 'store']);
