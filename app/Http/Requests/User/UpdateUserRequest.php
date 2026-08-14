<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser
            ? $this->user()?->can('update', $targetUser) ?? false
            : false;
    }

    public function rules(): array
    {
        $targetUser = $this->route('user');

        return [
            'office_id' => [
                'required',
                'integer',
                Rule::exists('offices', 'id')
                    ->whereNull('deleted_at')
                    ->where('is_active', true),
            ],

            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')
                    ->where('is_active', true),
            ],

            'province_id' => [
                'nullable',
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

            'lgu_id' => [
                'nullable',
                'integer',
                Rule::exists('lgus', 'id')
                    ->whereNull('deleted_at')
                    ->where('is_active', true),
            ],

            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'middle_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'position' => [
                'required',
                'string',
                'max:150',
            ],

            'username' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'username')
                    ->ignore($targetUser?->id),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($targetUser?->id),
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],
        ];
    }
}
