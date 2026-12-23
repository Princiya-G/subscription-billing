<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'merchant_id' => $this->merchant_id,
            'customer_id' => $this->customer_id,
            'plan_id' => $this->plan_id,
            'starts_at' => $this->starts_at,
            'current_period_start' => $this->current_period_start,
            'current_period_end' => $this->current_period_end,
            'ends_at' => $this->ends_at,
            'cancel_at_period_end' => $this->cancel_at_period_end,
            'status' => $this->status,
        ];
    }
}
