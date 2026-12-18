<?php

namespace App\Enums;

/** The t-shirt sizes EAM prints, smallest first, so the count for the order reads in order. */
enum TshirtSize: string
{
    case Xs = 'XS';
    case S = 'S';
    case M = 'M';
    case L = 'L';
    case Xl = 'XL';
    case Xxl = 'XXL';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
