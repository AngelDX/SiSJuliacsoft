<?php

use App\Http\Controllers\PlateDetectRest;
use App\Http\Controllers\SensorQAIRest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('/plates',PlateDetectRest::class);
Route::resource('/sensors',SensorQAIRest::class);
