<?php

namespace App\Enums;

enum KategoriProduk: string
{
    case Flagship = 'Flagship';
    case MidRange = 'Mid-range';
    case EntryLevel = 'Entry-level';
    case Gaming = 'Gaming';

    public function label(): string
    {
        return match ($this) {
            self::Flagship   => 'Flagship',
            self::MidRange   => 'Mid-range',
            self::EntryLevel => 'Entry-level',
            self::Gaming     => 'Gaming',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
