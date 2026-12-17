<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\PresenceStatus;
use App\Models\Room;
use App\Models\User;
use App\Services\AttendanceTrackerService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Virtual Office')]
final class VirtualOffice extends Component
{
    public string $typeFilter = 'all';

    /** @var array<int, array{id: int, name: string, initials: string, role: string, current_room_id: int|null}> */
    public array $echoOnlineMembers = [];

    /**
     * @param  array<int, array{id: int, name: string, initials: string, role: string, current_room_id: int|null}>  $users
     */
    #[On('echo-presence:office,here')]
    public function handleHere(array $users): void
    {
        $this->echoOnlineMembers = $users;
    }

    /**
     * @param  array{id: int, name: string, initials: string, role: string, current_room_id: int|null}  $user
     */
    #[On('echo-presence:office,joining')]
    public function handleJoining(array $user): void
    {
        $filtered = array_values(array_filter(
            $this->echoOnlineMembers,
            fn (array $item): bool => $item['id'] !== $user['id'],
        ));

        $this->echoOnlineMembers = [...$filtered, $user];
    }

    /**
     * @param  array{id: int, name: string, initials: string, role: string, current_room_id: int|null}  $user
     */
    #[On('echo-presence:office,leaving')]
    public function handleLeaving(array $user): void
    {
        $this->echoOnlineMembers = array_values(array_filter(
            $this->echoOnlineMembers,
            fn (array $item): bool => $item['id'] !== $user['id'],
        ));
    }

    #[On('echo-presence:office,UserEnteredRoom')]
    #[On('echo-presence:office,UserLeftRoom')]
    #[On('echo-presence:office,UserStatusUpdated')]
    public function refreshRooms(): void
    {
        unset($this->rooms, $this->lobbyUsers);
    }

    /**
     * @return Collection<int, Room>
     */
    #[Computed]
    public function rooms(): Collection
    {
        return Room::query()
            ->where('is_active', true)
            ->when($this->typeFilter !== 'all', fn ($q) => $q->where('type', $this->typeFilter))
            ->with([
                'occupants' => fn ($q) => $q->orderBy('name'),
                'schedules' => fn ($q) => $q->where('starts_at', '<=', now())->where('ends_at', '>=', now()),
            ])
            ->orderBy('name')
            ->get();
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function lobbyUsers(): Collection
    {
        return User::query()
            ->whereNull('current_room_id')
            ->whereIn('presence_status', [PresenceStatus::Online->value, PresenceStatus::Away->value])
            ->orderBy('name')
            ->get();
    }

    public function enterRoom(int $roomId, AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();
        $room = Room::query()->where('is_active', true)->findOrFail($roomId);

        if ($user !== null) {
            $tracker->joinRoom($user, $room);
        }

        $this->redirect(route('rooms.show', $room), navigate: true);
    }

    public function leaveCurrentRoom(AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();

        if ($user !== null) {
            $tracker->leaveRoom($user);
        }

        $this->refreshRooms();
    }

    public function setPresence(string $status, AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();
        $enum = PresenceStatus::tryFrom($status);

        if ($user !== null && $enum !== null && $enum !== PresenceStatus::InRoom) {
            $tracker->updateStatus($user, $enum, false, false);
        }

        $this->refreshRooms();
    }

    public function render(): View
    {
        return view('livewire.virtual-office');
    }
}
