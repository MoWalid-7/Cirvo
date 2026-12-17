<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class UserMovedZone implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly string $userName,
        public readonly string $userInitials,
        public readonly string $zone,
        public readonly ?int $roomId,
        public readonly int $x,
        public readonly int $y,
        public readonly string $movedAt,
    ) {}

    public static function fromUser(User $user, string $zone, ?int $roomId, int $x, int $y): self
    {
        return new self(
            userId: $user->id,
            userName: $user->name,
            userInitials: $user->initials(),
            zone: $zone,
            roomId: $roomId,
            x: $x,
            y: $y,
            movedAt: now()->toIso8601String(),
        );
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [new PresenceChannel('office')];

        if ($this->roomId !== null) {
            $channels[] = new PresenceChannel("room.{$this->roomId}");
        }

        return $channels;
    }

    /**
     * @return array<string, int|string|null>
     */
    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->userId,
            'user_name' => $this->userName,
            'user_initials' => $this->userInitials,
            'zone' => $this->zone,
            'room_id' => $this->roomId,
            'x' => $this->x,
            'y' => $this->y,
            'moved_at' => $this->movedAt,
        ];
    }
}
