<?php

namespace App\Http\Requests\Office;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfficeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('offices.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('offices', 'code'),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'short_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'office_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'address' => [
                'nullable',
                'string',
                'max:500',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Office code is required.',
            'code.regex' => 'Office code may only contain letters, numbers, periods, underscores, and hyphens.',
            'code.unique' => 'This office code is already in use.',
            'name.required' => 'Office name is required.',
        ];
    }
}
