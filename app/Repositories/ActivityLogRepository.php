<?php

namespace App\Repositories;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ActivityLogRepository
{
    public function create(array $attributes): ActivityLog
    {
        return ActivityLog::create($attributes);
    }

    /** Aktivitas terbaru; $posyanduId membatasi untuk Kader (BR-033). */
    public function latest(int $limit, ?int $posyanduId = null): Collection
    {
        return ActivityLog::query()
            ->when($posyanduId !== null, fn (Builder $q) => $q->where('posyandu_id', $posyanduId))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
