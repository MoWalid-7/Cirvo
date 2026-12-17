<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Attendance;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class AttendanceRecorded implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly int $attendanceId,
        public readonly int $scheduleId,
        public readonly int $userId,
        public readonly string $userName,
        public readonly int $roomId,
        public readonly string $status,
        public readonly int $latenessMinutes,
        public readonly int $durationSeconds,
        public readonly ?string $joinedAt,
        public readonly ?string $leftAt,
    ) {}

    public static function fromModel(Attendance $attendance, int $roomId): self
    {
        $attendance->loadMissing('user');

        return new self(
            attendanceId: $attendance->id,
            scheduleId: $attendance->schedule_id,
            userId: $attendance->user_id,
            userName: $attendance->user->name,
            roomId: $roomId,
            status: $attendance->status->value,
            latenessMinutes: $attendance->lateness_minutes,
            durationSeconds: $attendance->duration_seconds,
            joinedAt: $attendance->joined_at?->toIso8601String(),
            leftAt: $attendance->left_at?->toIso8601String(),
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
            new PrivateChannel('attendance'),
            new PrivateChannel("user.{$this->userId}"),
        ];
    }

    /**
     * @return array<string, int|string|null>
     */
    public function broadcastWith(): array
    {
        return [
            'attendance_id' => $this->attendanceId,
            'schedule_id' => $this->scheduleId,
            'user_id' => $this->userId,
            'user_name' => $this->userName,
            'room_id' => $this->roomId,
            'status' => $this->status,
            'lateness_minutes' => $this->latenessMinutes,
            'duration_seconds' => $this->durationSeconds,
            'joined_at' => $this->joinedAt,
            'left_at' => $this->leftAt,
        ];
    }
}
