<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\MerchantController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\UsageController;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'Subscription Billing API is running successfully',
        'version' => '1.0.0',
    ]);
});

Route::post('/usage', [UsageController::class, 'store'])
    ->middleware('throttle:usage');

Route::apiResource('merchants', MerchantController::class);

Route::apiResource('customers', CustomerController::class)
    ->names('customers');

Route::apiResource('plans', PlanController::class);

Route::apiResource('subscriptions', SubscriptionController::class)
    ->only(['index', 'store', 'show']);

Route::put(
    '/subscriptions/{subscription}/change-plan',
    [SubscriptionController::class, 'changePlan']
)->name('subscriptions.change-plan');

Route::post(
    '/subscriptions/{subscription}/cancel',
    [SubscriptionController::class, 'cancel']
)->name('subscriptions.cancel');

Route::post(
    '/subscriptions/{subscription}/reactivate',
    [SubscriptionController::class, 'reactivate']
)->name('subscriptions.reactivate');

Route::get(
    '/merchants/{merchant}/dashboard',
    [DashboardController::class, 'index']
);

Route::get('/invoices', [InvoiceController::class, 'index'])
    ->name('invoices.index');

Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
    ->name('invoices.show');

Route::get(
    '/invoices/{invoice}/payments',
    [PaymentController::class, 'index']
)->name('invoices.payments.index');

Route::post(
    '/invoices/{invoice}/payments',
    [PaymentController::class, 'store']
)->name('invoices.payments.store');
