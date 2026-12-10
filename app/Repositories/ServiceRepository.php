<?php

namespace App\Repositories;

use App\Enums\ServiceCategory;
use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class ServiceRepository
{
    /**
     * @param  array{search?: string|null, posyandu_id?: int|string|null, category?: string|null}  $filters
     */
    public function paginateForManagement(array $filters, ?int $posyanduId, int $perPage): LengthAwarePaginator
    {
        return $this->filtered($filters)
            ->with('posyandu:id,name')
            ->when($posyanduId !== null, fn (Builder $q) => $q->where('posyandu_id', $posyanduId))
            ->when($posyanduId === null && ($filters['posyandu_id'] ?? null), fn (Builder $q) => $q->where('posyandu_id', (int) $filters['posyandu_id']))
            ->orderBy('posyandu_id')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Layanan publik dikelompokkan per (kategori, nama), dengan daftar Posyandu penyedia (FR-PUB-012).
     *
     * @return SupportCollection<int, array{name: string, category: ServiceCategory, description: string, preparation: ?string, posyandus: SupportCollection}>
     */
    public function publicGrouped(array $filters): SupportCollection
    {
        return $this->filtered($filters)
            ->publiclyVisible()
            ->with('posyandu:id,name,slug')
            ->when($filters['posyandu_id'] ?? null, fn (Builder $q, $id) => $q->where('posyandu_id', (int) $id))
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Service $s) => $s->category->value.'|'.mb_strtolower($s->name))
            ->map(function (SupportCollection $items) {
                /** @var Service $first */
                $first = $items->first();

                return [
                    'name' => $first->name,
                    'category' => $first->category,
                    'description' => $first->description,
                    'preparation' => $first->preparation,
                    'posyandus' => $items->pluck('posyandu')->unique('id')->sortBy('name')->values(),
                ];
            })
            ->values();
    }

    public function publicForPosyandu(int $posyanduId): Collection
    {
        return Service::query()
            ->where('posyandu_id', $posyanduId)
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();
    }

    /** @return array{total: int, active: int} */
    public function stats(?int $posyanduId): array
    {
        $scoped = fn () => Service::query()->when($posyanduId !== null, fn (Builder $q) => $q->where('posyandu_id', $posyanduId));

        return ['total' => $scoped()->count(), 'active' => $scoped()->where('is_active', true)->count()];
    }

    public function create(array $attributes, array $ownership): Service
    {
        $service = new Service($attributes);
        $service->forceFill($ownership)->save();

        return $service;
    }

    public function update(Service $service, array $attributes, array $ownership): Service
    {
        $service->fill($attributes)->forceFill($ownership)->save();

        return $service;
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }

    private function filtered(array $filters): Builder
    {
        return Service::query()
            ->when($filters['search'] ?? null, function (Builder $q, string $s) {
                $like = '%'.addcslashes($s, '\\%_').'%';
                $q->where(fn (Builder $q) => $q->where('name', 'like', $like)->orWhere('description', 'like', $like));
            })
            ->when(in_array($filters['category'] ?? null, ServiceCategory::values(), true), fn (Builder $q) => $q->where('category', $filters['category']));
    }
}
