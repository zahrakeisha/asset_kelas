<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BarangController;

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// API untuk mengambil data barang
Route::get('/barang', [BarangController::class, 'index']);