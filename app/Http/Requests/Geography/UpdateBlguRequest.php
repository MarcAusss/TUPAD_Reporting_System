<?php

namespace App\Http\Requests\Geography;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlguRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('geography.manage') ?? false;
    }

    public function rules(): array
    {
        $blgu = $this->route('blgu');

        return [
            'lgu_id' => [
                'required',
                'integer',
                Rule::exists('lgus', 'id')
                    ->whereNull('deleted_at')
                    ->where('is_active', true),
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('blgus', 'code')
                    ->where(
                        fn ($query) => $query->where(
                            'lgu_id',
                            $this->integer('lgu_id')
                        )
                    )
                    ->ignore($blgu?->id),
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
        ];
    }
}