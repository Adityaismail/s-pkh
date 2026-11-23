<?php

namespace App\Models;

use App\Enums\LevelWilayah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $table = 'wilayah';

    protected $fillable = ['kode', 'nama', 'level', 'kode_induk', 'kode_pos'];

    protected function casts(): array
    {
        return ['level' => LevelWilayah::class];
    }

    public function scopeLevel(Builder $query, LevelWilayah $level): Builder
    {
        return $query->where('level', $level->value);
    }

    public function scopeAnakDari(Builder $query, string $kodeInduk): Builder
    {
        return $query->where('kode_induk', $kodeInduk)->orderBy('nama');
    }
}