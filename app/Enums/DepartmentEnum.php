<?php

namespace App\Enums;

enum DepartmentEnum: string
{
    public const IT = 'IT';
    public const SUPPORT = 'Support';
    public const HR = 'HR';

    public static function all(): array
    {
        return [
            self::IT,
            self::SUPPORT,
            self::HR,
        ];
    }
}
