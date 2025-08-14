<?php

namespace App\Enums;

enum AssetStatusEnum: string
{
    public const ASSIGNED = 'Assigned';
    public const NOTASSIGNED = 'Not Assigned';
    public const DISCARDED = 'Discarded';

    public static function all(): array
    {
        return [
            self::ASSIGNED,
            self::NOTASSIGNED,
            self::DISCARDED,
        ];
    }
}
