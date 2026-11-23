<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case KasiKesra = 'kasi_kesra';
    case Kades = 'kades';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin/Operator Desa',
            self::KasiKesra => 'Kasi Kesejahteraan',
            self::Kades => 'Kepala Desa',
        };
    }
}