<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BarbershopSetting;

class BarbershopController extends Controller
{
    /**
     * Entrega os dados públicos da barbearia em uma resposta JSON padronizada.
     */
    public function show()
    {
        $settings = BarbershopSetting::current();

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $settings->name,
                'logo_url' => $settings->logo_url,
                'address' => $settings->address,
                'phone' => $settings->phone,
                'whatsapp' => $settings->whatsapp,
                'instagram' => $settings->instagram,
                'description' => $settings->short_description,
                'business_hours' => $settings->business_hours,
                'directions_url' => $settings->directions_url,
            ],
        ]);
    }
}
