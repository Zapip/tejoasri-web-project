<?php

declare(strict_types=1);

namespace App\Enums;

enum Dusun: string
{
    case PILANG = 'pilang';
    case TEJO = 'tejo';
    case RENGIN = 'rengin';
    case BUNGKAWAK = 'bungkawak';

    /**
     * Get all values as an array.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
