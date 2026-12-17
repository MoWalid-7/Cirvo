<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Enums\PresenceStatus;
use App\Events\MessageSent;
use App\Models\Attendance;
use App\Models\Message;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use App\Services\AttendanceTrackerService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * @property-read Room $room
 * @property-read Schedule|null $activeSchedule
 */
#[Layout('layouts.cirvo')]
#[Title('Live Room')]
final class RoomView extends Component
{
    #[Locked]
    public int $roomId;

    public string $messageBody = '';

    public bool $micEnabled = true;

    public bool $cameraEnabled = false;

    public function mount(Room $room, AttendanceTrackerService $tracker): void
    {
        abort_unless($room->is_active, 404);

        $this->roomId = $room->id;
        $user = Auth::user();

        if ($user !== null && $user->current_room_id !== $room->id) {
            $tracker->joinRoom($user, $room);
        }
    }

    #[On('echo-presence:room.{roomId},UserEnteredRoom')]
    #[On('echo-presence:room.{roomId},UserLeftRoom')]
    #[On('echo-presence:room.{roomId},UserStatusUpdated')]
    #[On('echo-presence:room.{roomId},MessageSent')]
    #[On('echo-presence:room.{roomId},AttendanceRecorded')]
    public function refreshRoomState(): void
    {
        unset($this->room, $this->occupants, $this->activeSchedule, $this->myAttendance, $this->messages);
    }

    #[Computed]
    public function room(): Room
    {
        return Room::query()->findOrFail($this->roomId);
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function occupants(): Collection
    {
        return User::query()
            ->where('current_room_id', $this->roomId)
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function activeSchedule(): ?Schedule
    {
        return app(AttendanceTrackerService::class)->resolveActiveSchedule($this->room);
    }

    #[Computed]
    public function myAttendance(): ?Attendance
    {
        $schedule = $this->activeSchedule;
        $userId = Auth::id();

        if ($schedule === null || $userId === null) {
            return null;
        }

        return Attendance::query()
            ->where('schedule_id', $schedule->id)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * @return Collection<int, Message>
     */
    #[Computed]
    public function messages(): Collection
    {
        return Message::query()
            ->with('sender')
            ->where('room_id', $this->roomId)
            ->latest('created_at')
            ->limit(50)
            ->get()
            ->reverse()
            ->values();
    }

    public function sendMessage(): void
    {
        $validated = $this->validate([
            'messageBody' => ['required', 'string', 'max:2000'],
        ]);

        $userId = Auth::id();

        if ($userId === null) {
            return;
        }

        $message = Message::query()->create([
            'room_id' => $this->roomId,
            'sender_id' => $userId,
            'body' => trim($validated['messageBody']),
        ]);

        broadcast(MessageSent::fromModel($message));

        $this->reset('messageBody');
        unset($this->messages);
    }

    public function toggleMic(AttendanceTrackerService $tracker): void
    {
        $this->micEnabled = ! $this->micEnabled;
        $this->syncMediaStatus($tracker);
    }

    public function toggleCamera(AttendanceTrackerService $tracker): void
    {
        $this->cameraEnabled = ! $this->cameraEnabled;
        $this->syncMediaStatus($tracker);
    }

    public function toggleAway(AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();

        if ($user === null) {
            return;
        }

        $next = $user->presence_status === PresenceStatus::Away
            ? PresenceStatus::InRoom
            : PresenceStatus::Away;

        $tracker->updateStatus($user, $next, $this->micEnabled, $this->cameraEnabled);
        $this->refreshRoomState();
    }

    public function leaveRoom(AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();

        if ($user !== null) {
            $tracker->leaveRoom($user);
        }

        $this->redirect(route('office'), navigate: true);
    }

    private function syncMediaStatus(AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();

        if ($user === null) {
            return;
        }

        $status = $user->presence_status === PresenceStatus::Away
            ? PresenceStatus::Away
            : PresenceStatus::InRoom;

        $tracker->updateStatus($user, $status, $this->micEnabled, $this->cameraEnabled);
    }

    public function render(): View
    {
        return view('livewire.room-view');
    }
}
