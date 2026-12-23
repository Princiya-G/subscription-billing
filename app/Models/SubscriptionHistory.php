<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionHistory extends Model
{
    protected $fillable = [
        'subscription_id',
        'from_plan_id',
        'to_plan_id',
        'change_type',
        'effective_at',
        'proration_amount',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'effective_at' => 'datetime',
            'proration_amount' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function fromPlan(): BelongsTo
    {
        return $this->belongsTo(
            Plan::class,
            'from_plan_id'
        );
    }

    public function toPlan(): BelongsTo
    {
        return $this->belongsTo(
            Plan::class,
            'to_plan_id'
        );
    }
}
