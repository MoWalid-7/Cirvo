<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\RoomType;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Manage Rooms')]
final class ManageRooms extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $type = 'office';

    public int $capacity = 25;

    public bool $isActive = true;

    /**
     * @return Collection<int, Room>
     */
    #[Computed]
    public function rooms(): Collection
    {
        return Room::query()
            ->withCount('occupants')
            ->orderBy('name')
            ->get();
    }

    public function edit(int $roomId): void
    {
        $room = Room::query()->findOrFail($roomId);
        $this->editingId = $room->id;
        $this->name = $room->name;
        $this->type = $room->type->value;
        $this->capacity = $room->capacity;
        $this->isActive = $room->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::enum(RoomType::class)],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'isActive' => ['boolean'],
        ]);

        $slug = Str::slug($validated['name']);

        if ($this->editingId !== null) {
            $room = Room::query()->findOrFail($this->editingId);
            $room->forceFill([
                'name' => $validated['name'],
                'slug' => $slug.'-'.$room->id,
                'type' => $validated['type'],
                'capacity' => $validated['capacity'],
                'is_active' => $this->isActive,
            ])->save();
        } else {
            Room::query()->create([
                'name' => $validated['name'],
                'slug' => $slug.'-'.Str::lower(Str::random(4)),
                'type' => $validated['type'],
                'capacity' => $validated['capacity'],
                'is_active' => $this->isActive,
                'settings' => ['mic_default' => true, 'recording_auto_sync' => true],
            ]);
        }

        $this->reset(['editingId', 'name', 'capacity']);
        $this->type = RoomType::Office->value;
        $this->capacity = 25;
        $this->isActive = true;
        unset($this->rooms);
    }

    public function toggleActive(int $roomId): void
    {
        $room = Room::query()->findOrFail($roomId);
        $room->forceFill(['is_active' => ! $room->is_active])->save();
        unset($this->rooms);
    }

    public function render(): View
    {
        return view('livewire.admin.manage-rooms');
    }
}
