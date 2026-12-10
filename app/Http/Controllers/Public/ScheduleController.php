<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicInformationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Jadwal publik: daftar per bulan + kalender (FR-PUB-010..011).
 */
class ScheduleController extends Controller
{
    public function __construct(private readonly PublicInformationService $public) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request, ['search', 'city', 'posyandu_id', 'status', 'month']);
        $month = $this->public->resolveMonth($filters['month']);

        return view('backend-testing.public.schedules', [
            'month' => $month,
            'schedules' => $this->public->schedulesForMonth($filters, $month),
            'calendar' => $this->public->calendar($filters, $month),
            'posyanduOptions' => $this->public->posyanduOptions(),
            'regions' => $this->public->regionOptions(),
            'filters' => $filters,
        ]);
    }
}
