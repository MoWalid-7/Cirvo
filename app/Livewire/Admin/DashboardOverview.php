<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Enums\AttendanceStatus;
use App\Enums\PresenceStatus;
use App\Enums\UserRole;
use App\Models\Attendance;
use App\Models\Room;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard')]
final class DashboardOverview extends Component
{
    public string $teamFilter = 'all';

    public string $selectedDate = '';

    public string $search = '';

    public function mount(): void
    {
        $tz = Auth::user()->timezone ?? 'UTC';
        $this->selectedDate = Carbon::now($tz)->toDateString();
    }

    #[On('echo-presence:office,UserEnteredRoom')]
    #[On('echo-presence:office,UserLeftRoom')]
    #[On('echo-presence:office,UserStatusUpdated')]
    #[On('echo-private:attendance,AttendanceRecorded')]
    public function refreshRealtime(): void
    {
        unset(
            $this->kpis,
            $this->attendanceByDate,
            $this->punctuality14Days,
            $this->liveWatchMembers,
        );
    }

    #[On('cirvo-global-search')]
    public function applyGlobalSearch(string $query = ''): void
    {
        $this->search = trim($query);
        unset($this->liveWatchMembers, $this->attendanceByDate);
    }

    public function setTeamFilter(string $filter): void
    {
        $this->teamFilter = $filter;
        unset($this->kpis, $this->attendanceByDate, $this->liveWatchMembers);
    }

    public function shiftDate(int $days): void
    {
        $this->selectedDate = Carbon::parse($this->selectedDate)->addDays($days)->toDateString();
        unset($this->attendanceByDate);
    }

    public function resetToToday(): void
    {
        $tz = Auth::user()->timezone ?? 'UTC';
        $this->selectedDate = Carbon::now($tz)->toDateString();
        unset($this->attendanceByDate);
    }

    #[Computed]
    public function timeOfDayGreeting(): string
    {
        $tz = Auth::user()->timezone ?? 'UTC';
        $hour = Carbon::now($tz)->hour;

        if ($hour < 12) {
            return 'morning';
        }

        if ($hour < 17) {
            return 'afternoon';
        }

        return 'evening';
    }

    #[Computed]
    public function todayLabel(): string
    {
        $tz = Auth::user()->timezone ?? 'UTC';

        return Carbon::now($tz)->format('l, F j, Y');
    }

    #[Computed]
    public function selectedDateLabel(): string
    {
        return Carbon::parse($this->selectedDate)->format('l, F j, Y');
    }

    #[Computed]
    public function isTodaySelected(): bool
    {
        $tz = Auth::user()->timezone ?? 'UTC';

        return $this->selectedDate === Carbon::now($tz)->toDateString();
    }

    /**
     * @return array<int|string, string>
     */
    #[Computed]
    public function teamFilters(): array
    {
        $filters = ['all' => 'All teams'];

        $rooms = Room::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(4)
            ->get();

        foreach ($rooms as $room) {
            $key = (string) $room->id;
            $filters[$key] = $room->name;
        }

        return $filters;
    }

    /**
     * @return array{
     *     present: int,
     *     expected: int,
     *     late: int,
     *     late_delta: int,
     *     absent: int,
     *     pending: int
     * }
     */
    #[Computed]
    public function kpis(): array
    {
        $roomFilter = $this->teamFilter !== 'all' ? (int) $this->teamFilter : null;

        $expected = User::query()
            ->whereIn('role', [UserRole::Member->value, UserRole::Student->value])
            ->when($roomFilter !== null, fn (Builder $q) => $q->where('current_room_id', $roomFilter))
            ->count();

        $presentNow = User::query()
            ->whereIn('presence_status', [PresenceStatus::InRoom->value, PresenceStatus::Online->value])
            ->when($roomFilter !== null, fn (Builder $q) => $q->where('current_room_id', $roomFilter))
            ->count();

        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();
        $yesterdayStart = Carbon::yesterday()->startOfDay();
        $yesterdayEnd = Carbon::yesterday()->endOfDay();

        $todayQuery = Attendance::query()
            ->whereHas('schedule', function (Builder $q) use ($todayStart, $todayEnd, $roomFilter): void {
                $q->whereBetween('starts_at', [$todayStart, $todayEnd])
                    ->when($roomFilter !== null, fn (Builder $sq) => $sq->where('room_id', $roomFilter));
            });

        $lateToday = (clone $todayQuery)->where('status', AttendanceStatus::Late->value)->count();
        $absentToday = (clone $todayQuery)->where('status', AttendanceStatus::Absent->value)->count();
        $excusedToday = (clone $todayQuery)->where('status', AttendanceStatus::Excused->value)->count();

        $lateYesterday = Attendance::query()
            ->where('status', AttendanceStatus::Late->value)
            ->whereHas('schedule', function (Builder $q) use ($yesterdayStart, $yesterdayEnd, $roomFilter): void {
                $q->whereBetween('starts_at', [$yesterdayStart, $yesterdayEnd])
                    ->when($roomFilter !== null, fn (Builder $sq) => $sq->where('room_id', $roomFilter));
            })
            ->count();

        return [
            'present' => $presentNow,
            'expected' => max($expected, $presentNow),
            'late' => $lateToday,
            'late_delta' => max(0, $lateToday - $lateYesterday),
            'absent' => $absentToday,
            'pending' => $excusedToday,
        ];
    }

    /**
     * @return array{
     *     late: Collection<int, Attendance>,
     *     absent: Collection<int, Attendance>
     * }
     */
    #[Computed]
    public function attendanceByDate(): array
    {
        $target = Carbon::parse($this->selectedDate);
        $start = $target->copy()->startOfDay();
        $end = $target->copy()->endOfDay();
        $roomFilter = $this->teamFilter !== 'all' ? (int) $this->teamFilter : null;

        $baseQuery = Attendance::query()
            ->with(['user', 'schedule.room'])
            ->whereHas('schedule', function (Builder $q) use ($start, $end, $roomFilter): void {
                $q->whereBetween('starts_at', [$start, $end])
                    ->when($roomFilter !== null, fn (Builder $sq) => $sq->where('room_id', $roomFilter));
            })
            ->when($this->search !== '', function (Builder $q): void {
                $term = "%{$this->search}%";
                $q->whereHas('user', fn (Builder $uq) => $uq->where('name', 'like', $term)->orWhere('email', 'like', $term));
            });

        return [
            'late' => (clone $baseQuery)
                ->where('status', AttendanceStatus::Late->value)
                ->orderByDesc('lateness_minutes')
                ->limit(5)
                ->get(),
            'absent' => (clone $baseQuery)
                ->where('status', AttendanceStatus::Absent->value)
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * @return array<int, array{
     *     date: string,
     *     short: string,
     *     on_time: int,
     *     late: int,
     *     absent: int,
     *     on_time_pct: int,
     *     late_pct: int,
     *     absent_pct: int
     * }>
     */
    #[Computed]
    public function punctuality14Days(): array
    {
        $start = Carbon::today()->subDays(13)->startOfDay();
        $end = Carbon::today()->endOfDay();

        $records = Attendance::query()
            ->with('schedule')
            ->whereHas('schedule', fn (Builder $q) => $q->whereBetween('starts_at', [$start, $end]))
            ->get()
            ->groupBy(fn (Attendance $att): string => $att->schedule?->starts_at->toDateString() ?? '');

        $days = [];

        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $key = $day->toDateString();
            $dayRecords = $records->get($key) ?? new Collection;

            $onTime = $dayRecords->where('status', AttendanceStatus::Present)->count();
            $late = $dayRecords->where('status', AttendanceStatus::Late)->count();
            $absent = $dayRecords->where('status', AttendanceStatus::Absent)->count();
            $total = $onTime + $late + $absent;

            $days[] = [
                'date' => $day->format('M j'),
                'short' => $day->format('j'),
                'on_time' => $onTime,
                'late' => $late,
                'absent' => $absent,
                'on_time_pct' => $total > 0 ? (int) round(($onTime / $total) * 100) : 0,
                'late_pct' => $total > 0 ? (int) round(($late / $total) * 100) : 0,
                'absent_pct' => $total > 0 ? (int) max(0, 100 - (int) round(($onTime / $total) * 100) - (int) round(($late / $total) * 100)) : 0,
            ];
        }

        return $days;
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function liveWatchMembers(): Collection
    {
        $roomFilter = $this->teamFilter !== 'all' ? (int) $this->teamFilter : null;

        return User::query()
            ->with([
                'currentRoom',
                'attendances' => fn ($q) => $q->latest('updated_at')->limit(1),
            ])
            ->when($roomFilter !== null, fn (Builder $q) => $q->where('current_room_id', $roomFilter))
            ->when($this->search !== '', function (Builder $q): void {
                $term = "%{$this->search}%";
                $q->where(fn (Builder $sq) => $sq->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->orderByRaw("CASE presence_status WHEN 'in_room' THEN 0 WHEN 'online' THEN 1 WHEN 'away' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->limit(10)
            ->get();
    }

    public function render(): View
    {
        return view('livewire.admin.dashboard-overview');
    }
}
