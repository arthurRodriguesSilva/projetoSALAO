<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WhatsAppService
{
    public function send(
        string $phone,
        string $message,
        ?string $template = null,
        array $templateParameters = []
    ): bool {
        $number = $this->normalizePhone($phone);
        $provider = (string) config('services.whatsapp.provider', 'log');

        if ($number === '') {
            throw new RuntimeException('O cliente não possui um WhatsApp válido.');
        }

        if ($provider === 'disabled') {
            Log::notice('Envio de WhatsApp desativado.', ['to' => $this->mask($number)]);

            return false;
        }

        if ($provider === 'log') {
            Log::info('WhatsApp simulado para desenvolvimento.', [
                'to' => $this->mask($number),
                'message' => $message,
                'template' => $template,
                'template_parameters' => $templateParameters,
            ]);

            return true;
        }

        return match ($provider) {
            'meta' => $this->sendWithMeta($number, $message, $template, $templateParameters),
            'generic' => $this->sendWithGenericProvider($number, $message),
            default => throw new RuntimeException("Provedor de WhatsApp inválido: {$provider}."),
        };
    }

    public function messageUrl(string $phone, string $message): string
    {
        return 'https://wa.me/'.$this->normalizePhone($phone).'?text='.rawurlencode($message);
    }

    private function sendWithMeta(
        string $number,
        string $message,
        ?string $template,
        array $templateParameters
    ): bool {
        $language = (string) config('services.whatsapp.template_language', 'pt_BR');

        if ($template) {
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $number,
                'type' => 'template',
                'template' => [
                    'name' => $template,
                    'language' => ['code' => $language],
                    'components' => [[
                        'type' => 'body',
                        'parameters' => array_map(
                            fn (mixed $value) => ['type' => 'text', 'text' => (string) $value],
                            $templateParameters
                        ),
                    ]],
                ],
            ];
        } elseif (config('services.whatsapp.allow_freeform')) {
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $number,
                'type' => 'text',
                'text' => [
                    'preview_url' => false,
                    'body' => $message,
                ],
            ];
        } else {
            throw new RuntimeException(
                'Configure um template aprovado do WhatsApp ou habilite mensagens livres.'
            );
        }

        $this->request()->post($this->apiUrl(), $payload)->throw();

        return true;
    }

    private function sendWithGenericProvider(string $number, string $message): bool
    {
        $payload = [
            'to' => $number,
            'message' => $message,
        ];

        if ($from = config('services.whatsapp.from_number')) {
            $payload['from'] = $from;
        }

        $this->request()->post($this->apiUrl(), $payload)->throw();

        return true;
    }

    private function request(): PendingRequest
    {
        $token = (string) config('services.whatsapp.api_token');

        if ($token === '') {
            throw new RuntimeException('WHATSAPP_API_TOKEN não foi configurado.');
        }

        return Http::acceptJson()
            ->withToken($token)
            ->timeout((int) config('services.whatsapp.timeout', 10));
    }

    private function apiUrl(): string
    {
        $url = (string) config('services.whatsapp.api_url');

        if ($url === '') {
            throw new RuntimeException('WHATSAPP_API_URL não foi configurada.');
        }

        return $url;
    }

    private function normalizePhone(string $phone): string
    {
        $number = preg_replace('/\D+/', '', $phone) ?? '';
        $number = ltrim($number, '0');
        $countryCode = (string) config('services.whatsapp.country_code', '55');

        if ($number !== '' && ! str_starts_with($number, $countryCode) && strlen($number) <= 11) {
            $number = $countryCode.$number;
        }

        return $number;
    }

    private function mask(string $number): string
    {
        return str_repeat('*', max(strlen($number) - 4, 0)).substr($number, -4);
    }
}
