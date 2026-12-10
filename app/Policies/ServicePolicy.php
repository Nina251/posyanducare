<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

/**
 * Admin: semua layanan. Kader: hanya layanan Posyandu penugasannya, tanpa hapus (BR-006, BR-008).
 */
class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $this->hasAssignment($user);
    }

    public function view(User $user, Service $service): bool
    {
        return $user->isAdmin() || $this->ownsPosyandu($user, $service->posyandu_id);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $this->hasAssignment($user);
    }

    public function update(User $user, Service $service): bool
    {
        return $user->isAdmin() || $this->ownsPosyandu($user, $service->posyandu_id);
    }

    public function delete(User $user, Service $service): bool
    {
        return $user->isAdmin();
    }

    private function hasAssignment(User $user): bool
    {
        return $user->isKader() && $user->posyandu_id !== null;
    }

    private function ownsPosyandu(User $user, ?int $posyanduId): bool
    {
        return $this->hasAssignment($user) && $user->posyandu_id === $posyanduId;
    }
}
