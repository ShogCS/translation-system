<?php

namespace App\Mail;

use App\Models\TranslationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusChangeNotification extends Mailable
{
    use Queueable, SerializesModels;

    public TranslationRequest $translationRequest;
    public string $statusMessage;

    public function __construct(TranslationRequest $translationRequest, string $statusMessage)
    {
        $this->translationRequest = $translationRequest;
        $this->statusMessage = $statusMessage;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Translation Request #' . $this->translationRequest->request_id . ' - Status Update',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.status-change',
        );
    }
}