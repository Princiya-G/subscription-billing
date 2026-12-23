<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'merchant_id' => [
                'required',
                'integer',
                'exists:merchants,id'
            ],

            'name' => [
                'required',
                'string',
                'max:150'
            ],

            'base_price' => [
                'required',
                'numeric',
                'min:0'
            ],

            'billing_cycle' => [
                'required',
                'in:monthly,yearly'
            ],

            'included_usage_units' => [
                'required',
                'integer',
                'min:0'
            ],

            'overage_rate_per_unit' => [
                'required',
                'numeric',
                'min:0'
            ],

            'status' => [
                'sometimes',
                'in:active,inactive'
            ],
        ];
    }
}
