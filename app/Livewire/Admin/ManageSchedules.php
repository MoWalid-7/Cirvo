<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Manage Schedules')]
final class ManageSchedules extends Component
{
    public string $title = '';

    public int $roomId = 0;

    public int $hostId = 0;

    public string $startsAt = '';

    public string $endsAt = '';

    public int $gracePeriodMinutes = 5;

    public function mount(): void
    {
        $this->roomId = (int) (Room::query()->where('is_active', true)->value('id') ?? 0);
        $this->hostId = (int) Auth::id();
        $this->startsAt = now()->startOfHour()->addHour()->format('Y-m-d\TH:i');
        $this->endsAt = now()->startOfHour()->addHours(2)->format('Y-m-d\TH:i');
    }

    /**
     * @return Collection<int, Room>
     */
    #[Computed]
    public function rooms(): Collection
    {
        return Room::query()->where('is_active', true)->orderBy('name')->get();
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function hosts(): Collection
    {
        return User::query()->orderBy('name')->get();
    }

    /**
     * @return Collection<int, Schedule>
     */
    #[Computed]
    public function schedules(): Collection
    {
        return Schedule::query()
            ->with(['room', 'host'])
            ->withCount('attendances')
            ->orderByDesc('starts_at')
            ->limit(25)
            ->get();
    }

    public function createSchedule(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:160'],
            'roomId' => ['required', 'exists:rooms,id'],
            'hostId' => ['required', 'exists:users,id'],
            'startsAt' => ['required', 'date'],
            'endsAt' => ['required', 'date', 'after:startsAt'],
            'gracePeriodMinutes' => ['required', 'integer', 'min:0', 'max:60'],
        ]);

        Schedule::query()->create([
            'room_id' => $validated['roomId'],
            'host_id' => $validated['hostId'],
            'title' => $validated['title'],
            'starts_at' => Carbon::parse($validated['startsAt']),
            'ends_at' => Carbon::parse($validated['endsAt']),
            'grace_period_minutes' => $validated['gracePeriodMinutes'],
        ]);

        $this->reset('title');
        unset($this->schedules);
    }

    public function deleteSchedule(int $scheduleId): void
    {
        Schedule::query()->whereKey($scheduleId)->delete();
        unset($this->schedules);
    }

    public function render(): View
    {
        return view('livewire.admin.manage-schedules');
    }
}
