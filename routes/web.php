<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ChatController;

Route::get('/', function () {
    return view('app');
});

// API Routes
Route::post('/api/parse-chat', [ChatController::class, 'parse']);
