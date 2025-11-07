<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

Route::apiResource('/books', BookController::class)->only(['index', 'show']);
Route::apiResource('/categories', CategoryController::class)->only(['index', 'show']);
Route::apiResource('/feedbacks', FeedbackController::class)->only(['store']);

Route::middleware(['auth:api'])->group(function () {
    Route::apiResource('/carts', CartController::class)->only(['store', 'show', 'destroy']);
    Route::get('/my-carts', [CartController::class, 'myCarts']);
    Route::post('my-carts/{id}', [CartController::class, 'checkout']);
    
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::get('/my-transactions', [TransactionController::class, 'myTransactions']);
    
    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('/users', UserController::class)->only(['index', 'destroy']);
        Route::apiResource('/books', BookController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/categories', CategoryController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/feedbacks', FeedbackController::class)->only(['index', 'show', 'destroy']);

        Route::apiResource('/carts', CartController::class)->only(['index', 'show']);
        Route::apiResource('/transactions', TransactionController::class)->only(['index', 'show', 'destroy']);
    });
});