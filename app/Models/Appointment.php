<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'client_id',
        'professional_id',
        'service_id',
        'price',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'notes',
        'confirmation_email_sent_at',
        'confirmation_whatsapp_sent_at',
        'reminder_queued_at',
        'reminder_sent_at',
        'email_error',
        'whatsapp_error',
        'reminder_error',
    ];

    // STATUS (CORRETO FICA AQUI DENTRO DA CLASSE)
    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELED = 'canceled';

    public const STATUS_DONE = 'done';

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'appointment_date' => 'date',
            'confirmation_email_sent_at' => 'datetime',
            'confirmation_whatsapp_sent_at' => 'datetime',
            'reminder_queued_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function scheduledAt(): Carbon
    {
        $time = substr((string) $this->start_time, 0, 8);

        if (strlen($time) === 5) {
            $time .= ':00';
        }

        return Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $this->appointment_date->format('Y-m-d').' '.$time,
            config('app.timezone')
        );
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'Confirmado',
            self::STATUS_CANCELED => 'Cancelado',
            self::STATUS_DONE => 'Finalizado',
            default => 'Agendado',
        };
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
