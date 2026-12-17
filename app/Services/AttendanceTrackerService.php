<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\PresenceStatus;
use App\Events\AttendanceRecorded;
use App\Events\UserEnteredRoom;
use App\Events\UserLeftRoom;
use App\Events\UserStatusUpdated;
use App\Models\Attendance;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

final readonly class AttendanceTrackerService
{
    public function joinRoom(User $user, Room $room, ?CarbonInterface $timestamp = null): ?Attendance
    {
        $now = $timestamp === null
            ? Carbon::now()
            : Carbon::instance($timestamp);

        if ($user->current_room_id !== null && $user->current_room_id !== $room->id) {
            $this->leaveRoom($user, $now);
        }

        return DB::transaction(function () use ($user, $room, $now): ?Attendance {
            $user->forceFill([
                'current_room_id' => $room->id,
                'presence_status' => PresenceStatus::InRoom,
            ])->save();

            broadcast(UserEnteredRoom::fromModels($user, $room));
            broadcast(UserStatusUpdated::fromUser($user));

            $schedule = $this->resolveActiveSchedule($room, $now);

            if ($schedule === null) {
                return null;
            }

            $attendance = Attendance::query()->firstOrNew([
                'schedule_id' => $schedule->id,
                'user_id' => $user->id,
            ]);

            if (! $attendance->exists || $attendance->joined_at === null) {
                $graceDeadline = $schedule->graceDeadline();
                $isLate = $now->isAfter($graceDeadline);

                $attendance->joined_at = $now;
                $attendance->status = $isLate ? AttendanceStatus::Late : AttendanceStatus::Present;
                $attendance->lateness_minutes = $isLate
                    ? (int) $schedule->starts_at->diffInMinutes($now)
                    : 0;
                $attendance->duration_seconds = 0;
            }

            $attendance->left_at = null;
            $attendance->save();

            broadcast(AttendanceRecorded::fromModel($attendance, $room->id));

            return $attendance;
        });
    }

    public function leaveRoom(User $user, ?CarbonInterface $timestamp = null): ?Attendance
    {
        $now = $timestamp ?? now();
        $previousRoomId = $user->current_room_id;

        return DB::transaction(function () use ($user, $previousRoomId, $now): ?Attendance {
            $user->forceFill([
                'current_room_id' => null,
                'presence_status' => PresenceStatus::Online,
            ])->save();

            if ($previousRoomId === null) {
                broadcast(UserStatusUpdated::fromUser($user, false, false));

                return null;
            }

            broadcast(UserLeftRoom::fromUser($user, $previousRoomId));
            broadcast(UserStatusUpdated::fromUser($user, false, false));

            $attendance = Attendance::query()
                ->where('user_id', $user->id)
                ->whereNotNull('joined_at')
                ->whereNull('left_at')
                ->whereHas('schedule', function (Builder $query) use ($previousRoomId): void {
                    $query->where('room_id', $previousRoomId);
                })
                ->latest('joined_at')
                ->first();

            if ($attendance === null) {
                return null;
            }

            $durationSeconds = $attendance->joined_at !== null
                ? (int) max(0, $attendance->joined_at->diffInSeconds($now))
                : 0;

            $attendance->forceFill([
                'left_at' => $now,
                'duration_seconds' => $durationSeconds,
            ])->save();

            broadcast(AttendanceRecorded::fromModel($attendance, $previousRoomId));

            return $attendance;
        });
    }

    public function updateStatus(
        User $user,
        PresenceStatus $status,
        bool $micEnabled = true,
        bool $cameraEnabled = false,
    ): void {
        $user->forceFill(['presence_status' => $status])->save();

        broadcast(UserStatusUpdated::fromUser($user, $micEnabled, $cameraEnabled));
    }

    public function resolveActiveSchedule(Room $room, ?CarbonInterface $moment = null): ?Schedule
    {
        $now = $moment ?? now();

        return Schedule::query()
            ->where('room_id', $room->id)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->latest('starts_at')
            ->first();
    }

    /**
     * @param  iterable<int, User>  $expectedUsers
     */
    public function markAbsentForSchedule(Schedule $schedule, iterable $expectedUsers): int
    {
        $marked = 0;

        foreach ($expectedUsers as $user) {
            $exists = Attendance::query()
                ->where('schedule_id', $schedule->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($exists) {
                continue;
            }

            $attendance = Attendance::query()->create([
                'schedule_id' => $schedule->id,
                'user_id' => $user->id,
                'status' => AttendanceStatus::Absent,
                'lateness_minutes' => 0,
                'duration_seconds' => 0,
            ]);

            broadcast(AttendanceRecorded::fromModel($attendance, $schedule->room_id));
            $marked++;
        }

        return $marked;
    }
}
