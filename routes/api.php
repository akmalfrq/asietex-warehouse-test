<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::prefix('user')->controller(UserController::class)->middleware('auth:sanctum')->group(function ($route) {
  $route->get('', 'index');
  $route->post('', 'store');
});
