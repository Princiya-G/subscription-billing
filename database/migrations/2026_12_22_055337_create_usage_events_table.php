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
        Schema::create('usage_events', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('merchant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedBigInteger('quantity')
                ->default(1);

            $table->string('event_type', 100);

            $table->string('idempotency_key', 100);

            $table->date('usage_date');

            $table->timestamp('occurred_at');

            $table->json('metadata')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->unique(
                ['customer_id', 'idempotency_key'],
                'usage_customer_idempotency_unique'
            );

            $table->index(
                ['merchant_id', 'usage_date', 'customer_id'],
                'usage_merchant_date_customer_index'
            );

            $table->index(
                ['customer_id', 'usage_date'],
                'usage_customer_date_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usage_events');
    }
};
