<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

final class OfficeInviteNotification extends Notification
{
    public function __construct(
        private readonly string $inviterName,
        private readonly string $workspaceName,
        private readonly string $zone,
        private readonly string $joinUrl,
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
            ->subject("{$this->inviterName} invited you to {$this->workspaceName} on Cirvo")
            ->line("{$this->inviterName} invited you to join them in **{$this->zone}** inside the {$this->workspaceName} virtual office.")
            ->action("Join {$this->zone}", $this->joinUrl)
            ->line('Walking into the room will automatically log your session attendance.');
    }
}
