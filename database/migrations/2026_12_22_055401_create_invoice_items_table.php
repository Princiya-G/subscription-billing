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
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('description', 255);

            $table->enum('item_type', [
                'base_fee',
                'overage',
                'proration',
                'adjustment'
            ]);

            $table->decimal('quantity', 18, 4)
                ->default(1);

            $table->decimal('unit_price', 12, 4)
                ->default(0);

            $table->decimal('amount', 12, 2)
                ->default(0);

            $table->timestamps();

            $table->index(
                ['invoice_id', 'item_type']
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
