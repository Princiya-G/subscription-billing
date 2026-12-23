<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsageEvent extends Model
{
    // Usage events are immutable records.
    // This table does not have updated_at.
    public const UPDATED_AT = null;

    protected $fillable = [
        'merchant_id',
        'customer_id',
        'quantity',
        'event_type',
        'idempotency_key',
        'usage_date',
        'occurred_at',
        'metadata',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'usage_date' => 'date',
            'occurred_at' => 'datetime',
            'created_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
