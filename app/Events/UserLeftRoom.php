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

final class UserLeftRoom implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly string $userName,
        public readonly int $roomId,
        public readonly string $leftAt,
    ) {}

    public static function fromUser(User $user, int $roomId): self
    {
        return new self(
            userId: $user->id,
            userName: $user->name,
            roomId: $roomId,
            leftAt: now()->toIso8601String(),
        );
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('office'),
            new PresenceChannel("room.{$this->roomId}"),
        ];
    }

    /**
     * @return array<string, int|string>
     */
    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->userId,
            'user_name' => $this->userName,
            'room_id' => $this->roomId,
            'left_at' => $this->leftAt,
        ];
    }
}
