<?php

namespace App\Services;

use App\Models\Posyandu;
use App\Models\Schedule;
use App\Models\User;
use App\Repositories\ScheduleRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Jadwal kegiatan. posyandu_id untuk Kader SELALU dari akun (BR-006, NFR-SEC-004).
 */
class ScheduleService
{
    public function __construct(
        private readonly ScheduleRepository $schedules,
        private readonly ActivityLogService $activity,
    ) {}

    public function paginateFor(User $user, array $filters): LengthAwarePaginator
    {
        $perPage = $user->isAdmin() ? config('posyanducare.per_page.admin') : config('posyanducare.per_page.kader');

        return $this->schedules->paginateForManagement($filters, $this->scopeFor($user), $perPage);
    }

    public function create(array $data, User $actor): Schedule
    {
        return DB::transaction(function () use ($data, $actor) {
            $posyanduId = $this->resolvePosyanduId($data, $actor);

            $schedule = $this->schedules->create($this->attributes($data), [
                'posyandu_id' => $posyanduId,
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);

            $posyandu = Posyandu::query()->findOrFail($posyanduId);
            $this->activity->record($actor, 'created', 'schedule', $schedule->id, "menambahkan jadwal \"{$schedule->title}\" di {$posyandu->name}", $posyanduId);

            return $schedule;
        });
    }

    public function update(Schedule $schedule, array $data, User $actor): Schedule
    {
        return DB::transaction(function () use ($schedule, $data, $actor) {
            $oldStatus = $schedule->status;
            // Admin boleh memindahkan jadwal ke Posyandu lain; Kader tidak (posyandu tetap).
            $posyanduId = $actor->isAdmin() ? (int) ($data['posyandu_id'] ?? $schedule->posyandu_id) : $schedule->posyandu_id;

            $this->schedules->update($schedule, $this->attributes($data), [
                'posyandu_id' => $posyanduId,
                'updated_by' => $actor->id,
            ]);

            $posyandu = Posyandu::query()->findOrFail($posyanduId);
            $description = $oldStatus !== $schedule->status
                ? "menandai jadwal {$posyandu->name} \"{$schedule->title}\" sebagai {$schedule->status->label()}"
                : "memperbarui jadwal \"{$schedule->title}\" di {$posyandu->name}";
            $this->activity->record($actor, $oldStatus !== $schedule->status ? 'status_changed' : 'updated', 'schedule', $schedule->id, $description, $posyanduId);

            return $schedule;
        });
    }

    /** Hanya Admin (diperiksa Policy sebelum dipanggil). */
    public function delete(Schedule $schedule, User $actor): void
    {
        DB::transaction(function () use ($schedule, $actor) {
            $schedule->loadMissing('posyandu:id,name');
            $this->schedules->delete($schedule);
            $this->activity->record($actor, 'deleted', 'schedule', $schedule->id, "menghapus jadwal \"{$schedule->title}\" di {$schedule->posyandu->name}", $schedule->posyandu_id);
        });
    }

    /** null = seluruh Posyandu (Admin). */
    public function scopeFor(User $user): ?int
    {
        return $user->isAdmin() ? null : $user->posyandu_id;
    }

    private function resolvePosyanduId(array $data, User $actor): int
    {
        return $actor->isAdmin() ? (int) $data['posyandu_id'] : (int) $actor->posyandu_id;
    }

    private function attributes(array $data): array
    {
        return [
            'title' => $data['title'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'location' => $data['location'],
            'description' => $data['description'],
            'status' => $data['status'],
            'publication_status' => $data['publication_status'],
        ];
    }
}
