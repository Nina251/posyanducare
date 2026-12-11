<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Posyandu;
use App\Repositories\ArticleRepository;
use App\Repositories\PosyanduRepository;
use App\Repositories\ScheduleRepository;
use App\Repositories\ServiceRepository;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Data situs publik. Seluruh query memakai scope publik (BR-002, BR-015, BR-018, BR-022).
 */
class PublicInformationService
{
    public function __construct(
        private readonly PosyanduRepository $posyandus,
        private readonly ScheduleRepository $schedules,
        private readonly ServiceRepository $services,
        private readonly ArticleRepository $articles,
    ) {}

    public function home(): array
    {
        $counts = $this->posyandus->countByStatus();
        $month = CarbonImmutable::today()->startOfMonth();
        $twoWeeks = CarbonImmutable::today()->addDays(13);
        $upcoming = $this->schedules->upcoming(null, 6, publicOnly: true);

        return [
            'active_posyandu_count' => $counts['active'],
            'upcoming_schedules' => $upcoming->filter(fn ($s) => $s->date->lte($twoWeeks))->values(),
            'next_schedule' => $upcoming->first(),
            'latest_articles' => $this->articles->latestPublished(3),
            'service_groups' => $this->services->publicGrouped([])->take(6),
            'calendar_month' => $month,
            'calendar' => $this->calendar([], $month),
            'districts' => $this->posyandus->countPerDistrict(),
            'featured_posyandus' => $this->posyandus->withNearestPublicSchedule(3),
        ];
    }

    public function searchPosyandu(array $filters): LengthAwarePaginator
    {
        return $this->posyandus->paginatePublic($filters, config('posyanducare.per_page.public_posyandu'));
    }

    public function mapPoints(array $filters): Collection
    {
        return $this->posyandus->publicMapPoints($filters);
    }

    public function regionOptions(): array
    {
        return $this->posyandus->activeRegionOptions();
    }

    public function posyanduOptions(): Collection
    {
        return $this->posyandus->options(onlyActive: true);
    }

    /** @return array{posyandu: Posyandu, upcoming: Collection, past: Collection, services: Collection}|null */
    public function posyanduDetail(string $slug): ?array
    {
        $posyandu = $this->posyandus->findPublicBySlug($slug);

        if (! $posyandu) {
            return null;
        }

        $schedules = $this->schedules->publicForPosyandu($posyandu->id);

        return [
            'posyandu' => $posyandu,
            'upcoming' => $schedules['upcoming'],
            'past' => $schedules['past'],
            'services' => $this->services->publicForPosyandu($posyandu->id),
        ];
    }

    public function resolveMonth(?string $month): CarbonImmutable
    {
        return $this->schedules->parseMonth($month) ?? CarbonImmutable::today()->startOfMonth();
    }

    public function schedulesForMonth(array $filters, CarbonImmutable $month): Collection
    {
        return $this->schedules->publicForMonth($filters, $month);
    }

    /**
     * Grid kalender Senin–Minggu dengan jumlah kegiatan per tanggal (FR-PUB-011).
     *
     * @return list<list<array{date: CarbonImmutable, in_month: bool, is_today: bool, count: int}>>
     */
    public function calendar(array $filters, CarbonImmutable $month): array
    {
        $counts = $this->schedules->publicCountsPerDay($filters, $month);
        $cursor = $month->startOfMonth()->startOfWeek(CarbonImmutable::MONDAY);
        $end = $month->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        $weeks = [];

        while ($cursor <= $end) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $week[] = [
                    'date' => $cursor,
                    'in_month' => $cursor->month === $month->month,
                    'is_today' => $cursor->isToday(),
                    'count' => $counts[$cursor->format('Y-m-d')] ?? 0,
                ];
                $cursor = $cursor->addDay();
            }
            $weeks[] = $week;
        }

        return $weeks;
    }

    public function serviceGroups(array $filters): Collection
    {
        return $this->services->publicGrouped($filters);
    }

    public function articles(array $filters): LengthAwarePaginator
    {
        return $this->articles->paginatePublished($filters, config('posyanducare.per_page.public_articles'));
    }

    public function featuredArticle(): ?Article
    {
        return $this->articles->featured();
    }

    /** @return array{article: Article, related: Collection}|null */
    public function article(string $slug): ?array
    {
        $article = $this->articles->findPublishedBySlug($slug);

        return $article ? ['article' => $article, 'related' => $this->articles->related($article, 3)] : null;
    }
}
