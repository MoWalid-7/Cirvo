<?php

declare(strict_types=1);

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Late = 'late';
    case Absent = 'absent';
    case Excused = 'excused';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'Present',
            self::Late => 'Late',
            self::Absent => 'Absent',
            self::Excused => 'Excused',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Present => 'emerald',
            self::Late => 'amber',
            self::Absent => 'rose',
            self::Excused => 'blue',
        };
    }
}
