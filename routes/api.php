<?php

use Illuminate\Support\Facades\Route;

// Simple API placeholder
Route::get('/ping', function () {
    return response()->json(['message' => 'pong']);
});
