
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('merchant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('plan_id')
                ->constrained()
                ->restrictOnDelete();

            // Use DATETIME instead of TIMESTAMP
            $table->dateTime('starts_at');

            $table->dateTime('current_period_start');

            $table->dateTime('current_period_end');

            $table->dateTime('ends_at')->nullable();

            $table->boolean('cancel_at_period_end')
                ->default(false);

            $table->enum('status', [
                'active',
                'cancelled',
                'expired',
                'paused'
            ])->default('active');

            $table->timestamps();

            $table->index(
                ['merchant_id', 'status']
            );

            $table->index(
                ['customer_id', 'status']
            );

            $table->index(
                ['status', 'current_period_end']
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
