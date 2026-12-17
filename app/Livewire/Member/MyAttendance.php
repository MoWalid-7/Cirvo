<?php

declare(strict_types=1);

namespace App\Livewire\Member;

use App\Models\Attendance;
use App\Services\ReportService;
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
#[Title('My Attendance')]
final class MyAttendance extends Component
{
    #[Locked]
    public int $userId;

    public function mount(): void
    {
        $this->userId = (int) Auth::id();
    }

    #[On('echo-private:user.{userId},AttendanceRecorded')]
    public function refreshAttendance(): void
    {
        unset($this->summary, $this->records);
    }

    /**
     * @return array<string, mixed>
     */
    #[Computed]
    public function summary(): array
    {
        $user = Auth::user();

        return $user !== null
            ? app(ReportService::class)->studentSummary($user)
            : [];
    }

    /**
     * @return Collection<int, Attendance>
     */
    #[Computed]
    public function records(): Collection
    {
        return Attendance::query()
            ->with(['schedule.room'])
            ->where('user_id', $this->userId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function render(): View
    {
        return view('livewire.member.my-attendance');
    }
}
