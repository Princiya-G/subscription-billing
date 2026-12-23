<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('merchant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('subscription_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('invoice_number', 50);

            $table->date('billing_period_start');

            $table->date('billing_period_end');

            $table->decimal('base_amount', 12, 2)
                ->default(0);

            $table->decimal('overage_amount', 12, 2)
                ->default(0);

            $table->decimal('proration_amount', 12, 2)
                ->default(0);

            $table->decimal('subtotal', 12, 2)
                ->default(0);

            $table->decimal('tax_amount', 12, 2)
                ->default(0);

            $table->decimal('total_amount', 12, 2)
                ->default(0);

            $table->char('currency', 3)->default('INR');

            $table->enum('status', [
                'draft',
                'issued',
                'paid',
                'overdue',
                'cancelled'
            ])->default('draft');

            $table->timestamp('issued_at')->nullable();

            $table->timestamp('due_at')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['merchant_id', 'invoice_number'],
                'invoice_merchant_number_unique'
            );

            $table->unique(
                ['subscription_id', 'billing_period_start', 'billing_period_end'],
                'invoice_subscription_period_unique'
            );

            $table->index(
                ['merchant_id', 'status']
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
