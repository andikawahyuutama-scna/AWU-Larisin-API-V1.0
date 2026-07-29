<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\InventoryController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function(){
    Route::apiResource('categories', CategoryController::class);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::apiResource('suppliers', SupplierController::class);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::apiResource('Inventories', InventoryController::class);
});
