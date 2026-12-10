<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\User;

/**
 * Admin: semua jadwal. Kader: hanya jadwal Posyandu penugasannya, tanpa hapus (BR-006, BR-007).
 */
class SchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $this->hasAssignment($user);
    }

    public function view(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin() || $this->ownsPosyandu($user, $schedule->posyandu_id);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $this->hasAssignment($user);
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $user->isAdmin() || $this->ownsPosyandu($user, $schedule->posyandu_id);
    }

    public function delete(User $user, Schedule $schedule): bool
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
