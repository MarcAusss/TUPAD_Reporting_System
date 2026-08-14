<?php

namespace App\Http\Requests\Geography;

use App\Models\District;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLguRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('geography.manage') ?? false;
    }

    public function rules(): array
    {
        $lgu = $this->route('lgu');

        return [
            'province_id' => [
                'required',
                'integer',
                Rule::exists('provinces', 'id')
                    ->whereNull('deleted_at')
                    ->where('is_active', true),
            ],

            'district_id' => [
                'nullable',
                'integer',
                Rule::exists('districts', 'id')
                    ->whereNull('deleted_at')
                    ->where('is_active', true),
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('lgus', 'code')
                    ->where(
                        fn($query) => $query->where(
                            'province_id',
                            $this->integer('province_id')
                        )
                    )
                    ->ignore($lgu?->id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->filled('district_id')) {
                return;
            }

            $valid = District::query()
                ->whereKey($this->integer('district_id'))
                ->where('province_id', $this->integer('province_id'))
                ->exists();

            if (! $valid) {
                $validator->errors()->add(
                    'district_id',
                    'The selected district does not belong to the selected province.'
                );
            }
        });
    }
}
