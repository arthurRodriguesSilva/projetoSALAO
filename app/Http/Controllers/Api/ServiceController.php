<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Retorna apenas os serviços ativos que podem ser exibidos ao público.
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Service::where('active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'description', 'duration', 'price']),
        ]);
    }
}
