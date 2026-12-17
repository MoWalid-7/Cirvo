<?php

declare(strict_types=1);

namespace App\Livewire\Member;

use App\Models\Room;
use App\Models\Schedule;
use App\Services\AttendanceTrackerService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('My Schedules')]
final class MySchedules extends Component
{
    /**
     * @return Collection<int, Schedule>
     */
    #[Computed]
    public function schedules(): Collection
    {
        return Schedule::query()
            ->with(['room', 'host'])
            ->where('ends_at', '>=', now()->subHours(2))
            ->orderBy('starts_at')
            ->get();
    }

    public function enterSessionRoom(int $roomId, AttendanceTrackerService $tracker): void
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
        return view('livewire.member.my-schedules');
    }
}
