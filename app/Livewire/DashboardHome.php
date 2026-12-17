<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\PresenceStatus;
use App\Models\Attendance;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use App\Services\AttendanceTrackerService;
use App\Services\ReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Dashboard')]
final class DashboardHome extends Component
{
    #[On('echo-presence:office,UserEnteredRoom')]
    #[On('echo-presence:office,UserLeftRoom')]
    #[On('echo-presence:office,UserStatusUpdated')]
    #[On('echo-presence:office,AttendanceRecorded')]
    public function refreshRealtime(): void
    {
        unset($this->activeRooms, $this->onlineUsersCount, $this->upcomingSchedules, $this->todaySummary, $this->recentAttendances);
    }

    /**
     * @return Collection<int, Room>
     */
    #[Computed]
    public function activeRooms(): Collection
    {
        return Room::query()
            ->where('is_active', true)
            ->with(['occupants' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function onlineUsersCount(): int
    {
        return User::query()
            ->whereIn('presence_status', [
                PresenceStatus::Online->value,
                PresenceStatus::InRoom->value,
                PresenceStatus::Away->value,
            ])
            ->count();
    }

    /**
     * @return Collection<int, Schedule>
     */
    #[Computed]
    public function upcomingSchedules(): Collection
    {
        return Schedule::query()
            ->with(['room', 'host'])
            ->where('ends_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(5)
            ->get();
    }

    /**
     * @return array{
     *     date: string,
     *     total: int,
     *     present: int,
     *     late: int,
     *     absent: int,
     *     excused: int,
     *     on_time_rate: float,
     *     avg_lateness_minutes: float
     * }
     */
    #[Computed]
    public function todaySummary(): array
    {
        $summary = app(ReportService::class)->todaySummary();
        unset($summary['records']);

        return $summary;
    }

    /**
     * @return Collection<int, Attendance>
     */
    #[Computed]
    public function recentAttendances(): Collection
    {
        $user = Auth::user();

        return Attendance::query()
            ->with(['user', 'schedule.room'])
            ->when($user !== null && ! $user->canManage(), fn ($q) => $q->where('user_id', $user->id))
            ->latest('updated_at')
            ->limit(6)
            ->get();
    }

    public function quickJoin(int $roomId, AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();
        $room = Room::query()->where('is_active', true)->findOrFail($roomId);

        if ($user !== null) {
            $tracker->joinRoom($user, $room);
        }

        $this->redirect(route('rooms.show', $room), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.dashboard-home');
    }
}
