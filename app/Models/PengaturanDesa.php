<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PengaturanDesa extends Model
{
    protected $table = 'pengaturan_desa';

    protected $fillable = [
        'kode_provinsi', 'kode_kabkota', 'kode_kecamatan', 'kode_desa',
        'provinsi', 'kabupaten', 'kecamatan', 'nama_desa',
        'kode_pos', 'alamat_kantor', 'telepon', 'email',
        'nama_kades', 'nip_kades', 'nama_kasi_kesra', 'nip_kasi_kesra',
        'logo_path',
    ];

    /** Hanya ada satu record profil desa. */
    public static function ambil(): ?self
    {
        return static::query()->first();
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->logo_path ? asset('storage/'.$this->logo_path) : null
        );
    }
}