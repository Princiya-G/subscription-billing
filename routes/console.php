<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Aggregate previous day's usage daily at 00:10.
Schedule::command('usage:aggregate')
    ->dailyAt('00:10')
    ->withoutOverlapping();

// Generate invoices for due subscriptions daily at 00:15.
Schedule::command('billing:generate-invoices')
    ->dailyAt('00:15')
    ->withoutOverlapping();

// Update overdue invoices daily at 00:20.
Schedule::command('invoices:update-overdue')
    ->dailyAt('00:20')
    ->withoutOverlapping();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
