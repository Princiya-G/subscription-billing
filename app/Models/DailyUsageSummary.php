<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyUsageSummary extends Model
{
    protected $fillable = [
        'merchant_id',
        'customer_id',
        'usage_date',
        'total_usage',
        'total_events',
    ];

    protected function casts(): array
    {
        return [
            'usage_date' => 'date',
            'total_usage' => 'integer',
            'total_events' => 'integer',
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
