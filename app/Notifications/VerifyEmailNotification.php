<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        $url = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->replyTo(config('mail.reply_to.address'), config('mail.reply_to.name'))
            ->subject('Verify your LivePetal Intern email')
            ->view('emails.templates.verify-email', [
                'name' => $notifiable->name,
                'actionUrl' => $url,
                'preheader' => 'One tap to confirm your account and start learning.',
            ]);
    }
}
