<?php

namespace App\Services;

use App\Enums\LevelWilayah;
use App\Models\Wilayah;
use App\Models\WilayahImpor;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class WilayahImporter
{
    /**
     * Baca CSV berkolom: kode, nama, kode_pos (opsional).
     * Titik pada kode dibuang (11.01.01.2001 menjadi 1101012001).
     *
     * @return array{0: array<int, array{kode:string,nama:string,kode_pos:?string}>, 1: array<int,string>}
     */
    public function baca(string $path): array
    {
        if (! is_readable($path)) {
            throw new InvalidArgumentException("Berkas tidak dapat dibaca: {$path}");
        }

        $fh = fopen($path, 'r');
        $header = fgetcsv($fh) ?: [];
        $header = array_map(
            fn ($h) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))),
            $header
        );

        foreach (['kode', 'nama'] as $wajib) {
            if (! in_array($wajib, $header, true)) {
                fclose($fh);
                throw new InvalidArgumentException("Kolom wajib '{$wajib}' tidak ada di header CSV.");
            }
        }

        $rows = [];
        $galat = [];
        $terlihat = [];
        $baris = 1;

        while (($r = fgetcsv($fh)) !== false) {
            $baris++;
            if ($r === [null]) {
                continue; // baris kosong
            }

            $r = array_slice(array_pad($r, count($header), null), 0, count($header));
            $d = array_combine($header, $r);

            $kode = preg_replace('/\D/', '', (string) ($d['kode'] ?? ''));
            $nama = trim((string) ($d['nama'] ?? ''));

            if (! in_array(strlen($kode), [2, 4, 6, 10], true) || $nama === '') {
                $galat[] = "Baris {$baris}: kode atau nama tidak valid.";
                continue;
            }

            if (isset($terlihat[$kode])) {
                $galat[] = "Baris {$baris}: kode {$kode} dobel, baris ini diabaikan.";
                continue;
            }
            $terlihat[$kode] = true;

            $pos = preg_replace('/\D/', '', (string) ($d['kode_pos'] ?? ''));

            $rows[] = [
                'kode' => $kode,
                'nama' => $nama,
                'kode_pos' => strlen($pos) === 5 ? $pos : null,
            ];
        }

        fclose($fh);

        return [$rows, $galat];
    }

    /**
     * Bandingkan isi berkas dengan tabel. Tidak mengubah apa pun.
     * "hilang" hanya dilaporkan, tidak pernah dihapus.
     */
    public function pratinjau(array $rows): array
    {
        return $this->bandingkan($rows, $this->muatAda());
    }

    public function terapkan(array $rows, string $sumber, ?string $versi = null): array
    {
        $ada = $this->muatAda();
        $hasil = $this->bandingkan($rows, $ada);

        DB::transaction(function () use ($rows, $ada, $hasil, $sumber, $versi) {
            $now = now();

            foreach (array_chunk($rows, 1000) as $chunk) {
                $data = array_map(function (array $r) use ($ada, $now) {
                    $level = LevelWilayah::dariKode($r['kode']);

                    return [
                        'kode' => $r['kode'],
                        'nama' => $r['nama'],
                        'level' => $level->value,
                        'kode_induk' => $level->kodeInduk($r['kode']),
                        // kode pos yang kosong di berkas tidak menimpa data lama
                        'kode_pos' => $r['kode_pos'] ?? ($ada[$r['kode']]['kode_pos'] ?? null),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }, $chunk);

                Wilayah::upsert($data, ['kode'], ['nama', 'level', 'kode_induk', 'kode_pos', 'updated_at']);
            }

            WilayahImpor::create([
                'sumber' => $sumber,
                'versi' => $versi,
                'jumlah_baris' => count($rows),
                'jumlah_baru' => count($hasil['baru']),
                'jumlah_berubah' => count($hasil['berubah']),
            ]);
        });

        return $hasil;
    }

    private function muatAda(): array
    {
        $ada = [];
        foreach (DB::table('wilayah')->get(['kode', 'nama', 'kode_pos']) as $w) {
            $ada[$w->kode] = ['nama' => $w->nama, 'kode_pos' => $w->kode_pos];
        }

        return $ada;
    }

    private function bandingkan(array $rows, array $ada): array
    {
        $baru = [];
        $berubah = [];
        $yatim = [];
        $kodeBerkas = array_flip(array_column($rows, 'kode'));

        foreach ($rows as $r) {
            $kode = $r['kode'];
            $lama = $ada[$kode] ?? null;

            if ($lama === null) {
                $baru[] = $r;
            } elseif ($lama['nama'] !== $r['nama']
                || ($r['kode_pos'] !== null && $lama['kode_pos'] !== $r['kode_pos'])) {
                $berubah[] = ['kode' => $kode, 'lama' => $lama['nama'], 'baru' => $r['nama']];
            }

            $induk = LevelWilayah::dariKode($kode)->kodeInduk($kode);
            if ($induk !== null && ! isset($kodeBerkas[$induk]) && ! isset($ada[$induk])) {
                $yatim[] = $kode;
            }
        }

        $hilang = array_values(array_map('strval', array_diff(array_keys($ada), array_keys($kodeBerkas))));

        return compact('baru', 'berubah', 'hilang', 'yatim');
    }
}