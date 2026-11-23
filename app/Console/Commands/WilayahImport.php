<?php

namespace App\Console\Commands;

use App\Services\WilayahImporter;
use Illuminate\Console\Command;
use InvalidArgumentException;

class WilayahImport extends Command
{
    protected $signature = 'wilayah:import
        {file : Path berkas CSV (kolom: kode,nama,kode_pos)}
        {--sumber= : Nama sumber data}
        {--versi= : Versi atau tanggal data}';

    protected $description = 'Impor snapshot data wilayah administratif dari berkas CSV';

    public function handle(WilayahImporter $importer): int
    {
        try {
            [$rows, $galat] = $importer->baca($this->argument('file'));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        foreach (array_slice($galat, 0, 10) as $g) {
            $this->warn($g);
        }
        if (count($galat) > 10) {
            $this->warn('... dan '.(count($galat) - 10).' peringatan lain.');
        }

        $hasil = $importer->terapkan(
            $rows,
            $this->option('sumber') ?: basename($this->argument('file')),
            $this->option('versi')
        );

        $this->info(sprintf(
            'Selesai. %d baris dibaca, %d baru, %d berubah, %d kode induk tidak ditemukan.',
            count($rows), count($hasil['baru']), count($hasil['berubah']), count($hasil['yatim'])
        ));

        return self::SUCCESS;
    }
}