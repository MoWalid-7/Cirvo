<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $schedule_id
 * @property int $user_id
 * @property Carbon|null $joined_at
 * @property Carbon|null $left_at
 * @property int $duration_seconds
 * @property AttendanceStatus $status
 * @property int $lateness_minutes
 * @property string|null $excuse_note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'schedule_id',
    'user_id',
    'joined_at',
    'left_at',
    'duration_seconds',
    'status',
    'lateness_minutes',
    'excuse_note',
])]
class Attendance extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    /** @var array<string, mixed> */
    protected $attributes = [
        'duration_seconds' => 0,
        'lateness_minutes' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'schedule_id' => 'integer',
            'user_id' => 'integer',
            'joined_at' => 'datetime',
            'left_at' => 'datetime',
            'duration_seconds' => 'integer',
            'status' => AttendanceStatus::class,
            'lateness_minutes' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Schedule, $this>
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
