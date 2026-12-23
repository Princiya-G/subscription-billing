<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'plan_id',
        'description',
        'item_type',
        'quantity',
        'unit_price',
        'amount',

        // Pricing snapshot
        'plan_name',
        'plan_base_price',
        'included_usage_units',
        'overage_rate_per_unit',
        'actual_usage_units',
        'included_units_applied',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'unit_price' => 'decimal:4',
            'amount' => 'decimal:2',

            'plan_base_price' => 'decimal:2',
            'included_usage_units' => 'integer',
            'overage_rate_per_unit' => 'decimal:4',
            'actual_usage_units' => 'decimal:4',
            'included_units_applied' => 'decimal:4',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
