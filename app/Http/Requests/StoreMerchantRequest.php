<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMerchantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],

            'slug' => [
                'required',
                'string',
                'max:150',
                'alpha_dash',
                'unique:merchants,slug'
            ],

            'email' => ['nullable', 'email', 'max:255'],

            'phone' => ['nullable', 'string', 'max:20'],

            'currency' => ['nullable', 'string', 'size:3'],

            'status' => [
                'sometimes',
                'in:active,inactive'
            ],
        ];
    }
}
