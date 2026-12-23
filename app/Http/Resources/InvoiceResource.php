<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'merchant_id' => $this->merchant_id,
            'customer_id' => $this->customer_id,
            'subscription_id' => $this->subscription_id,
            'invoice_number' => $this->invoice_number,

            'billing_period_start' => $this->billing_period_start,
            'billing_period_end' => $this->billing_period_end,

            'base_amount' => $this->base_amount,
            'overage_amount' => $this->overage_amount,
            'proration_amount' => $this->proration_amount,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'total_amount' => $this->total_amount,
            'currency' => $this->currency,

            'status' => $this->status,
            'issued_at' => $this->issued_at,
            'due_at' => $this->due_at,
            'paid_at' => $this->paid_at,

            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                    'email' => $this->customer->email,
                ];
            }),

            'subscription' => $this->whenLoaded('subscription', function () {
                return [
                    'id' => $this->subscription->id,
                    'status' => $this->subscription->status,
                ];
            }),

            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'plan_id' => $item->plan_id,
                        'description' => $item->description,
                        'item_type' => $item->item_type,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'amount' => $item->amount,

                        // Pricing snapshot
                        'plan_name' => $item->plan_name,
                        'plan_base_price' => $item->plan_base_price,
                        'included_usage_units' => $item->included_usage_units,
                        'overage_rate_per_unit' => $item->overage_rate_per_unit,
                        'actual_usage_units' => $item->actual_usage_units,
                        'included_units_applied' => $item->included_units_applied,
                    ];
                });
            }),

            'created_at' => $this->created_at,
        ];
    }
}
