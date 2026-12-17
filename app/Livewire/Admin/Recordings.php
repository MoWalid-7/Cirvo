<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\Recording;
use App\Models\Schedule;
use App\Services\GoogleDriveSyncService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Recordings & Google Drive Sync')]
final class Recordings extends Component
{
    public int $scheduleId = 0;

    public string $title = '';

    public string $driveFileId = '';

    public int $durationMinutes = 45;

    public function mount(): void
    {
        $this->scheduleId = (int) (Schedule::query()->latest('starts_at')->value('id') ?? 0);
    }

    /**
     * @return Collection<int, Schedule>
     */
    #[Computed]
    public function schedules(): Collection
    {
        return Schedule::query()->with('room')->latest('starts_at')->limit(30)->get();
    }

    /**
     * @return Collection<int, Recording>
     */
    #[Computed]
    public function recordings(): Collection
    {
        return Recording::query()
            ->with(['schedule', 'room'])
            ->latest('created_at')
            ->get();
    }

    public function syncRecording(GoogleDriveSyncService $drive): void
    {
        $validated = $this->validate([
            'scheduleId' => ['required', 'exists:schedules,id'],
            'title' => ['nullable', 'string', 'max:180'],
            'driveFileId' => ['required', 'string', 'max:120'],
            'durationMinutes' => ['required', 'integer', 'min:1', 'max:600'],
        ]);

        /** @var Schedule $schedule */
        $schedule = Schedule::query()->findOrFail((int) $validated['scheduleId']);
        $recording = $drive->createPendingRecording(
            $schedule,
            filled($validated['title']) ? $validated['title'] : null,
        );

        $drive->syncMetadata(
            $recording,
            trim($validated['driveFileId']),
            $validated['durationMinutes'] * 60,
        );

        $this->reset(['title', 'driveFileId']);
        unset($this->recordings);
    }

    public function render(): View
    {
        return view('livewire.admin.recordings');
    }
}
