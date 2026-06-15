<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('appointments')
            ->whereNull('price')
            ->orderBy('id')
            ->chunkById(100, function ($appointments): void {
                $prices = DB::table('services')
                    ->whereIn('id', $appointments->pluck('service_id')->unique())
                    ->pluck('price', 'id');

                foreach ($appointments as $appointment) {
                    if ($prices->has($appointment->service_id)) {
                        DB::table('appointments')
                            ->where('id', $appointment->id)
                            ->update(['price' => $prices[$appointment->service_id]]);
                    }
                }
            });
    }

    public function down(): void
    {
        // O valor histórico não é apagado para não perder dados financeiros.
    }
};
