<?php

namespace App\Http\Controllers;

use App\Models\BarbershopSetting;
use App\Models\Professional;
use App\Models\Service;

class PublicBarbershopController extends Controller
{
    public function index()
    {
        $settings = BarbershopSetting::current();
        $services = Service::where('active', true)->orderBy('name')->get();
        $professionals = Professional::where('active', true)->orderBy('name')->get();

        return view('public.home', compact('settings', 'services', 'professionals'));
    }
}
