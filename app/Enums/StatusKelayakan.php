<?php

namespace App\Enums;

enum StatusKelayakan: string
{
    case Layak = 'layak';
    case Cadangan = 'cadangan';

    public function label(): string
    {
        return match ($this) {
            self::Layak => 'Layak Direkomendasikan',
            self::Cadangan => 'Cadangan',
        };
    }
}