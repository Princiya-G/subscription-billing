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
        Schema::create('subscription_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subscription_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('from_plan_id')
                ->nullable()
                ->constrained('plans')
                ->nullOnDelete();

            $table->foreignId('to_plan_id')
                ->constrained('plans')
                ->restrictOnDelete();

            $table->enum('change_type', [
                'initial',
                'upgrade',
                'downgrade',
                'change'
            ]);

            $table->timestamp('effective_at');

            $table->decimal(
                'proration_amount',
                12,
                2
            )->default(0);

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->index(
                ['subscription_id', 'effective_at'],
                'subscription_history_effective_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_histories');
    }
};
