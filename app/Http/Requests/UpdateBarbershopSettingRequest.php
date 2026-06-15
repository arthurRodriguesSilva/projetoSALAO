<?php

namespace App\Http\Requests;

use App\Models\BarbershopSetting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBarbershopSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') === true;
    }

    public function rules(): array
    {
        $days = array_keys(BarbershopSetting::dayLabels());
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'business_hours' => ['required', 'array:'.implode(',', $days)],
        ];

        foreach ($days as $day) {
            $rules["business_hours.$day.open"] = ['required', 'date_format:H:i'];
            $rules["business_hours.$day.close"] = [
                'required',
                'date_format:H:i',
                "after:business_hours.$day.open",
            ];
            $rules["business_hours.$day.closed"] = ['required', 'boolean'];
        }

        return $rules;
    }
}
