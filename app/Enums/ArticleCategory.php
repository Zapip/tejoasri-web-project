<?php

declare(strict_types=1);

namespace App\Enums;

enum ArticleCategory: string
{
    case BERITA = 'berita';
    case EVENT = 'event';
    case KEGIATAN = 'kegiatan';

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
