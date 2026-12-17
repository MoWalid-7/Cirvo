<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Member = 'member';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Manager => 'Manager',
            self::Member => 'Member',
            self::Student => 'Student',
        };
    }

    public function canManage(): bool
    {
        return match ($this) {
            self::Admin, self::Manager => true,
            self::Member, self::Student => false,
        };
    }
}
