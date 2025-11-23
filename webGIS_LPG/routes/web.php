<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;

Route::get('/', [MapController::class, 'index']);
Route::get('/pangkalan.json', [MapController::class, 'data']);
