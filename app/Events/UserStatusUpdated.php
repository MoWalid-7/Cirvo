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

final class UserStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly string $userName,
        public readonly string $presenceStatus,
        public readonly ?int $roomId,
        public readonly bool $micEnabled = true,
        public readonly bool $cameraEnabled = false,
    ) {}

    public static function fromUser(User $user, bool $micEnabled = true, bool $cameraEnabled = false): self
    {
        return new self(
            userId: $user->id,
            userName: $user->name,
            presenceStatus: $user->presence_status->value,
            roomId: $user->current_room_id,
            micEnabled: $micEnabled,
            cameraEnabled: $cameraEnabled,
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
     * @return array<string, bool|int|string|null>
     */
    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->userId,
            'user_name' => $this->userName,
            'presence_status' => $this->presenceStatus,
            'room_id' => $this->roomId,
            'mic_enabled' => $this->micEnabled,
            'camera_enabled' => $this->cameraEnabled,
        ];
    }
}
