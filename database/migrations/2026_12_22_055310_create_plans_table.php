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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('merchant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name', 150);

            $table->decimal('base_price', 12, 2);

            $table->enum('billing_cycle', [
                'monthly',
                'yearly'
            ]);

            $table->unsignedBigInteger(
                'included_usage_units'
            )->default(0);

            $table->decimal(
                'overage_rate_per_unit',
                12,
                4
            )->default(0);

            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');

            $table->timestamps();

            $table->unique(
                ['merchant_id', 'name'],
                'plans_merchant_name_unique'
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
        Schema::dropIfExists('plans');
    }
};
