<?php

declare(strict_types=1);

namespace App\Enums;

enum PresenceStatus: string
{
    case Online = 'online';
    case InRoom = 'in_room';
    case Away = 'away';
    case Offline = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'Online',
            self::InRoom => 'In Room',
            self::Away => 'Away',
            self::Offline => 'Offline',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Online => 'emerald',
            self::InRoom => 'blue',
            self::Away => 'amber',
            self::Offline => 'slate',
        };
    }
}
