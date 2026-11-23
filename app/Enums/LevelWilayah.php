<?php

namespace App\Enums;

use InvalidArgumentException;

enum LevelWilayah: string
{
    case Provinsi = 'provinsi';
    case KabKota = 'kabkota';
    case Kecamatan = 'kecamatan';
    case Desa = 'desa';

    public static function dariKode(string $kode): self
    {
        return match (strlen($kode)) {
            2 => self::Provinsi,
            4 => self::KabKota,
            6 => self::Kecamatan,
            10 => self::Desa,
            default => throw new InvalidArgumentException("Panjang kode wilayah tidak valid: {$kode}"),
        };
    }

    public function kodeInduk(string $kode): ?string
    {
        return match ($this) {
            self::Provinsi => null,
            self::KabKota => substr($kode, 0, 2),
            self::Kecamatan => substr($kode, 0, 4),
            self::Desa => substr($kode, 0, 6),
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Provinsi => 'Provinsi',
            self::KabKota => 'Kabupaten/Kota',
            self::Kecamatan => 'Kecamatan',
            self::Desa => 'Desa/Kelurahan',
        };
    }
}