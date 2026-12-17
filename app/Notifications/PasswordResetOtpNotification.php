<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class PasswordResetOtpNotification extends Notification
{
    public function __construct(
        private readonly string $otp,
        private readonly string $email,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Cirvo password reset code')
            ->line("Use the 4-digit verification code below to reset your password. It expires in 15 minutes.")
            ->line("**Code: {$this->otp}**")
            ->action('Reset Password', route('password.reset', ['email' => $this->email]))
            ->line('If you did not request a password reset, you can safely ignore this email.');
    }
}
