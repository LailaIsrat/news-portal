<?php

namespace App\Enum;

enum UserStatus: int
{
    case ACTIVE = 1;
    case INACTIVE = 2;
    case PENDING = 3;
    case SUSPENDED = 4;
    case BANNED = 5;

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::INACTIVE => 'Inactive',
            self::PENDING => 'Pending',
            self::SUSPENDED => 'Suspended',
            self::BANNED => 'Banned',
        };
    }
}
