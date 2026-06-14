<?php

use App\Http\Controllers\Api\ChatController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Mengarahkan request POST /api/chat ke ChatController fungsi chat
Route::post('/chat', [ChatController::class, 'chat']);
Route::get('/chat/history', [ChatController::class, 'getHistory']);
Route::get('/chat/last-mood', [ChatController::class, 'getLastMood']);