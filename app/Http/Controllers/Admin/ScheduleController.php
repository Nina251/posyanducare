<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ScheduleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScheduleRequest;
use App\Models\Schedule;
use App\Services\PosyanduService;
use App\Services\ScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(
        private readonly ScheduleService $schedules,
        private readonly PosyanduService $posyandus,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Schedule::class);
        $filters = $this->filters($request, ['search', 'posyandu_id', 'month', 'status', 'publication']);

        return view('backend-testing.schedules.index', [
            'schedules' => $this->schedules->paginateFor($request->user(), $filters),
            'filters' => $filters,
            'posyanduOptions' => $this->posyandus->options(),
            'routePrefix' => 'admin',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Schedule::class);

        return view('backend-testing.schedules.form', [
            'schedule' => new Schedule(['status' => ScheduleStatus::Upcoming]),
            'posyanduOptions' => $this->posyandus->options(),
            'routePrefix' => 'admin',
        ]);
    }

    public function store(ScheduleRequest $request): RedirectResponse
    {
        $schedule = $this->schedules->create($request->validated(), $request->user());

        return redirect()->route('admin.jadwal.show', $schedule)->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function show(Schedule $schedule): View
    {
        $this->authorize('view', $schedule);

        return view('backend-testing.schedules.show', ['schedule' => $schedule->load(['posyandu', 'creator', 'editor']), 'routePrefix' => 'admin']);
    }

    public function edit(Schedule $schedule): View
    {
        $this->authorize('update', $schedule);

        return view('backend-testing.schedules.form', ['schedule' => $schedule, 'posyanduOptions' => $this->posyandus->options(), 'routePrefix' => 'admin']);
    }

    public function update(ScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $this->schedules->update($schedule, $request->validated(), $request->user());

        return redirect()->route('admin.jadwal.show', $schedule)->with('status', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Request $request, Schedule $schedule): RedirectResponse
    {
        $this->authorize('delete', $schedule);
        $this->schedules->delete($schedule, $request->user());

        return redirect()->route('admin.jadwal.index')->with('status', 'Jadwal berhasil dihapus.');
    }
}
