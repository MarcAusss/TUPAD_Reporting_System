<?php

namespace App\Http\Requests\Geography;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('geography.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'province_id' => [
                'required',
                'integer',
                Rule::exists('provinces', 'id')
                    ->whereNull('deleted_at')
                    ->where('is_active', true),
            ],

            'code' => [
                'required',
                'string',
                'max:50',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('districts', 'code')
                    ->where(
                        fn($query) => $query->where(
                            'province_id',
                            $this->integer('province_id')
                        )
                    ),
            ],
        ];
    }
}
