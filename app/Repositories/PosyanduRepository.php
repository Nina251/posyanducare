<?php

namespace App\Repositories;

use App\Models\Posyandu;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class PosyanduRepository
{
    /**
     * @param  array{search?: string|null, city?: string|null, status?: string|null}  $filters
     */
    public function paginateForAdmin(array $filters, int $perPage): LengthAwarePaginator
    {
        return Posyandu::query()
            ->withCount('kaders')
            ->when($filters['search'] ?? null, fn (Builder $q, string $s) => $q->where('name', 'like', '%'.$this->escapeLike($s).'%'))
            ->when($filters['city'] ?? null, fn (Builder $q, string $c) => $q->where('city', $c))
            ->when(($filters['status'] ?? null) === 'aktif', fn (Builder $q) => $q->where('is_active', true))
            ->when(($filters['status'] ?? null) === 'nonaktif', fn (Builder $q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Daftar publik: hanya Posyandu aktif (BR-002) beserta jadwal terbit berikutnya.
     *
     * @param  array{search?: string|null, city?: string|null, district?: string|null, village?: string|null}  $filters
     */
    public function paginatePublic(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->publicQuery($filters)
            ->with('nextPublicSchedule')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /** Posyandu aktif yang memiliki koordinat untuk tampilan peta. */
    public function publicMapPoints(array $filters): Collection
    {
        return $this->publicQuery($filters)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('nextPublicSchedule')
            ->orderBy('name')
            ->get();
    }

    /**
     * Posyandu aktif dengan jadwal terbit terdekat ("Posyandu pilihan bulan ini").
     *
     * @return Collection<int, Posyandu>
     */
    public function withNearestPublicSchedule(int $limit): Collection
    {
        return Posyandu::query()
            ->active()
            ->whereHas('nextPublicSchedule')
            ->with('nextPublicSchedule')
            ->get()
            ->sortBy(fn (Posyandu $p) => $p->nextPublicSchedule->date->format('Y-m-d').' '.$p->nextPublicSchedule->start_time)
            ->take($limit)
            ->values();
    }

    public function findPublicBySlug(string $slug): ?Posyandu
    {
        return Posyandu::query()->active()->where('slug', $slug)->first();
    }

    /** @return Collection<int, Posyandu> */
    public function options(bool $onlyActive = false): Collection
    {
        return Posyandu::query()
            ->when($onlyActive, fn (Builder $q) => $q->active())
            ->orderBy('name')
            ->get(['id', 'name', 'is_active', 'activity_location']);
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return Posyandu::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q, int $id) => $q->whereKeyNot($id))
            ->exists();
    }

    public function create(array $attributes): Posyandu
    {
        return Posyandu::create($attributes);
    }

    public function update(Posyandu $posyandu, array $attributes): Posyandu
    {
        $posyandu->update($attributes);

        return $posyandu;
    }

    public function delete(Posyandu $posyandu): void
    {
        $posyandu->delete();
    }

    public function hasDependents(Posyandu $posyandu): bool
    {
        return $posyandu->kaders()->exists()
            || $posyandu->schedules()->exists()
            || $posyandu->services()->exists();
    }

    /** @return array{total: int, active: int, inactive: int} */
    public function countByStatus(): array
    {
        $active = Posyandu::query()->where('is_active', true)->count();
        $total = Posyandu::query()->count();

        return ['total' => $total, 'active' => $active, 'inactive' => $total - $active];
    }

    /**
     * Jumlah Posyandu aktif per kecamatan, dikelompokkan per kota (FR-ADM-003).
     *
     * @return SupportCollection<string, SupportCollection<int, object{district: string, total: int}>>
     */
    public function countPerDistrict(): SupportCollection
    {
        return Posyandu::query()
            ->where('is_active', true)
            ->selectRaw('city, district, COUNT(*) as total')
            ->groupBy('city', 'district')
            ->orderBy('city')
            ->orderByDesc('total')
            ->orderBy('district')
            ->toBase()
            ->get()
            ->map(fn ($row) => (object) ['city' => $row->city, 'district' => $row->district, 'total' => (int) $row->total])
            ->groupBy('city');
    }

    /** Kota/kecamatan/kelurahan yang benar-benar dipakai Posyandu aktif (opsi filter publik). */
    public function activeRegionOptions(): array
    {
        $rows = Posyandu::query()->active()->toBase()->get(['city', 'district', 'village']);

        return [
            'cities' => $rows->pluck('city')->unique()->sort()->values()->all(),
            'districts' => $rows->pluck('district')->unique()->sort()->values()->all(),
            'villages' => $rows->pluck('village')->unique()->sort()->values()->all(),
        ];
    }

    private function publicQuery(array $filters): Builder
    {
        return Posyandu::query()
            ->active()
            ->when($filters['search'] ?? null, fn (Builder $q, string $s) => $q->where('name', 'like', '%'.$this->escapeLike($s).'%'))
            ->when($filters['city'] ?? null, fn (Builder $q, string $c) => $q->where('city', $c))
            ->when($filters['district'] ?? null, fn (Builder $q, string $d) => $q->where('district', $d))
            ->when($filters['village'] ?? null, fn (Builder $q, string $v) => $q->where('village', $v));
    }

    private function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }
}
