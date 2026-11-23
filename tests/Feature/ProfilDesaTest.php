<?php

use App\Enums\Role;
use App\Livewire\Pengaturan\Desa;
use App\Models\PengaturanDesa;
use App\Models\User;
use App\Services\WilayahImporter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $importer = app(WilayahImporter::class);
    [$rows] = $importer->baca(base_path('tests/Fixtures/wilayah-uji.csv'));
    $importer->terapkan($rows, 'uji');

    Storage::fake('public');
});

function isiProfilDesa($komponen, array $timpa = [])
{
    $isian = array_merge([
        'kode_provinsi' => '11',
        'kode_kabkota' => '1101',
        'kode_kecamatan' => '110101',
        'kode_desa' => '1101012001',
        'kode_pos' => '59300',
        'alamat_kantor' => 'Jl. Contoh No. 1',
        'nama_kades' => 'Kepala Desa Uji',
        'nama_kasi_kesra' => 'Kasi Uji',
    ], $timpa);

    foreach ($isian as $field => $nilai) {
        $komponen->set($field, $nilai);
    }

    return $komponen;
}

test('semua role dapat membuka halaman profil desa', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => Role::from($role)]))
        ->get(route('pengaturan.desa'))->assertOk();
})->with(['admin', 'kasi_kesra', 'kades']);

test('role selain admin tidak dapat menyimpan', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => Role::from($role)]));

    isiProfilDesa(Livewire::test(Desa::class))->call('save')->assertForbidden();

    expect(PengaturanDesa::count())->toBe(0);
})->with(['kasi_kesra', 'kades']);

test('admin menyimpan profil dan nama wilayah diambil dari tabel wilayah', function () {
    $this->actingAs(User::factory()->create());

    isiProfilDesa(Livewire::test(Desa::class))->call('save')->assertHasNoErrors();

    $p = PengaturanDesa::ambil();
    expect($p->nama_desa)->toBe('DESA UJI SATU')
        ->and($p->kecamatan)->toBe('KECAMATAN UJI A')
        ->and($p->kabupaten)->toBe('KABUPATEN UJI')
        ->and($p->provinsi)->toBe('PROVINSI UJI')
        ->and($p->kode_kecamatan)->toBe('110101');
});

test('menyimpan dua kali tetap satu record', function () {
    $this->actingAs(User::factory()->create());

    $komponen = isiProfilDesa(Livewire::test(Desa::class))->call('save');
    $komponen->set('nama_kades', 'Kades Baru')->call('save');

    expect(PengaturanDesa::count())->toBe(1)
        ->and(PengaturanDesa::ambil()->nama_kades)->toBe('Kades Baru');
});

test('kode desa yang tidak ada ditolak', function () {
    $this->actingAs(User::factory()->create());

    isiProfilDesa(Livewire::test(Desa::class), ['kode_desa' => '9999999999'])
        ->call('save')
        ->assertHasErrors(['kode_desa']);
});

test('memilih kecamatan hanya menampilkan desa di dalamnya', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(Desa::class)
        ->set('kode_provinsi', '11')
        ->set('kode_kabkota', '1101')
        ->set('kode_kecamatan', '110102')
        ->assertSee('DESA UJI TIGA')
        ->assertSee('DESA UJI EMPAT')
        ->assertDontSee('DESA UJI SATU');
});

test('mengganti provinsi mengosongkan pilihan di bawahnya', function () {
    $this->actingAs(User::factory()->create());

    isiProfilDesa(Livewire::test(Desa::class))
        ->set('kode_provinsi', '')
        ->assertSet('kode_kabkota', '')
        ->assertSet('kode_kecamatan', '')
        ->assertSet('kode_desa', '');
});

test('logo tersimpan di disk publik dan logo lama dihapus saat diganti', function () {
    $this->actingAs(User::factory()->create());

    $komponen = isiProfilDesa(Livewire::test(Desa::class))
        ->set('logo', UploadedFile::fake()->image('a.png', 100, 100))
        ->call('save')
        ->assertHasNoErrors();

    $lama = PengaturanDesa::ambil()->logo_path;
    Storage::disk('public')->assertExists($lama);

    $komponen->set('logo', UploadedFile::fake()->image('b.jpg', 100, 100))->call('save');

    $baru = PengaturanDesa::ambil()->logo_path;
    expect($baru)->not->toBe($lama);
    Storage::disk('public')->assertExists($baru);
    Storage::disk('public')->assertMissing($lama);
});

test('logo svg atau lebih dari 2 MB ditolak', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(Desa::class)
        ->set('logo', UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'))
        ->assertHasErrors(['logo']);

    Livewire::test(Desa::class)
        ->set('logo', UploadedFile::fake()->image('besar.png')->size(3000))
        ->assertHasErrors(['logo']);
});

test('profil dapat disimpan tanpa logo', function () {
    $this->actingAs(User::factory()->create());

    isiProfilDesa(Livewire::test(Desa::class))->call('save')->assertHasNoErrors();

    expect(PengaturanDesa::ambil()->logo_path)->toBeNull();
});