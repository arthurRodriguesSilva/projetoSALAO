<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Professional;

class ProfessionalController extends Controller
{
    /**
     * Expõe somente os dados públicos dos profissionais ativos.
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Professional::where('active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'specialty']),
        ]);
    }
}
