<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\PresenceStatus;
use App\Models\User;
use App\Services\AttendanceTrackerService;
use Illuminate\Auth\Events\Logout;

final readonly class HandleUserLoggedOut
{
    public function __construct(
        private AttendanceTrackerService $tracker,
    ) {}

    public function handle(Logout $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        if ($event->user->current_room_id !== null) {
            $this->tracker->leaveRoom($event->user);
        }

        $this->tracker->updateStatus($event->user, PresenceStatus::Offline, false, false);
    }
}
