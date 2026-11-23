<?php

namespace App\Console\Commands;

use App\Services\WilayahImporter;
use Illuminate\Console\Command;
use InvalidArgumentException;

class WilayahUpdate extends Command
{
    protected $signature = 'wilayah:update
        {file : Path berkas CSV (kolom: kode,nama,kode_pos)}
        {--sumber= : Nama sumber data}
        {--versi= : Versi atau tanggal data}
        {--force : Lewati konfirmasi}';

    protected $description = 'Perbarui data wilayah dengan pratinjau perbedaan dan konfirmasi';

    public function handle(WilayahImporter $importer): int
    {
        try {
            [$rows, $galat] = $importer->baca($this->argument('file'));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $p = $importer->pratinjau($rows);

        $this->line(sprintf(
            'Baru: %d | Berubah: %d | Tidak ada di berkas (tetap disimpan): %d | Induk tidak ditemukan: %d | Baris bermasalah: %d',
            count($p['baru']), count($p['berubah']), count($p['hilang']), count($p['yatim']), count($galat)
        ));

        if ($p['berubah']) {
            $this->newLine();
            $this->line('Contoh perubahan nama (maks. 15):');
            $this->table(['Kode', 'Lama', 'Baru'], array_slice($p['berubah'], 0, 15));
        }

        if (! $p['baru'] && ! $p['berubah']) {
            $this->info('Tidak ada perbedaan. Tidak ada yang diubah.');

            return self::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm('Terapkan perubahan ini?')) {
            $this->warn('Dibatalkan.');

            return self::SUCCESS;
        }

        $importer->terapkan(
            $rows,
            $this->option('sumber') ?: basename($this->argument('file')),
            $this->option('versi')
        );
        $this->info('Pembaruan diterapkan. Tidak ada kode yang dihapus.');

        return self::SUCCESS;
    }
}