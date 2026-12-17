<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Enums\PresenceStatus;
use App\Models\User;
use App\Services\AttendanceTrackerService;
use Illuminate\Auth\Events\Login;

final readonly class HandleUserAuthenticated
{
    public function __construct(
        private AttendanceTrackerService $tracker,
    ) {}

    public function handle(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        if ($event->user->current_room_id === null) {
            $this->tracker->updateStatus($event->user, PresenceStatus::Online, false, false);
        }
    }
}
