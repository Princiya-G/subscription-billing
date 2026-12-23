<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUsageRequest extends FormRequest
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
                'exists:merchants,id',
            ],

            'customer_id' => [
                'required',
                'integer',
                Rule::exists('customers', 'id')
                    ->where('merchant_id', $this->input('merchant_id')),
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'event_type' => [
                'required',
                'string',
                'max:100',
            ],

            'occurred_at' => [
                'required',
                'date',
            ],

            'metadata' => [
                'nullable',
                'array',
            ],
        ];
    }
}
