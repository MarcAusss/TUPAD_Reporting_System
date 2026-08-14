<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMINISTRATOR = 'administrator';
    case PROJECT_MANAGER = 'project_manager';
    case LGU_PERSONNEL = 'lgu_personnel';

    public function label(): string
    {
        return match ($this) {
            self::ADMINISTRATOR => 'Administrator',
            self::PROJECT_MANAGER => 'Project Manager',
            self::LGU_PERSONNEL => 'LGU Personnel',
        };
    }
}