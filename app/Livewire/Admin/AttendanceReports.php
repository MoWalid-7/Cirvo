<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\AttendanceStatus;
use App\Events\AttendanceRecorded;
use App\Models\Attendance;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cirvo')]
#[Title('Attendance Reports')]
final class AttendanceReports extends Component
{
    public string $selectedDate = '';

    public string $excuseDraft = '';

    public ?int $excusingAttendanceId = null;

    public function mount(): void
    {
        $this->selectedDate = now()->toDateString();
    }

    #[On('echo-private:attendance,AttendanceRecorded')]
    public function refreshReports(): void
    {
        unset($this->todayReport, $this->studentSummaries);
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
     *     avg_lateness_minutes: float,
     *     records: Collection<int, Attendance>
     * }
     */
    #[Computed]
    public function todayReport(): array
    {
        return app(ReportService::class)->todaySummary(Carbon::parse($this->selectedDate));
    }

    /**
     * @return Collection<int, array{
     *     user: User,
     *     total_sessions: int,
     *     present: int,
     *     late: int,
     *     absent: int,
     *     excused: int,
     *     attendance_rate: float,
     *     total_duration_seconds: int,
     *     avg_lateness_minutes: float
     * }>
     */
    #[Computed]
    public function studentSummaries(): Collection
    {
        return app(ReportService::class)->allMembersSummary();
    }

    public function startExcuse(int $attendanceId): void
    {
        $attendance = Attendance::query()->findOrFail($attendanceId);
        $this->excusingAttendanceId = $attendance->id;
        $this->excuseDraft = $attendance->excuse_note ?? '';
    }

    public function markExcused(): void
    {
        if ($this->excusingAttendanceId === null) {
            return;
        }

        $validated = $this->validate([
            'excuseDraft' => ['required', 'string', 'max:500'],
        ]);

        $attendance = Attendance::query()->with('schedule')->findOrFail($this->excusingAttendanceId);
        $attendance->forceFill([
            'status' => AttendanceStatus::Excused,
            'excuse_note' => $validated['excuseDraft'],
        ])->save();

        if ($attendance->schedule !== null) {
            broadcast(AttendanceRecorded::fromModel($attendance, $attendance->schedule->room_id));
        }

        $this->reset(['excusingAttendanceId', 'excuseDraft']);
        $this->refreshReports();
    }

    public function render(): View
    {
        return view('livewire.admin.attendance-reports');
    }
}
