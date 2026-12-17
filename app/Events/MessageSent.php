<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $messageId,
        public readonly ?int $roomId,
        public readonly int $senderId,
        public readonly string $senderName,
        public readonly string $senderInitials,
        public readonly ?int $receiverId,
        public readonly string $body,
        public readonly string $createdAt,
    ) {}

    public static function fromModel(Message $message): self
    {
        $message->loadMissing('sender');

        return new self(
            messageId: $message->id,
            roomId: $message->room_id,
            senderId: $message->sender_id,
            senderName: $message->sender->name,
            senderInitials: $message->sender->initials(),
            receiverId: $message->receiver_id,
            body: $message->body,
            createdAt: ($message->created_at ?? now())->toIso8601String(),
        );
    }

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        if ($this->roomId !== null) {
            return [new PresenceChannel("room.{$this->roomId}")];
        }

        if ($this->receiverId !== null) {
            return [
                new PrivateChannel("user.{$this->receiverId}"),
                new PrivateChannel("user.{$this->senderId}"),
            ];
        }

        return [new PresenceChannel('office')];
    }

    /**
     * @return array<string, int|string|null>
     */
    public function broadcastWith(): array
    {
        return [
            'message_id' => $this->messageId,
            'room_id' => $this->roomId,
            'sender_id' => $this->senderId,
            'sender_name' => $this->senderName,
            'sender_initials' => $this->senderInitials,
            'receiver_id' => $this->receiverId,
            'body' => $this->body,
            'created_at' => $this->createdAt,
        ];
    }
}
