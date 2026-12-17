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

final class UserStatusToggled implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly string $userName,
        public readonly ?int $roomId,
        public readonly bool $micEnabled,
        public readonly bool $cameraEnabled,
        public readonly bool $handRaised,
        public readonly string $presenceStatus,
    ) {}

    public static function fromUser(
        User $user,
        bool $micEnabled,
        bool $cameraEnabled,
        bool $handRaised,
    ): self {
        return new self(
            userId: $user->id,
            userName: $user->name,
            roomId: $user->current_room_id,
            micEnabled: $micEnabled,
            cameraEnabled: $cameraEnabled,
            handRaised: $handRaised,
            presenceStatus: $user->presence_status->value,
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
            'room_id' => $this->roomId,
            'mic_enabled' => $this->micEnabled,
            'camera_enabled' => $this->cameraEnabled,
            'hand_raised' => $this->handRaised,
            'presence_status' => $this->presenceStatus,
        ];
    }
}
