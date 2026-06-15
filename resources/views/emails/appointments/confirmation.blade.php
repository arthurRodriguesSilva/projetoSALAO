<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirmação de agendamento</title>
</head>
<body style="margin:0;background:#f3efe6;color:#25221e;font-family:Arial,sans-serif;">
    <div style="max-width:620px;margin:0 auto;padding:32px 16px;">
        <div style="background:#171717;border-radius:18px 18px 0 0;padding:28px;color:#f5f1e8;">
            <p style="margin:0 0 8px;color:#c9a45c;font-size:12px;text-transform:uppercase;letter-spacing:2px;">
                {{ $settings->name }}
            </p>
            <h1 style="margin:0;font-size:28px;">Agendamento recebido</h1>
        </div>

        <div style="background:#ffffff;border:1px solid #ded6c8;border-top:0;border-radius:0 0 18px 18px;padding:28px;">
            <p>Olá, <strong>{{ $appointment->client->name }}</strong>!</p>
            <p>Recebemos seu agendamento. Confira os detalhes:</p>

            <table role="presentation" style="width:100%;border-collapse:collapse;margin:24px 0;">
                <tr><td style="padding:9px 0;color:#6f675c;">Serviço</td><td style="padding:9px 0;text-align:right;"><strong>{{ $appointment->service->name }}</strong></td></tr>
                <tr><td style="padding:9px 0;color:#6f675c;">Profissional</td><td style="padding:9px 0;text-align:right;"><strong>{{ $appointment->professional->name }}</strong></td></tr>
                <tr><td style="padding:9px 0;color:#6f675c;">Data</td><td style="padding:9px 0;text-align:right;"><strong>{{ $appointment->appointment_date->format('d/m/Y') }}</strong></td></tr>
                <tr><td style="padding:9px 0;color:#6f675c;">Horário</td><td style="padding:9px 0;text-align:right;"><strong>{{ substr($appointment->start_time, 0, 5) }}</strong></td></tr>
                <tr><td style="padding:9px 0;color:#6f675c;">Valor</td><td style="padding:9px 0;text-align:right;"><strong>R$ {{ number_format((float) $appointment->price, 2, ',', '.') }}</strong></td></tr>
                <tr><td style="padding:9px 0;color:#6f675c;">Status</td><td style="padding:9px 0;text-align:right;"><strong>{{ $appointment->statusLabel() }}</strong></td></tr>
            </table>

            @if($settings->address)
                <p style="padding:14px;background:#f7f3ea;border-radius:10px;">
                    <strong>Endereço:</strong> {{ $settings->address }}
                </p>
            @endif

            <p style="margin-bottom:0;">Obrigado por escolher {{ $settings->name }}.</p>
        </div>
    </div>
</body>
</html>
