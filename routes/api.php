<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::prefix('user')->controller(UserController::class)->middleware('auth:sanctum')->group(function ($route) {
  $route->get('', 'index');
  $route->post('', 'store');
});

Route::prefix('product')->controller(ProductController::class)->middleware('auth:sanctum')->group(function ($route) {
  $route->post('', 'store');
  $route->get('', 'index');
  $route->get('{id}', 'show');
  $route->put('{id}', 'update');
  $route->delete('{id}', 'destroy');
});

Route::prefix('partner')->controller(PartnerController::class)->middleware('auth:sanctum')->group(function ($route) {
  $route->post('', 'store');
  $route->get('', 'index');
  $route->get('{id}', 'show');
  $route->put('{id}', 'update');
  $route->delete('{id}', 'destroy');
});

Route::prefix('inventory')->controller(InventoryController::class)->middleware('auth:sanctum')->group(function ($route) {
  $route->post('', 'store');
  $route->post('adjustment', 'storeAdjustment');
  $route->post('{id}/correction', 'storeCorrection');
  $route->get('', 'index');
  $route->get('recap', 'recap');
  $route->get('{id}', 'show');
  // $route->put('/{id}', 'update');
  // $route->delete('/{id}', 'destroy');
});
