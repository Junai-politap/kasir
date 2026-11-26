<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/admin')->group(function () {
    include '_/admin.php';
});

Route::prefix('kasir')->group(function () {
    include '_/kasir.php';
});
