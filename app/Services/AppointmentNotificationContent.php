<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\BarbershopSetting;

class AppointmentNotificationContent
{
    public function confirmation(Appointment $appointment, BarbershopSetting $settings): string
    {
        $appointment->loadMissing(['client', 'professional', 'service']);

        return implode(PHP_EOL, array_filter([
            "Olá, {$appointment->client->name}! Seu agendamento foi recebido.",
            '',
            "Serviço: {$appointment->service->name}",
            "Profissional: {$appointment->professional->name}",
            'Data: '.$appointment->appointment_date->format('d/m/Y'),
            'Horário: '.substr((string) $appointment->start_time, 0, 5),
            'Valor: R$ '.number_format((float) $appointment->price, 2, ',', '.'),
            "Status: {$appointment->statusLabel()}",
            '',
            "Obrigado por agendar com {$settings->name}.",
            $settings->address ? "Endereço: {$settings->address}" : null,
        ], fn (?string $line) => $line !== null));
    }

    public function reminder(Appointment $appointment, BarbershopSetting $settings): string
    {
        $appointment->loadMissing(['client', 'professional', 'service']);

        return implode(PHP_EOL, [
            "Olá, {$appointment->client->name}! Passando para lembrar do seu horário.",
            '',
            "Serviço: {$appointment->service->name}",
            "Profissional: {$appointment->professional->name}",
            'Hoje às '.substr((string) $appointment->start_time, 0, 5),
            '',
            "Esperamos você na {$settings->name}!",
        ]);
    }

    public function confirmationTemplateParameters(
        Appointment $appointment,
        BarbershopSetting $settings
    ): array {
        return [
            $appointment->client->name,
            $settings->name,
            $appointment->service->name,
            $appointment->professional->name,
            $appointment->appointment_date->format('d/m/Y'),
            substr((string) $appointment->start_time, 0, 5),
            'R$ '.number_format((float) $appointment->price, 2, ',', '.'),
            $settings->address ?: '-',
        ];
    }

    public function reminderTemplateParameters(
        Appointment $appointment,
        BarbershopSetting $settings
    ): array {
        return [
            $appointment->client->name,
            $appointment->service->name,
            $appointment->professional->name,
            substr((string) $appointment->start_time, 0, 5),
            $settings->name,
        ];
    }
}
