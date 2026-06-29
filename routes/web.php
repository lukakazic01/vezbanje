<?php

use App\Http\Controllers\OceneController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OceneController::class, 'index']);
Route::get('/dodaj-ocenu', [OceneController::class, 'createOcena'])->name('createOcena');
Route::post('/store-ocena', [OceneController::class, 'storeOcena'])->name('storeOcena');

