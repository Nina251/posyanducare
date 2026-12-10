<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use App\Repositories\ActivityLogRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Pencatatan aktivitas pengelolaan (FR-SYS-001, BR-033).
 */
class ActivityLogService
{
    public function __construct(private readonly ActivityLogRepository $logs) {}

    public function record(
        User $actor,
        string $action,
        string $subjectType,
        ?int $subjectId,
        string $description,
        ?int $posyanduId = null,
    ): ActivityLog {
        return $this->logs->create([
            'user_id' => $actor->id,
            'actor_name' => $actor->name,
            'actor_role' => $actor->role->value,
            'posyandu_id' => $posyanduId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => mb_substr($description, 0, 255),
        ]);
    }

    public function latest(int $limit, ?int $posyanduId = null): Collection
    {
        return $this->logs->latest($limit, $posyanduId);
    }

    /** "Sri Wahyuni (Kader) menambahkan jadwal ..." sesuai pola di dashboard Figma. */
    public static function sentence(ActivityLog $log): string
    {
        $actor = $log->actor_role === 'kader' ? "{$log->actor_name} (Kader)" : $log->actor_name;

        return "{$actor} {$log->description}";
    }
}
