<?php

namespace App\Policies;

use App\Models\User;

/**
 * Pengelolaan akun Kader oleh Admin (BR-003, BR-009). Target harus akun Kader,
 * sehingga Admin tidak dapat menonaktifkan/menghapus dirinya sendiri lewat modul ini (BR-031).
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $kader): bool
    {
        return $user->isAdmin() && $kader->isKader();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $kader): bool
    {
        return $user->isAdmin() && $kader->isKader();
    }

    public function delete(User $user, User $kader): bool
    {
        return $user->isAdmin() && $kader->isKader();
    }
}
