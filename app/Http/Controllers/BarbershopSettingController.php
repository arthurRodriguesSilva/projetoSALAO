<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBarbershopSettingRequest;
use App\Models\BarbershopSetting;
use Illuminate\Support\Facades\Storage;

class BarbershopSettingController extends Controller
{
    public function edit()
    {
        $settings = BarbershopSetting::current();
        $businessHours = array_replace(
            BarbershopSetting::defaultBusinessHours(),
            $settings->business_hours ?? []
        );
        $dayLabels = BarbershopSetting::dayLabels();

        return view('settings.edit', compact('settings', 'businessHours', 'dayLabels'));
    }

    public function update(UpdateBarbershopSettingRequest $request)
    {
        $settings = BarbershopSetting::query()->firstOrNew();
        $data = $request->safe()->except(['logo']);

        if ($request->hasFile('logo')) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }

            $data['logo_path'] = $request->file('logo')->store('barbershop', 'public');
        }

        $settings->fill($data)->save();

        return back()->with('success', 'Configurações da barbearia atualizadas.');
    }
}
