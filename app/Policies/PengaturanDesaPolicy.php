<?php

namespace App\Policies;

use App\Models\User;

class PengaturanDesaPolicy
{
    public function view(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user): bool
    {
        return $user->isAdmin();
    }
}