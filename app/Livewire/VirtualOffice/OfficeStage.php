<?php

declare(strict_types=1);

namespace App\Livewire\VirtualOffice;

use App\Enums\PresenceStatus;
use App\Events\MessageSent;
use App\Events\OfficeInviteSent;
use App\Events\UserMovedZone;
use App\Events\UserStatusToggled;
use App\Models\Message;
use App\Models\Room;
use App\Models\User;
use App\Notifications\OfficeInviteNotification;
use App\Services\AttendanceTrackerService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * @property-read array<string, array{label: string, x: int, y: int, accent: string}> $zones
 * @property-read EloquentCollection<int, Room> $rooms
 * @property-read Collection<int, array{id: int, name: string, initials: string, zone: string, room_id: int|null, x: int, y: int, mic: bool, cam: bool, hand: bool, color: string}> $onlineRoster
 * @property-read Collection<int, array{id: int, name: string, initials: string, zone: string}> $proximityPeers
 * @property-read EloquentCollection<int, User> $invitableUsers
 * @property-read string $inviteLink
 */
#[Layout('layouts.app')]
#[Title('Virtual office')]
final class OfficeStage extends Component
{
    #[Locked]
    public int $userId;

    public ?int $activeRoomId = null;

    public string $currentZone = 'Studio A';

    public int $posX = 48;

    public int $posY = 56;

    public bool $micEnabled = true;

    public bool $cameraEnabled = false;

    public bool $handRaised = false;

    public string $search = '';

    public ?int $focusedUserId = null;

    public bool $showInviteModal = false;

    public string $inviteSearch = '';

    public string $inviteEmail = '';

    public ?string $inviteFeedback = null;

    /** @var array{inviter_id: int, inviter_name: string, inviter_initials: string, zone: string, room_id: int|null, join_url: string}|null */
    public ?array $pendingInvite = null;

    /** @var array<int, array{id: int, name: string, initials: string, role: string, current_room_id: int|null}> */
    public array $echoOnlineMembers = [];

    /** @var array<int, array{zone: string, x: int, y: int, mic: bool, cam: bool, hand: bool}> */
    public array $liveStates = [];

    public function mount(AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();
        $this->userId = (int) ($user->id ?? 0);

        $requestedZone = request()->query('zone');
        if (is_string($requestedZone) && isset($this->zones[$requestedZone])) {
            $this->currentZone = $requestedZone;
            $this->posX = $this->zones[$requestedZone]['x'];
            $this->posY = $this->zones[$requestedZone]['y'];
        }

        $requestedRoomId = request()->query('room');

        if ($user !== null) {
            $targetRoom = is_numeric($requestedRoomId)
                ? Room::query()->where('is_active', true)->find((int) $requestedRoomId)
                : null;

            if ($targetRoom !== null) {
                $tracker->joinRoom($user, $targetRoom);
                $this->activeRoomId = $targetRoom->id;
            } elseif ($user->current_room_id === null) {
                $defaultRoom = Room::query()->where('is_active', true)->orderBy('id')->first();
                if ($defaultRoom !== null) {
                    $tracker->joinRoom($user, $defaultRoom);
                    $this->activeRoomId = $defaultRoom->id;
                }
            } else {
                $this->activeRoomId = $user->current_room_id;
            }

            if ($user->presence_status === PresenceStatus::Offline) {
                $tracker->updateStatus($user, PresenceStatus::Online, $this->micEnabled, $this->cameraEnabled);
            }
        }
    }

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

    /**
     * @param  array{user_id?: int, zone?: string, x?: int, y?: int}  $payload
     */
    #[On('echo-presence:office,UserMovedZone')]
    public function handleMovedZone(array $payload): void
    {
        $uid = (int) ($payload['user_id'] ?? 0);

        if ($uid === 0) {
            return;
        }

        $existing = $this->liveStates[$uid] ?? ['zone' => 'Studio A', 'x' => 50, 'y' => 50, 'mic' => true, 'cam' => false, 'hand' => false];

        $this->liveStates[$uid] = [
            'zone' => (string) ($payload['zone'] ?? $existing['zone']),
            'x' => (int) ($payload['x'] ?? $existing['x']),
            'y' => (int) ($payload['y'] ?? $existing['y']),
            'mic' => $existing['mic'],
            'cam' => $existing['cam'],
            'hand' => $existing['hand'],
        ];

        unset($this->onlineRoster, $this->proximityPeers);
    }

    /**
     * @param  array{user_id?: int, mic_enabled?: bool, camera_enabled?: bool, hand_raised?: bool}  $payload
     */
    #[On('echo-presence:office,UserStatusToggled')]
    public function handleStatusToggled(array $payload): void
    {
        $uid = (int) ($payload['user_id'] ?? 0);

        if ($uid === 0) {
            return;
        }

        $existing = $this->liveStates[$uid] ?? ['zone' => 'Studio A', 'x' => 50, 'y' => 50, 'mic' => true, 'cam' => false, 'hand' => false];

        $this->liveStates[$uid] = [
            'zone' => $existing['zone'],
            'x' => $existing['x'],
            'y' => $existing['y'],
            'mic' => (bool) ($payload['mic_enabled'] ?? $existing['mic']),
            'cam' => (bool) ($payload['camera_enabled'] ?? $existing['cam']),
            'hand' => (bool) ($payload['hand_raised'] ?? $existing['hand']),
        ];

        unset($this->onlineRoster);
    }

    #[On('echo-presence:office,UserEnteredRoom')]
    #[On('echo-presence:office,UserLeftRoom')]
    #[On('echo-presence:office,AttendanceRecorded')]
    public function refreshStage(): void
    {
        unset($this->onlineRoster, $this->rooms, $this->proximityPeers);
    }

    #[On('cirvo-global-search')]
    public function applyGlobalSearch(string $query = ''): void
    {
        $this->search = trim($query);
        unset($this->onlineRoster);
    }

    /**
     * @param  array{inviter_id?: int, inviter_name?: string, inviter_initials?: string, zone?: string, room_id?: int|null, join_url?: string}  $payload
     */
    #[On('echo-private:user.{userId},OfficeInviteSent')]
    public function handleIncomingInvite(array $payload): void
    {
        $this->pendingInvite = [
            'inviter_id' => (int) ($payload['inviter_id'] ?? 0),
            'inviter_name' => (string) ($payload['inviter_name'] ?? 'A teammate'),
            'inviter_initials' => (string) ($payload['inviter_initials'] ?? 'C'),
            'zone' => (string) ($payload['zone'] ?? 'Studio A'),
            'room_id' => isset($payload['room_id']) ? (int) $payload['room_id'] : null,
            'join_url' => (string) ($payload['join_url'] ?? route('office')),
        ];
    }

    /**
     * @return EloquentCollection<int, User>
     */
    #[Computed]
    public function invitableUsers(): EloquentCollection
    {
        return User::query()
            ->whereKeyNot($this->userId)
            ->when($this->inviteSearch !== '', function ($q): void {
                $term = "%{$this->inviteSearch}%";
                $q->where(fn ($sq) => $sq->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function inviteLink(): string
    {
        return route('office', [
            'zone' => $this->currentZone,
            'room' => $this->activeRoomId,
        ]);
    }

    public function openInviteModal(): void
    {
        $this->inviteFeedback = null;
        $this->showInviteModal = true;
    }

    public function closeInviteModal(): void
    {
        $this->showInviteModal = false;
        $this->reset(['inviteSearch', 'inviteEmail', 'inviteFeedback']);
    }

    public function inviteUser(int $targetUserId): void
    {
        $inviter = Auth::user();
        $invitee = User::query()->findOrFail($targetUserId);

        if ($inviter === null) {
            return;
        }

        $joinUrl = $this->inviteLink;

        broadcast(OfficeInviteSent::create(
            $inviter,
            $invitee->id,
            $this->currentZone,
            $this->activeRoomId,
            $joinUrl,
        ));

        $message = Message::query()->create([
            'sender_id' => $inviter->id,
            'receiver_id' => $invitee->id,
            'body' => "Invited you to join {$this->currentZone} in the Virtual Office: {$joinUrl}",
        ]);

        broadcast(MessageSent::fromModel($message));

        $this->inviteFeedback = "Live invite sent to {$invitee->name} for {$this->currentZone}.";
        unset($this->invitableUsers);
    }

    public function sendEmailInvite(): void
    {
        $validated = $this->validate([
            'inviteEmail' => ['required', 'string', 'email', 'max:255'],
        ]);

        $inviter = Auth::user();

        if ($inviter === null) {
            return;
        }

        $workspaceName = $inviter->company->name ?? 'Masar HQ';

        Notification::route('mail', $validated['inviteEmail'])
            ->notify(new OfficeInviteNotification(
                $inviter->name,
                $workspaceName,
                $this->currentZone,
                $this->inviteLink,
            ));

        $this->inviteFeedback = "Email invite sent to {$validated['inviteEmail']}.";
        $this->reset('inviteEmail');
    }

    public function acceptPendingInvite(AttendanceTrackerService $tracker): void
    {
        if ($this->pendingInvite === null) {
            return;
        }

        $zone = $this->pendingInvite['zone'];
        $roomId = $this->pendingInvite['room_id'];
        $this->pendingInvite = null;

        $user = Auth::user();
        if ($user !== null && $roomId !== null && $user->current_room_id !== $roomId) {
            $room = Room::query()->where('is_active', true)->find($roomId);
            if ($room !== null) {
                $tracker->joinRoom($user, $room);
                $this->activeRoomId = $room->id;
            }
        }

        if (isset($this->zones[$zone])) {
            $this->moveToZone($zone, $tracker);
        }
    }

    public function dismissPendingInvite(): void
    {
        $this->pendingInvite = null;
    }

    /**
     * @return array<string, array{label: string, x: int, y: int, accent: string}>
     */
    #[Computed]
    public function zones(): array
    {
        return [
            'Studio A' => ['label' => 'Studio A', 'x' => 30, 'y' => 34, 'accent' => 'blue'],
            'Lounge' => ['label' => 'Lounge', 'x' => 70, 'y' => 32, 'accent' => 'violet'],
            'Mentor desks' => ['label' => 'Mentor desks', 'x' => 36, 'y' => 72, 'accent' => 'cyan'],
            'Focus room' => ['label' => 'Focus room', 'x' => 74, 'y' => 70, 'accent' => 'emerald'],
        ];
    }

    /**
     * @return EloquentCollection<int, Room>
     */
    #[Computed]
    public function rooms(): EloquentCollection
    {
        return Room::query()->where('is_active', true)->orderBy('id')->get();
    }

    /**
     * @return Collection<int, array{
     *     id: int,
     *     name: string,
     *     initials: string,
     *     zone: string,
     *     room_id: int|null,
     *     x: int,
     *     y: int,
     *     mic: bool,
     *     cam: bool,
     *     hand: bool,
     *     color: string
     * }>
     */
    #[Computed]
    public function onlineRoster(): Collection
    {
        $palette = [
            'bg-blue-500',
            'bg-violet-500',
            'bg-cyan-500',
            'bg-emerald-500',
            'bg-amber-500',
            'bg-rose-500',
            'bg-indigo-500',
            'bg-teal-500',
        ];

        $zoneNames = array_keys($this->zones);
        $roomMap = $this->rooms->keyBy('id');

        $users = User::query()
            ->whereIn('presence_status', [
                PresenceStatus::InRoom->value,
                PresenceStatus::Online->value,
                PresenceStatus::Away->value,
            ])
            ->when($this->search !== '', function ($q): void {
                $term = "%{$this->search}%";
                $q->where(fn ($sq) => $sq->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$this->userId])
            ->orderBy('name')
            ->get();

        return $users->values()->map(function (User $member, int $index) use ($palette, $zoneNames, $roomMap): array {
            $fallbackZone = $zoneNames[$index % count($zoneNames)];
            $zoneCoords = $this->zones[$fallbackZone];

            if ($member->id === $this->userId) {
                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'initials' => $member->initials(),
                    'zone' => $this->currentZone,
                    'room_id' => $this->activeRoomId,
                    'x' => $this->posX,
                    'y' => $this->posY,
                    'mic' => $this->micEnabled,
                    'cam' => $this->cameraEnabled,
                    'hand' => $this->handRaised,
                    'color' => 'bg-cyan-500',
                ];
            }

            $state = $this->liveStates[$member->id] ?? null;
            $roomName = $member->current_room_id !== null ? ($roomMap->get($member->current_room_id)->name ?? $fallbackZone) : $fallbackZone;
            $resolvedZone = $state['zone'] ?? (isset($this->zones[$roomName]) ? $roomName : $fallbackZone);
            $offsetX = (($member->id * 7) % 11) - 5;
            $offsetY = (($member->id * 5) % 9) - 4;

            return [
                'id' => $member->id,
                'name' => $member->name,
                'initials' => $member->initials(),
                'zone' => $resolvedZone,
                'room_id' => $member->current_room_id,
                'x' => $state['x'] ?? max(12, min(88, $zoneCoords['x'] + $offsetX)),
                'y' => $state['y'] ?? max(16, min(84, $zoneCoords['y'] + $offsetY)),
                'mic' => $state['mic'] ?? true,
                'cam' => $state['cam'] ?? false,
                'hand' => $state['hand'] ?? false,
                'color' => $palette[$member->id % count($palette)],
            ];
        });
    }

    /**
     * @return Collection<int, array{id: int, name: string, initials: string, zone: string}>
     */
    #[Computed]
    public function proximityPeers(): Collection
    {
        return $this->onlineRoster
            ->filter(function (array $member): bool {
                if ($member['id'] === $this->userId) {
                    return false;
                }

                $dx = $member['x'] - $this->posX;
                $dy = $member['y'] - $this->posY;

                return hypot($dx, $dy) <= 18.0;
            })
            ->map(fn (array $m): array => [
                'id' => $m['id'],
                'name' => $m['name'],
                'initials' => $m['initials'],
                'zone' => $m['zone'],
            ])
            ->values();
    }

    public function moveToZone(string $zone, AttendanceTrackerService $tracker): void
    {
        if (! isset($this->zones[$zone])) {
            return;
        }

        $coords = $this->zones[$zone];
        $this->currentZone = $zone;
        $this->posX = $coords['x'];
        $this->posY = $coords['y'];

        $user = Auth::user();
        $zoneIndex = array_search($zone, array_keys($this->zones), true);
        $targetRoom = $zoneIndex !== false ? $this->rooms->values()->get((int) $zoneIndex) : null;

        if ($user !== null) {
            if ($targetRoom instanceof Room && $user->current_room_id !== $targetRoom->id) {
                $tracker->joinRoom($user, $targetRoom);
                $this->activeRoomId = $targetRoom->id;
            }

            broadcast(UserMovedZone::fromUser($user, $zone, $this->activeRoomId, $this->posX, $this->posY));
        }

        unset($this->onlineRoster, $this->proximityPeers);
    }

    public function focusMember(int $memberId, AttendanceTrackerService $tracker): void
    {
        $target = $this->onlineRoster->firstWhere('id', $memberId);

        if ($target === null) {
            return;
        }

        $this->focusedUserId = $memberId;
        $this->currentZone = $target['zone'];
        $this->posX = max(14, min(86, $target['x'] + 4));
        $this->posY = max(18, min(82, $target['y'] + 4));

        $user = Auth::user();
        if ($user !== null) {
            if ($target['room_id'] !== null && $user->current_room_id !== $target['room_id']) {
                $room = Room::query()->where('is_active', true)->find($target['room_id']);
                if ($room !== null) {
                    $tracker->joinRoom($user, $room);
                    $this->activeRoomId = $room->id;
                }
            }

            broadcast(UserMovedZone::fromUser($user, $this->currentZone, $this->activeRoomId, $this->posX, $this->posY));
        }

        unset($this->onlineRoster, $this->proximityPeers);
    }

    public function toggleMic(AttendanceTrackerService $tracker): void
    {
        $this->micEnabled = ! $this->micEnabled;
        $this->broadcastToggles($tracker);
    }

    public function toggleCamera(AttendanceTrackerService $tracker): void
    {
        $this->cameraEnabled = ! $this->cameraEnabled;
        $this->broadcastToggles($tracker);
    }

    public function toggleHand(AttendanceTrackerService $tracker): void
    {
        $this->handRaised = ! $this->handRaised;
        $this->broadcastToggles($tracker);
    }

    public function leaveOffice(AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();

        if ($user !== null) {
            $tracker->leaveRoom($user);
        }

        $targetRoute = $user?->canManage() === true
            ? route('admin.overview')
            : route('dashboard');

        $this->redirect($targetRoute, navigate: true);
    }

    private function broadcastToggles(AttendanceTrackerService $tracker): void
    {
        $user = Auth::user();

        if ($user === null) {
            return;
        }

        $status = $user->current_room_id !== null ? PresenceStatus::InRoom : PresenceStatus::Online;
        $tracker->updateStatus($user, $status, $this->micEnabled, $this->cameraEnabled);

        broadcast(UserStatusToggled::fromUser(
            $user,
            $this->micEnabled,
            $this->cameraEnabled,
            $this->handRaised,
        ));

        unset($this->onlineRoster);
    }

    public function render(): View
    {
        return view('livewire.virtual-office.office-stage');
    }
}
