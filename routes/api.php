<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Add a simple API endpoint
Route::get('/test-data', function () {
    return response()->json([
        'message' => 'Hello from Laravel API!',
        'data' => [
            'framework' => 'Laravel',
            'version' => app()->version(),
            'frontend' => 'Vue.js',
            'features' => ['Authentication', 'API', 'Blade Templates']
        ]
    ]);
});