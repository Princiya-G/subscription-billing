<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'merchant_id' => $this->merchant_id,
            'name' => $this->name,
            'base_price' => $this->base_price,
            'billing_cycle' => $this->billing_cycle,
            'included_usage_units' => $this->included_usage_units,
            'overage_rate_per_unit' => $this->overage_rate_per_unit,
            'status' => $this->status,
        ];
    }
}
