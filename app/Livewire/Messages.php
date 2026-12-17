<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Messages')]
final class Messages extends Component
{
    #[Locked]
    public int $userId;

    public ?int $selectedPeerId = null;

    public string $body = '';

    public function mount(): void
    {
        $this->userId = (int) Auth::id();
        $firstPeer = User::query()->whereKeyNot($this->userId)->orderBy('name')->first();
        $this->selectedPeerId = $firstPeer?->id;
        $this->markThreadRead();
    }

    #[On('echo-private:user.{userId},MessageSent')]
    public function receiveDirectMessage(): void
    {
        $this->markThreadRead();
        unset($this->thread, $this->peers);
    }

    public function selectPeer(int $peerId): void
    {
        $this->selectedPeerId = $peerId;
        $this->markThreadRead();
        unset($this->thread, $this->selectedPeer);
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function peers(): Collection
    {
        return User::query()
            ->whereKeyNot($this->userId)
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function selectedPeer(): ?User
    {
        return $this->selectedPeerId !== null
            ? User::query()->find($this->selectedPeerId)
            : null;
    }

    /**
     * @return Collection<int, Message>
     */
    #[Computed]
    public function thread(): Collection
    {
        if ($this->selectedPeerId === null) {
            return new Collection;
        }

        $peerId = $this->selectedPeerId;

        return Message::query()
            ->with(['sender', 'receiver'])
            ->whereNull('room_id')
            ->where(function ($query) use ($peerId): void {
                $query->where(function ($q) use ($peerId): void {
                    $q->where('sender_id', $this->userId)->where('receiver_id', $peerId);
                })->orWhere(function ($q) use ($peerId): void {
                    $q->where('sender_id', $peerId)->where('receiver_id', $this->userId);
                });
            })
            ->orderBy('created_at')
            ->get();
    }

    public function send(): void
    {
        if ($this->selectedPeerId === null) {
            return;
        }

        $validated = $this->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = Message::query()->create([
            'sender_id' => $this->userId,
            'receiver_id' => $this->selectedPeerId,
            'body' => trim($validated['body']),
        ]);

        broadcast(MessageSent::fromModel($message));

        $this->reset('body');
        unset($this->thread);
    }

    private function markThreadRead(): void
    {
        if ($this->selectedPeerId === null) {
            return;
        }

        Message::query()
            ->whereNull('room_id')
            ->where('sender_id', $this->selectedPeerId)
            ->where('receiver_id', $this->userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function render(): View
    {
        return view('livewire.messages');
    }
}
