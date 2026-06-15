<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClientAppointmentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (! $this->filled('phone') && $this->user()?->client?->phone) {
            $this->merge(['phone' => $this->user()->client->phone]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->hasRole(User::ROLE_CLIENT) === true;
    }

    public function rules(): array
    {
        return [
            'professional_id' => [
                'required',
                Rule::exists('professionals', 'id')->where('active', true),
            ],
            'service_id' => [
                'required',
                Rule::exists('services', 'id')->where('active', true),
            ],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9\s()+-]{10,20}$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
