<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\ArticleRepository;
use App\Repositories\PosyanduRepository;
use App\Repositories\ScheduleRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\UserRepository;

/**
 * Ringkasan dashboard. Semua angka dihitung dari database (tidak ada nilai hardcoded).
 */
class DashboardService
{
    public function __construct(
        private readonly PosyanduRepository $posyandus,
        private readonly UserRepository $users,
        private readonly ScheduleRepository $schedules,
        private readonly ServiceRepository $services,
        private readonly ArticleRepository $articles,
        private readonly ActivityLogService $activity,
    ) {}

    /** FR-ADM-001..004 */
    public function admin(): array
    {
        return [
            'posyandu' => $this->posyandus->countByStatus(),
            'kader' => $this->users->countKaders(),
            'schedule' => $this->schedules->stats(null),
            'article' => $this->articles->stats(),
            'per_district' => $this->posyandus->countPerDistrict(),
            'upcoming' => $this->schedules->upcoming(null, 5),
            'activities' => $this->activity->latest(6),
        ];
    }

    /** FR-KAD-001..003 — semua di-scope posyandu_id akun. */
    public function kader(User $kader): array
    {
        $posyanduId = (int) $kader->posyandu_id;
        $upcoming = $this->schedules->upcoming($posyanduId, 5);

        return [
            'posyandu' => $kader->posyandu,
            'next_schedule' => $upcoming->first(),
            'schedule' => $this->schedules->stats($posyanduId),
            'service' => $this->services->stats($posyanduId),
            'upcoming' => $upcoming,
            'activities' => $this->activity->latest(5, $posyanduId),
        ];
    }
}
