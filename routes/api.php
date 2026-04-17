<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\GetWeatherController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/create', [AuthenticationController::class, 'store']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/login', [AuthenticationController::class, 'login']);
    Route::post('/logout', [AuthenticationController::class, 'logout']);

});
Route::put('/update/{id}', [AuthenticationController::class, 'update']);
Route::get('/users', [AuthenticationController::class, 'index']);
Route::post('/product/create', [ProductController::class, 'createProduct']);
Route::put('/product/update/{id}', [ProductController::class, 'updateProduct']);
Route::delete('/product/delete/{id}', [ProductController::class, 'delete']);
Route::get('/index', [ProductController::class, 'index']);
Route::get('/all/customers', [CustomerController::class, 'index']);
Route::post('/add/customer', [CustomerController::class, 'addCustomer']);
Route::get('/orders', [OrderController::class, 'orders']);
Route::get('/customer/orders', [OrderController::class, 'orderPerCustomer']);
Route::get('/customer/order/dates', [OrderController::class, 'ordersDate']);
Route::get('/get/weather/city/name', [GetWeatherController::class, 'getWeather']);