<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $senderName,
        public readonly string $senderEmail,
        public readonly string $msgType,
        public readonly string $msgSubject,
        public readonly string $msgBody,
        public readonly string $msgLocale,
    ) {}

    public function envelope(): Envelope
    {
        $typeLabels = [
            'general' => 'Consulta general',
            'quote'   => 'Solicitar presupuesto',
            'support' => 'Soporte técnico',
        ];

        $label   = $typeLabels[$this->msgType] ?? $this->msgType;
        $subject = $this->msgSubject ?: $label;

        return new Envelope(
            subject: "[HermitX] {$label} — {$subject}",
            replyTo: [new Address($this->senderEmail, $this->senderName)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact',
        );
    }
}
