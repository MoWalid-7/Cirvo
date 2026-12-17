<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Room;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class UserEnteredRoom implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly string $userName,
        public readonly string $userInitials,
        public readonly string $role,
        public readonly int $roomId,
        public readonly string $roomName,
        public readonly string $presenceStatus,
        public readonly string $enteredAt,
    ) {}

    public static function fromModels(User $user, Room $room): self
    {
        return new self(
            userId: $user->id,
            userName: $user->name,
            userInitials: $user->initials(),
            role: $user->role->value,
            roomId: $room->id,
            roomName: $room->name,
            presenceStatus: $user->presence_status->value,
            enteredAt: now()->toIso8601String(),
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
            'user_initials' => $this->userInitials,
            'role' => $this->role,
            'room_id' => $this->roomId,
            'room_name' => $this->roomName,
            'presence_status' => $this->presenceStatus,
            'entered_at' => $this->enteredAt,
        ];
    }
}
