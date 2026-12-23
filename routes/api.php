<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\MerchantController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\DashboardController;

use App\Http\Controllers\Api\UsageController;

Route::post('/usage', [UsageController::class, 'store'])
    ->middleware('throttle:usage');

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Subscription Billing API is running successfully',
        'version' => '1.0.0',
    ]);
});

Route::get(
    '/merchants/{merchant}/dashboard',
    [DashboardController::class, 'index']
);

Route::apiResource('merchants', MerchantController::class);

Route::apiResource('customers', CustomerController::class);

Route::apiResource('plans', PlanController::class);

Route::apiResource('subscriptions', SubscriptionController::class)
    ->only(['index', 'store', 'show']);
