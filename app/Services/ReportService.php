<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\UserRole;
use App\Models\Attendance;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

final readonly class ReportService
{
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
    public function todaySummary(?CarbonInterface $date = null): array
    {
        $target = ($date ?? Carbon::today())->copy();
        $start = $target->copy()->startOfDay();
        $end = $target->copy()->endOfDay();

        $records = Attendance::query()
            ->with(['user', 'schedule.room'])
            ->whereHas('schedule', function (Builder $query) use ($start, $end): void {
                $query->whereBetween('starts_at', [$start, $end]);
            })
            ->orderByDesc('joined_at')
            ->get();

        $total = $records->count();
        $present = $records->where('status', AttendanceStatus::Present)->count();
        $late = $records->where('status', AttendanceStatus::Late)->count();
        $absent = $records->where('status', AttendanceStatus::Absent)->count();
        $excused = $records->where('status', AttendanceStatus::Excused)->count();

        $lateRecords = $records->where('status', AttendanceStatus::Late);
        $avgLateness = $lateRecords->isNotEmpty()
            ? round((float) $lateRecords->avg('lateness_minutes'), 1)
            : 0.0;

        $onTimeRate = $total > 0
            ? round(($present / $total) * 100, 1)
            : 0.0;

        return [
            'date' => $target->toDateString(),
            'total' => $total,
            'present' => $present,
            'late' => $late,
            'absent' => $absent,
            'excused' => $excused,
            'on_time_rate' => $onTimeRate,
            'avg_lateness_minutes' => $avgLateness,
            'records' => $records,
        ];
    }

    /**
     * @return array{
     *     user: User,
     *     total_sessions: int,
     *     present: int,
     *     late: int,
     *     absent: int,
     *     excused: int,
     *     attendance_rate: float,
     *     total_duration_seconds: int,
     *     avg_lateness_minutes: float
     * }
     */
    public function studentSummary(User $user, ?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $query = Attendance::query()
            ->where('user_id', $user->id)
            ->when($from !== null && $to !== null, function (Builder $q) use ($from, $to): void {
                $q->whereHas('schedule', function (Builder $sq) use ($from, $to): void {
                    $sq->whereBetween('starts_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);
                });
            });

        $records = $query->get();

        return $this->aggregateUserRecords($user, $records);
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
    public function allMembersSummary(?CarbonInterface $from = null, ?CarbonInterface $to = null): Collection
    {
        $users = User::query()
            ->whereIn('role', [UserRole::Member->value, UserRole::Student->value])
            ->with(['attendances' => function ($query) use ($from, $to): void {
                if ($from !== null && $to !== null) {
                    $query->whereHas('schedule', function (Builder $sq) use ($from, $to): void {
                        $sq->whereBetween('starts_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);
                    });
                }
            }])
            ->orderBy('name')
            ->get();

        return $users->map(fn (User $user): array => $this->aggregateUserRecords($user, $user->attendances));
    }

    /**
     * @param  Collection<int, Attendance>  $records
     * @return array{
     *     user: User,
     *     total_sessions: int,
     *     present: int,
     *     late: int,
     *     absent: int,
     *     excused: int,
     *     attendance_rate: float,
     *     total_duration_seconds: int,
     *     avg_lateness_minutes: float
     * }
     */
    private function aggregateUserRecords(User $user, Collection $records): array
    {
        $total = $records->count();
        $present = $records->where('status', AttendanceStatus::Present)->count();
        $late = $records->where('status', AttendanceStatus::Late)->count();
        $absent = $records->where('status', AttendanceStatus::Absent)->count();
        $excused = $records->where('status', AttendanceStatus::Excused)->count();

        $attended = $present + $late + $excused;
        $attendanceRate = $total > 0 ? round(($attended / $total) * 100, 1) : 0.0;
        $lateRecords = $records->where('status', AttendanceStatus::Late);
        $avgLateness = $lateRecords->isNotEmpty()
            ? round((float) $lateRecords->avg('lateness_minutes'), 1)
            : 0.0;

        return [
            'user' => $user,
            'total_sessions' => $total,
            'present' => $present,
            'late' => $late,
            'absent' => $absent,
            'excused' => $excused,
            'attendance_rate' => $attendanceRate,
            'total_duration_seconds' => (int) $records->sum('duration_seconds'),
            'avg_lateness_minutes' => $avgLateness,
        ];
    }
}
