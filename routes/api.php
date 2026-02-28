<?php

use App\Http\Controllers\CarInventoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/car',[CarInventoryController::class,'getCars']);
Route::get('/car/{id}',[CarInventoryController::class,'getDetails']);

Route::get('/brand',[CarInventoryController::class,'getBrand']);
Route::get('/brand/{brand}',[CarInventoryController::class,'getBrandDetail']);

Route::get('/filterCars',[CarInventoryController::class,'filterCars']);