<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
Route::middleware('throttle:10,1')->group(function(){Route::post('register',[ApiController::class,'register']);Route::post('login',[ApiController::class,'login']);});
Route::middleware('throttle:60,1')->group(function(){Route::post('logout',[ApiController::class,'logout']);Route::apiResource('posts',ApiController::class);});
