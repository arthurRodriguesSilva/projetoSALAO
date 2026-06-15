<?php

namespace App\Mail;

use App\Models\Appointment;
use App\Models\BarbershopSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Appointment $appointment,
        public BarbershopSetting $settings
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Agendamento recebido - '.$this->settings->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.appointments.confirmation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
