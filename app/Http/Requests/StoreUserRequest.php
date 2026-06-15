<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_ADMIN) === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($this->route('user')),
            ],
            'password' => [
                Rule::requiredIf(! $this->route('user')),
                'nullable',
                'confirmed',
                Password::defaults(),
            ],
            'role' => ['required', Rule::in(User::ROLES)],
            'professional_id' => ['nullable', 'exists:professionals,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
        ];
    }
}
