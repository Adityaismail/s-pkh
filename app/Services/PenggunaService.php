<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PenggunaService
{
    public function simpan(?User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $data['email'] = Str::lower($data['email']);

            if (blank($data['password'] ?? null)) {
                unset($data['password']); // kosong saat edit = password tidak diubah
            }

            if ($user) {
                $this->pastikanAdminAktifTersisa($user, $data);
                $user->update($data);

                return $user;
            }

            $baru = new User($data);
            $baru->forceFill(['email_verified_at' => now()])->save();

            return $baru;
        });
    }

    public function setAktif(User $user, bool $aktif): void
    {
        DB::transaction(function () use ($user, $aktif) {
            $this->pastikanAdminAktifTersisa($user, ['is_active' => $aktif]);
            $user->update(['is_active' => $aktif]);
        });
    }

    /**
     * Tolak perubahan yang membuat sistem tanpa admin aktif.
     */
    private function pastikanAdminAktifTersisa(User $user, array $perubahan): void
    {
        $roleBaru = $perubahan['role'] ?? $user->role->value;
        $roleBaru = $roleBaru instanceof Role ? $roleBaru->value : $roleBaru;
        $aktifBaru = $perubahan['is_active'] ?? $user->is_active;

        $tetapAdminAktif = $roleBaru === Role::Admin->value && $aktifBaru;

        if (! $user->isAdmin() || ! $user->is_active || $tetapAdminAktif) {
            return;
        }

        $adaAdminLain = User::query()
            ->where('role', Role::Admin->value)
            ->where('is_active', true)
            ->whereKeyNot($user->id)
            ->lockForUpdate()
            ->exists();

        if (! $adaAdminLain) {
            throw ValidationException::withMessages([
                'role' => 'Harus ada minimal satu Admin aktif. Perubahan ini dibatalkan.',
            ]);
        }
    }
}