<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubscriptionRequest extends FormRequest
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

            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')
                    ->where('merchant_id', $this->merchant_id)
                    ->where('status', 'active')
            ],

            'plan_id' => [
                'required',
                'integer',
                Rule::exists('plans', 'id')
                    ->where('merchant_id', $this->merchant_id)
                    ->where('status', 'active')
            ],

            'starts_at' => [
                'required',
                'date'
            ],

            'current_period_start' => [
                'required',
                'date'
            ],

            'current_period_end' => [
                'required',
                'date',
                'after:current_period_start'
            ],
        ];
    }
}
