<?php

namespace App\Services;

use App\Models\Posyandu;
use App\Models\Service;
use App\Models\User;
use App\Repositories\ServiceRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Pengelolaan layanan Posyandu (model Service). Dinamai "ServiceManagementService"
 * agar tidak rancu dengan istilah service layer.
 */
class ServiceManagementService
{
    public function __construct(
        private readonly ServiceRepository $services,
        private readonly ActivityLogService $activity,
    ) {}

    public function paginateFor(User $user, array $filters): LengthAwarePaginator
    {
        $perPage = $user->isAdmin() ? config('posyanducare.per_page.admin') : config('posyanducare.per_page.kader');

        return $this->services->paginateForManagement($filters, $this->scopeFor($user), $perPage);
    }

    public function create(array $data, User $actor): Service
    {
        return DB::transaction(function () use ($data, $actor) {
            $posyanduId = $actor->isAdmin() ? (int) $data['posyandu_id'] : (int) $actor->posyandu_id;

            $service = $this->services->create($this->attributes($data), [
                'posyandu_id' => $posyanduId,
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);

            $posyandu = Posyandu::query()->findOrFail($posyanduId);
            $this->activity->record($actor, 'created', 'service', $service->id, "menambahkan layanan \"{$service->name}\" di {$posyandu->name}", $posyanduId);

            return $service;
        });
    }

    public function update(Service $service, array $data, User $actor): Service
    {
        return DB::transaction(function () use ($service, $data, $actor) {
            $wasActive = $service->is_active;
            $posyanduId = $actor->isAdmin() ? (int) ($data['posyandu_id'] ?? $service->posyandu_id) : $service->posyandu_id;

            $this->services->update($service, $this->attributes($data), [
                'posyandu_id' => $posyanduId,
                'updated_by' => $actor->id,
            ]);

            $posyandu = Posyandu::query()->findOrFail($posyanduId);
            [$action, $verb] = match (true) {
                $wasActive && ! $service->is_active => ['deactivated', 'menonaktifkan layanan'],
                ! $wasActive && $service->is_active => ['activated', 'mengaktifkan layanan'],
                default => ['updated', 'memperbarui layanan'],
            };
            $this->activity->record($actor, $action, 'service', $service->id, "{$verb} \"{$service->name}\" di {$posyandu->name}", $posyanduId);

            return $service;
        });
    }

    public function delete(Service $service, User $actor): void
    {
        DB::transaction(function () use ($service, $actor) {
            $service->loadMissing('posyandu:id,name');
            $this->services->delete($service);
            $this->activity->record($actor, 'deleted', 'service', $service->id, "menghapus layanan \"{$service->name}\" di {$service->posyandu->name}", $service->posyandu_id);
        });
    }

    public function scopeFor(User $user): ?int
    {
        return $user->isAdmin() ? null : $user->posyandu_id;
    }

    private function attributes(array $data): array
    {
        return [
            'name' => $data['name'],
            'category' => $data['category'],
            'description' => $data['description'],
            'preparation' => $data['preparation'] ?? null,
            'is_active' => (bool) $data['is_active'],
        ];
    }
}
