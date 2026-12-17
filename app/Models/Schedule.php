<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $room_id
 * @property int $host_id
 * @property string $title
 * @property CarbonInterface $starts_at
 * @property CarbonInterface $ends_at
 * @property int $grace_period_minutes
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
#[Fillable([
    'room_id',
    'host_id',
    'title',
    'starts_at',
    'ends_at',
    'grace_period_minutes',
])]
class Schedule extends Model
{
    /** @use HasFactory<Factory<self>> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'room_id' => 'integer',
            'host_id' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'grace_period_minutes' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    /**
     * @return HasMany<Attendance, $this>
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * @return HasMany<Recording, $this>
     */
    public function recordings(): HasMany
    {
        return $this->hasMany(Recording::class);
    }

    public function graceDeadline(): CarbonInterface
    {
        return $this->starts_at->copy()->addMinutes($this->grace_period_minutes);
    }

    public function isActiveAt(?CarbonInterface $moment = null): bool
    {
        $now = $moment ?? now();

        return $now->betweenIncluded($this->starts_at, $this->ends_at);
    }
}
