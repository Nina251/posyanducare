<?php

namespace App\Repositories;

use App\Enums\PublicationStatus;
use App\Enums\ScheduleStatus;
use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ScheduleRepository
{
    /**
     * Daftar jadwal pengelola. $posyanduId wajib diisi untuk Kader (BR-006).
     *
     * @param  array{search?: string|null, posyandu_id?: int|string|null, month?: string|null, status?: string|null, publication?: string|null}  $filters
     */
    public function paginateForManagement(array $filters, ?int $posyanduId, int $perPage): LengthAwarePaginator
    {
        return $this->filtered($filters)
            ->with('posyandu:id,name')
            ->when($posyanduId !== null, fn (Builder $q) => $q->where('posyandu_id', $posyanduId))
            ->when($posyanduId === null && ($filters['posyandu_id'] ?? null), fn (Builder $q) => $q->where('posyandu_id', (int) $filters['posyandu_id']))
            ->when(in_array($filters['publication'] ?? null, PublicationStatus::values(), true), fn (Builder $q) => $q->where('publication_status', $filters['publication']))
            ->orderByDesc('date')
            ->orderByDesc('start_time')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Jadwal publik (Posyandu aktif + terbit) dalam satu bulan, urut kronologis.
     *
     * @param  array{search?: string|null, city?: string|null, posyandu_id?: int|string|null, status?: string|null}  $filters
     */
    public function publicForMonth(array $filters, CarbonImmutable $month): Collection
    {
        return $this->publicQuery($filters, $month)
            ->with('posyandu:id,name,slug,village,district,city')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Jumlah kegiatan per tanggal untuk kalender.
     *
     * @return array<string, int> key 'Y-m-d'
     */
    public function publicCountsPerDay(array $filters, CarbonImmutable $month): array
    {
        return $this->publicQuery($filters, $month)
            ->get(['date'])
            ->groupBy(fn (Schedule $s) => $s->date->format('Y-m-d'))
            ->map->count()
            ->all();
    }

    /** Jadwal terbit milik satu Posyandu, dipisah mendatang & sebelumnya. */
    public function publicForPosyandu(int $posyanduId): array
    {
        $base = Schedule::query()
            ->where('posyandu_id', $posyanduId)
            ->where('publication_status', PublicationStatus::Published->value);

        return [
            'upcoming' => (clone $base)->whereDate('date', '>=', today())->orderBy('date')->orderBy('start_time')->get(),
            'past' => (clone $base)->whereDate('date', '<', today())->orderByDesc('date')->limit(5)->get(),
        ];
    }

    /** Jadwal mendatang untuk dashboard; null = seluruh Posyandu. */
    public function upcoming(?int $posyanduId, int $limit, bool $publicOnly = false): Collection
    {
        return Schedule::query()
            ->with('posyandu:id,name')
            ->upcoming()
            ->when($posyanduId !== null, fn (Builder $q) => $q->where('posyandu_id', $posyanduId))
            ->when($publicOnly, fn (Builder $q) => $q->publiclyVisible())
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit($limit)
            ->get();
    }

    /** @return array{total: int, upcoming: int, upcoming_draft: int, next_seven_days: int} */
    public function stats(?int $posyanduId): array
    {
        $scoped = fn () => Schedule::query()->when($posyanduId !== null, fn (Builder $q) => $q->where('posyandu_id', $posyanduId));

        return [
            'total' => $scoped()->count(),
            'upcoming' => $scoped()->upcoming()->count(),
            'upcoming_draft' => $scoped()->upcoming()->where('publication_status', PublicationStatus::Draft->value)->count(),
            'next_seven_days' => $scoped()
                ->where('status', ScheduleStatus::Upcoming->value)
                ->whereBetween('date', [today()->toDateString(), today()->addDays(6)->toDateString()])
                ->count(),
        ];
    }

    public function create(array $attributes, array $ownership): Schedule
    {
        $schedule = new Schedule($attributes);
        $schedule->forceFill($ownership)->save();

        return $schedule;
    }

    public function update(Schedule $schedule, array $attributes, array $ownership): Schedule
    {
        $schedule->fill($attributes)->forceFill($ownership)->save();

        return $schedule;
    }

    public function delete(Schedule $schedule): void
    {
        $schedule->delete();
    }

    private function filtered(array $filters): Builder
    {
        return Schedule::query()
            ->when($filters['search'] ?? null, function (Builder $q, string $s) {
                $like = '%'.addcslashes($s, '\\%_').'%';
                $q->where(fn (Builder $q) => $q->where('title', 'like', $like)
                    ->orWhereHas('posyandu', fn (Builder $p) => $p->where('name', 'like', $like)));
            })
            ->when($this->parseMonth($filters['month'] ?? null), function (Builder $q, CarbonImmutable $m) {
                $q->whereBetween('date', [$m->startOfMonth()->toDateString(), $m->endOfMonth()->toDateString()]);
            })
            ->when(in_array($filters['status'] ?? null, ScheduleStatus::values(), true), fn (Builder $q) => $q->where('status', $filters['status']));
    }

    private function publicQuery(array $filters, CarbonImmutable $month): Builder
    {
        return $this->filtered(['search' => $filters['search'] ?? null, 'status' => $filters['status'] ?? null, 'month' => $month->format('Y-m')])
            ->publiclyVisible()
            ->when($filters['city'] ?? null, fn (Builder $q, string $c) => $q->whereHas('posyandu', fn (Builder $p) => $p->where('city', $c)))
            ->when($filters['posyandu_id'] ?? null, fn (Builder $q, $id) => $q->where('posyandu_id', (int) $id));
    }

    public function parseMonth(?string $month): ?CarbonImmutable
    {
        if (! $month || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return null;
        }

        return CarbonImmutable::createFromFormat('!Y-m', $month)->startOfMonth();
    }
}
