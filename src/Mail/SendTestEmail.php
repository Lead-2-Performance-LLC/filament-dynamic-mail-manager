<?php

namespace Yebor974\FilamentDynMailManager\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendTestEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct()
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('filament-dyn-mail-manager::dyn-mail-manager.actions.send-test-email-action.notification.email.subject'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'filament-dyn-mail-manager::emails.send-test-email',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
