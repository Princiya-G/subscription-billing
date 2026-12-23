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

            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                    'email' => $this->customer->email,
                ];
            }),

            'plan' => $this->whenLoaded('plan', function () {
                return [
                    'id' => $this->plan->id,
                    'name' => $this->plan->name,
                    'base_price' => $this->plan->base_price,
                    'billing_cycle' => $this->plan->billing_cycle,
                ];
            }),

            'histories' => $this->whenLoaded('histories', function () {
                return $this->histories->map(function ($history) {
                    return [
                        'id' => $history->id,

                        'from_plan' => $history->fromPlan ? [
                            'id' => $history->fromPlan->id,
                            'name' => $history->fromPlan->name,
                            'base_price' => $history->fromPlan->base_price,
                        ] : null,

                        'to_plan' => $history->toPlan ? [
                            'id' => $history->toPlan->id,
                            'name' => $history->toPlan->name,
                            'base_price' => $history->toPlan->base_price,
                        ] : null,

                        'change_type' => $history->change_type,

                        'effective_at' => $history->effective_at,

                        'changed_at' => $history->created_at,

                        'proration_amount' => $history->proration_amount,

                        'metadata' => $history->metadata,
                    ];
                });
            }),
        ];
    }
}
