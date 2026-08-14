<?php

namespace App\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'create',
            User::class
        ) ?? false;
    }

    public function rules(): array
    {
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
                Rule::unique('users', 'username'),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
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

    public function messages(): array
    {
        return [
            'office_id.required' => 'Please select an office.',

            'role_id.required' => 'Please select an access level.',

            'first_name.required' => 'First name is required.',

            'last_name.required' => 'Last name is required.',

            'position.required' => 'Position is required.',

            'username.required' => 'Username is required.',

            'username.regex' => 'The username may only contain letters, numbers, periods, underscores, and hyphens.',

            'username.unique' => 'This username is already assigned.',

            'email.unique' => 'This email address is already assigned.',

            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
