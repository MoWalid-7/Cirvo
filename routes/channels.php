<?php

declare(strict_types=1);

use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('office', function (User $user): array {
    return [
        'id' => $user->id,
        'name' => $user->name,
        'initials' => $user->initials(),
        'role' => $user->role->value,
        'presence_status' => $user->presence_status->value,
        'current_room_id' => $user->current_room_id,
    ];
});

Broadcast::channel('room.{roomId}', function (User $user, int $roomId): array|false {
    $room = Room::query()
        ->whereKey($roomId)
        ->where('is_active', true)
        ->first();

    if ($room === null) {
        return false;
    }

    return [
        'id' => $user->id,
        'name' => $user->name,
        'initials' => $user->initials(),
        'role' => $user->role->value,
        'presence_status' => $user->presence_status->value,
        'room_id' => $room->id,
    ];
});

Broadcast::channel('attendance', function (User $user): bool {
    return $user->canManage();
});

Broadcast::channel('user.{userId}', function (User $user, int $userId): bool {
    return $user->id === $userId;
});
