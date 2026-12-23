<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {

            // Original plan reference (kept without FK so history survives deletion).
            $table->unsignedBigInteger('plan_id')
                ->nullable()
                ->after('invoice_id');

            // Plan pricing snapshot at invoice generation time.
            $table->string('plan_name', 255)->nullable();

            $table->decimal('plan_base_price', 12, 2)
                ->nullable();

            $table->unsignedBigInteger('included_usage_units')
                ->nullable();

            $table->decimal('overage_rate_per_unit', 12, 4)
                ->nullable();

            // Usage details used for this billing segment.
            $table->decimal('actual_usage_units', 18, 4)
                ->nullable();

            $table->decimal('included_units_applied', 18, 4)
                ->nullable();

            $table->index('plan_id');
        });
    }

    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {

            $table->dropIndex(['plan_id']);

            $table->dropColumn([
                'plan_id',
                'plan_name',
                'plan_base_price',
                'included_usage_units',
                'overage_rate_per_unit',
                'actual_usage_units',
                'included_units_applied',
            ]);
        });
    }
};
