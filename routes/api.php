<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('login', [AuthController::class,'login']);

Route::middleware(['auth:api','UserRole:admin'])->group(function(){
    Route::resource('management/user', UserManagementController::class);
    Route::post('logout', [AuthController::class,'logout']);

});

