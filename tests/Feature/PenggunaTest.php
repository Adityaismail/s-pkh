<?php

use App\Enums\Role;
use App\Livewire\Pengguna\Form as PenggunaForm;
use App\Livewire\Pengguna\Index as PenggunaIndex;
use App\Models\User;
use Livewire\Livewire;

test('admin dapat membuka daftar pengguna', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('pengguna.index'))->assertOk();
});

test('role selain admin mendapat 403', function (string $role) {
    $this->actingAs(User::factory()->create(['role' => Role::from($role)]))
        ->get(route('pengguna.index'))->assertForbidden();
})->with(['kasi_kesra', 'kades']);

test('admin dapat menambah pengguna', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(PenggunaForm::class)
        ->set('name', 'Budi')
        ->set('email', 'Budi@Desa.id')
        ->set('role', 'kasi_kesra')
        ->set('password', 'rahasia-12345')
        ->call('save')
        ->assertHasNoErrors();

    $budi = User::where('email', 'budi@desa.id')->first();
    expect($budi->role)->toBe(Role::KasiKesra)
        ->and($budi->is_active)->toBeTrue();
});

test('password kurang dari 10 karakter ditolak', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(PenggunaForm::class)
        ->set('name', 'Budi')->set('email', 'budi@desa.id')
        ->set('password', 'pendek')
        ->call('save')
        ->assertHasErrors(['password']);
});

test('admin aktif terakhir tidak dapat dinonaktifkan', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    Livewire::test(PenggunaIndex::class)->call('toggleAktif', $admin->id);

    expect($admin->fresh()->is_active)->toBeTrue();
});

test('admin aktif terakhir tidak dapat diturunkan role-nya', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    Livewire::test(PenggunaForm::class, ['user' => $admin])
        ->set('role', 'kades')
        ->call('save')
        ->assertHasErrors(['role']);

    expect($admin->fresh()->role)->toBe(Role::Admin);
});

test('admin boleh menonaktifkan admin lain bila masih ada admin aktif', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();
    $this->actingAs($a);

    Livewire::test(PenggunaIndex::class)->call('toggleAktif', $b->id);

    expect($b->fresh()->is_active)->toBeFalse();
});

test('pengguna nonaktif yang masih punya sesi dikeluarkan', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->actingAs($user)->get(route('dashboard'))
        ->assertRedirect(route('login'));
});