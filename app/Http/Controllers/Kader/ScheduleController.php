<?php

namespace App\Http\Controllers\Kader;

use App\Enums\ScheduleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Kader\ScheduleRequest;
use App\Models\Schedule;
use App\Services\ScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Jadwal Posyandu milik Kader. Tidak ada aksi hapus (BR-007).
 */
class ScheduleController extends Controller
{
    public function __construct(private readonly ScheduleService $schedules) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Schedule::class);
        $filters = $this->filters($request, ['search', 'month', 'status', 'publication']);

        return view('backend-testing.schedules.index', [
            'schedules' => $this->schedules->paginateFor($request->user(), $filters),
            'filters' => $filters,
            'posyanduOptions' => collect(),
            'routePrefix' => 'kader',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Schedule::class);

        return view('backend-testing.schedules.form', ['schedule' => new Schedule(['status' => ScheduleStatus::Upcoming]), 'posyanduOptions' => collect(), 'routePrefix' => 'kader']);
    }

    public function store(ScheduleRequest $request): RedirectResponse
    {
        $schedule = $this->schedules->create($request->validated(), $request->user());

        return redirect()->route('kader.jadwal.show', $schedule)->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Schedule $schedule): View
    {
        $this->authorize('view', $schedule);

        return view('backend-testing.schedules.show', ['schedule' => $schedule->load(['posyandu', 'creator', 'editor']), 'routePrefix' => 'kader']);
    }

    public function edit(Schedule $schedule): View
    {
        $this->authorize('update', $schedule);

        return view('backend-testing.schedules.form', ['schedule' => $schedule, 'posyanduOptions' => collect(), 'routePrefix' => 'kader']);
    }

    public function update(ScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $this->schedules->update($schedule, $request->validated(), $request->user());

        return redirect()->route('kader.jadwal.show', $schedule)->with('status', 'Jadwal berhasil diperbarui.');
    }
}
