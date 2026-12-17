<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class OfficeInviteSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $inviterId,
        public readonly string $inviterName,
        public readonly string $inviterInitials,
        public readonly int $inviteeId,
        public readonly string $zone,
        public readonly ?int $roomId,
        public readonly string $joinUrl,
        public readonly string $sentAt,
    ) {}

    public static function create(User $inviter, int $inviteeId, string $zone, ?int $roomId, string $joinUrl): self
    {
        return new self(
            inviterId: $inviter->id,
            inviterName: $inviter->name,
            inviterInitials: $inviter->initials(),
            inviteeId: $inviteeId,
            zone: $zone,
            roomId: $roomId,
            joinUrl: $joinUrl,
            sentAt: now()->toIso8601String(),
        );
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("user.{$this->inviteeId}"),
        ];
    }

    /**
     * @return array<string, int|string|null>
     */
    public function broadcastWith(): array
    {
        return [
            'inviter_id' => $this->inviterId,
            'inviter_name' => $this->inviterName,
            'inviter_initials' => $this->inviterInitials,
            'invitee_id' => $this->inviteeId,
            'zone' => $this->zone,
            'room_id' => $this->roomId,
            'join_url' => $this->joinUrl,
            'sent_at' => $this->sentAt,
        ];
    }
}
