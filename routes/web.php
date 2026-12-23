<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardPageController;
use App\Http\Controllers\CustomerPageController;
use App\Http\Controllers\PlanPageController;
use App\Http\Controllers\InvoicePageController;
use App\Http\Controllers\SubscriptionPageController;
use App\Http\Controllers\InvoicePdfController;
use App\Http\Controllers\AdminMerchantController;
use App\Http\Controllers\DailyUsagePageController;
use App\Http\Controllers\UsagePageController;

Route::get('/', function () {
    return redirect('/dashboard/1');
});

Route::get('/dashboard/{merchant}', [
    DashboardPageController::class,
    'index'
])->name('dashboard.index');

Route::get('/dashboard/{merchant}/customers', [
    CustomerPageController::class,
    'index'
])->name('dashboard.customers.index');

Route::get('/dashboard/{merchant}/plans', [
    PlanPageController::class,
    'index'
])->name('dashboard.plans.index');

Route::get('/dashboard/{merchant}/subscriptions', [
    SubscriptionPageController::class,
    'index'
])->name('dashboard.subscriptions.index');

Route::get('/dashboard/{merchant}/invoices',
    [InvoicePageController::class, 'index']
)->name('dashboard.invoices.index');

Route::get(
    '/dashboard/{merchant}/invoices/{invoice}/pdf',
    [InvoicePdfController::class, 'download']
)->name('dashboard.invoices.pdf');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('merchants', AdminMerchantController::class);

});

Route::get('/dashboard/{merchant}/daily-usage', [
    DailyUsagePageController::class,
    'index'
])->name('dashboard.daily-usage.index');

Route::get('/dashboard/{merchant}/usage', [
    UsagePageController::class,
    'index'
])->name('dashboard.usage.index');

