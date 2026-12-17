<?php

declare(strict_types=1);

namespace App\Enums;

enum RoomType: string
{
    case Office = 'office';
    case Classroom = 'classroom';
    case Meeting = 'meeting';

    public function label(): string
    {
        return match ($this) {
            self::Office => 'Virtual Office',
            self::Classroom => 'Classroom',
            self::Meeting => 'Meeting Room',
        };
    }
}
