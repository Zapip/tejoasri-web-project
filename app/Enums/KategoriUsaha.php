<?php

declare(strict_types=1);

namespace App\Enums;

enum KategoriUsaha: string
{
    case BUMDES = 'bumdes';
    case UMKM = 'umkm';
    case KERAMBA_INDIVIDU = 'keramba_individu';
    case KERAMBA_DESA = 'keramba_desa';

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
