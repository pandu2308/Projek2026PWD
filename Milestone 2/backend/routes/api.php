<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:auth')->prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('jwt')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
    Route::patch('me', [AuthController::class, 'update']);
    Route::patch('me/password', [AuthController::class, 'changePassword']);

    foreach (['wallets' => WalletController::class, 'categories' => CategoryController::class,
        'transactions' => TransactionController::class, 'budgets' => BudgetController::class] as $path => $controller) {
        Route::get($path, [$controller, 'index']);
        Route::post($path, [$controller, 'store']);
        Route::get($path.'/{id}', [$controller, 'show'])->where('id','[1-9][0-9]{0,17}');
        Route::patch($path.'/{id}', [$controller, 'update'])->where('id','[1-9][0-9]{0,17}');
        Route::delete($path.'/{id}', [$controller, 'destroy'])->where('id','[1-9][0-9]{0,17}');
    }
    Route::get('dashboard', [ReportController::class, 'dashboard']);
    Route::get('reports/monthly', [ReportController::class, 'monthly']);
});
