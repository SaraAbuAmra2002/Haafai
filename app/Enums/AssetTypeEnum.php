<?php

namespace App\Enums;

enum AssetTypeEnum: string
{
    public const MONITOR = 'Monitor';
    public const CPU = 'CPU';
    public const KEYBOARD = 'Keyboard';
    public const MOUSE = 'Mouse';
    public const PRINTER = 'Printer';

    public static function all(): array
    {
        return [
            self::MONITOR,
            self::CPU,
            self::KEYBOARD,
            self::MOUSE,
            self::PRINTER,
        ];
    }
}
