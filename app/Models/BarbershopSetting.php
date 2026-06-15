<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BarbershopSetting extends Model
{
    protected $fillable = [
        'name',
        'logo_path',
        'address',
        'phone',
        'whatsapp',
        'instagram',
        'short_description',
        'business_hours',
    ];

    protected function casts(): array
    {
        return [
            'business_hours' => 'array',
        ];
    }

    public static function current(): self
    {
        if (! Schema::hasTable('barbershop_settings')) {
            return new static([
                'name' => 'Agenda Salão',
                'business_hours' => static::defaultBusinessHours(),
            ]);
        }

        return static::query()->first() ?? new static([
            'name' => 'Agenda Salão',
            'business_hours' => static::defaultBusinessHours(),
        ]);
    }

    public static function defaultBusinessHours(): array
    {
        return [
            'monday' => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'tuesday' => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'wednesday' => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'thursday' => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'friday' => ['open' => '09:00', 'close' => '18:00', 'closed' => false],
            'saturday' => ['open' => '09:00', 'close' => '14:00', 'closed' => false],
            'sunday' => ['open' => '09:00', 'close' => '14:00', 'closed' => true],
        ];
    }

    public static function dayLabels(): array
    {
        return [
            'monday' => 'Segunda-feira',
            'tuesday' => 'Terça-feira',
            'wednesday' => 'Quarta-feira',
            'thursday' => 'Quinta-feira',
            'friday' => 'Sexta-feira',
            'saturday' => 'Sábado',
            'sunday' => 'Domingo',
        ];
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo_path
            ? Storage::disk('public')->url($this->logo_path)
            : null;
    }

    public function getDirectionsUrlAttribute(): ?string
    {
        if (! $this->address) {
            return null;
        }

        // O endereço é codificado para formar uma URL válida do Google Maps.
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->address);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $number = preg_replace('/\D+/', '', (string) $this->whatsapp);

        return $number ? 'https://wa.me/'.$number : null;
    }

    public function getInstagramUrlAttribute(): ?string
    {
        $username = ltrim((string) $this->instagram, '@');

        return $username ? 'https://instagram.com/'.$username : null;
    }
}
