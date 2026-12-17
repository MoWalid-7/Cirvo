<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\RecordingStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $schedule_id
 * @property int $room_id
 * @property string $title
 * @property string|null $drive_file_id
 * @property string|null $drive_url
 * @property int $duration_seconds
 * @property RecordingStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'schedule_id',
    'room_id',
    'title',
    'drive_file_id',
    'drive_url',
    'duration_seconds',
    'status',
])]
class Recording extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'schedule_id' => 'integer',
            'room_id' => 'integer',
            'duration_seconds' => 'integer',
            'status' => RecordingStatus::class,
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
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
