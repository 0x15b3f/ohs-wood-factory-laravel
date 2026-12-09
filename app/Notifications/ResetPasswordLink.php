<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * رابط إعادة تعيين كلمة المرور: توكن عشوائي مرة واحدة، صالح 60 دقيقة.
 */
class ResetPasswordLink extends Notification
{
    use Queueable;

    public function __construct(public string $token, public string $email, public int $expiresInMinutes = 60)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('إعادة تعيين كلمة المرور — منصة السلامة والصحة المهنية')
            ->view('emails.reset-password', [
                'url' => route('password.reset', ['token' => $this->token, 'email' => $this->email]),
                'name' => (string) ($notifiable->full_name ?? ''),
                'expires' => $this->expiresInMinutes,
            ]);
    }
}
