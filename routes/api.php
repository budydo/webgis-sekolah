<?php

use App\Http\Controllers\SchoolApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public API routes
Route::get('/schools', [SchoolApiController::class, 'index'])->name('schools');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
