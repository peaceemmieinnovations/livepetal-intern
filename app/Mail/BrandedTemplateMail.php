<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class BrandedTemplateMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** @param array<string, mixed> $data */
    public function __construct(
        public string $template,
        public string $subjectLine,
        public array $data = [],
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: [new \Illuminate\Mail\Mailables\Address(config('mail.reply_to.address'), config('mail.reply_to.name'))],
            subject: $this->subjectLine,
        );
    }

    public function headers(): Headers
    {
        $headers = ['X-LivePetal-Template' => $this->template];
        if (! empty($this->data['unsubscribeUrl'])) {
            $headers['List-Unsubscribe'] = '<'.$this->data['unsubscribeUrl'].'>';
            $headers['List-Unsubscribe-Post'] = 'List-Unsubscribe=One-Click';
        }

        return new Headers(text: $headers);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.templates.'.$this->template,
            text: 'emails.text',
            with: array_merge($this->data, ['subjectLine' => $this->subjectLine]),
        );
    }
}
