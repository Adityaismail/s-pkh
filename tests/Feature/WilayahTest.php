<?php

use App\Enums\LevelWilayah;
use App\Models\Wilayah;
use App\Models\WilayahImpor;
use App\Services\WilayahImporter;

function berkasWilayahUji(): string
{
    return base_path('tests/Fixtures/wilayah-uji.csv');
}

test('impor membaca kode bertitik, menurunkan level dan induk', function () {
    $importer = app(WilayahImporter::class);
    [$rows, $galat] = $importer->baca(berkasWilayahUji());

    expect($galat)->toBeEmpty();

    $importer->terapkan($rows, 'uji', 'v1');

    expect(Wilayah::count())->toBe(8);

    $desa = Wilayah::where('kode', '1101022002')->first();
    expect($desa->level)->toBe(LevelWilayah::Desa)
        ->and($desa->kode_induk)->toBe('110102')
        ->and($desa->kode_pos)->toBe('59301');

    expect(Wilayah::where('kode', '11')->first()->kode_induk)->toBeNull();
});

test('impor ulang tidak menggandakan data', function () {
    $importer = app(WilayahImporter::class);
    [$rows] = $importer->baca(berkasWilayahUji());

    $importer->terapkan($rows, 'uji', 'v1');
    $importer->terapkan($rows, 'uji', 'v2');

    expect(Wilayah::count())->toBe(8)
        ->and(WilayahImpor::count())->toBe(2);
});

test('pembaruan melaporkan perbedaan dan tidak menghapus kode yang hilang', function () {
    $importer = app(WilayahImporter::class);
    [$rows] = $importer->baca(berkasWilayahUji());
    $importer->terapkan($rows, 'uji', 'v1');

    $baru = array_values(array_filter($rows, fn ($r) => $r['kode'] !== '1101012002'));
    $baru = array_map(
        fn ($r) => $r['kode'] === '110101' ? [...$r, 'nama' => 'KECAMATAN UJI A BARU'] : $r,
        $baru
    );

    $p = $importer->pratinjau($baru);
    expect($p['berubah'])->toHaveCount(1)
        ->and($p['hilang'])->toBe(['1101012002'])
        ->and($p['baru'])->toBeEmpty();

    $importer->terapkan($baru, 'uji', 'v2');

    expect(Wilayah::count())->toBe(8)
        ->and(Wilayah::where('kode', '110101')->value('nama'))->toBe('KECAMATAN UJI A BARU');
});

test('kode pos kosong di berkas baru tidak menimpa data lama', function () {
    $importer = app(WilayahImporter::class);
    [$rows] = $importer->baca(berkasWilayahUji());
    $importer->terapkan($rows, 'uji');

    $tanpaPos = array_map(fn ($r) => [...$r, 'kode_pos' => null], $rows);
    $importer->terapkan($tanpaPos, 'uji');

    expect(Wilayah::where('kode', '1101012001')->value('kode_pos'))->toBe('59300');
});

test('memilih kecamatan hanya menampilkan desa di dalamnya', function () {
    $importer = app(WilayahImporter::class);
    [$rows] = $importer->baca(berkasWilayahUji());
    $importer->terapkan($rows, 'uji');

    expect(Wilayah::anakDari('110102')->pluck('kode')->all())
        ->toEqualCanonicalizing(['1101022001', '1101022002']);
});

test('baris tidak valid dilaporkan dan dilewati', function () {
    $tmp = tempnam(sys_get_temp_dir(), 'wil');
    file_put_contents($tmp, "kode,nama,kode_pos\n11,PROVINSI UJI,\n123,KODE RUSAK,\n1101,,\n");

    [$rows, $galat] = app(WilayahImporter::class)->baca($tmp);
    unlink($tmp);

    expect($rows)->toHaveCount(1)->and($galat)->toHaveCount(2);
});

test('perintah wilayah:import berjalan', function () {
    $this->artisan('wilayah:import', ['file' => berkasWilayahUji(), '--sumber' => 'uji'])
        ->assertSuccessful();

    expect(Wilayah::count())->toBe(8);
});