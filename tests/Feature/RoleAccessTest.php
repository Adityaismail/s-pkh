<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middleware(['web', 'auth', 'role:admin'])
        ->get('/_tes/admin-only', fn () => 'ok');
});

test('admin dapat mengakses route khusus admin', function () {
    $admin = User::factory()->create(['role' => Role::Admin]);

    $this->actingAs($admin)->get('/_tes/admin-only')->assertOk();
});

test('role lain mendapat 403 pada route khusus admin', function () {
    $kades = User::factory()->create(['role' => Role::Kades]);

    $this->actingAs($kades)->get('/_tes/admin-only')->assertForbidden();
});

test('pengguna nonaktif tidak bisa login walau password benar', function () {
    $user = User::factory()->create([
        'email' => 'nonaktif@desa.id',
        'password' => 'password-benar-123',
        'is_active' => false,
    ]);

    $this->post(route('login.store'), [
        'email' => 'nonaktif@desa.id',
        'password' => 'password-benar-123',
    ]);

    $this->assertGuest();
});