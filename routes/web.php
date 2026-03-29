<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KegiatanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'home');

Route::get('/kegiatan', [KegiatanController::class, 'index']);

Route::view('/galeri', 'galeri');