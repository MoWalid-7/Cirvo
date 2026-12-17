<?php

declare(strict_types=1);

namespace App\Enums;

enum RecordingStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Synced = 'synced';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Processing => 'Processing',
            self::Synced => 'Synced to Drive',
            self::Failed => 'Sync Failed',
        };
    }
}
