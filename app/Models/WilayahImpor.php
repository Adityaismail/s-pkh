<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahImpor extends Model
{
    protected $table = 'wilayah_impor';

    protected $fillable = ['sumber', 'versi', 'jumlah_baris', 'jumlah_baru', 'jumlah_berubah'];
}