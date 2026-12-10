<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PosyanduRequest;
use App\Models\Posyandu;
use App\Services\PosyanduService;
use App\Support\RegionDirectory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosyanduController extends Controller
{
    public function __construct(
        private readonly PosyanduService $posyandus,
        private readonly RegionDirectory $regions,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Posyandu::class);
        $filters = $this->filters($request, ['search', 'city', 'status']);

        return view('backend-testing.admin.posyandu.index', [
            'posyandus' => $this->posyandus->paginate($filters),
            'filters' => $filters,
            'cities' => $this->regions->cities(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Posyandu::class);

        return view('backend-testing.admin.posyandu.form', ['posyandu' => new Posyandu(['is_active' => true]), 'regions' => $this->regions->tree()]);
    }

    public function store(PosyanduRequest $request): RedirectResponse
    {
        $posyandu = $this->posyandus->create($request->posyanduData(), $request->file('photo'), $request->user());

        return redirect()->route('admin.posyandu.show', $posyandu)->with('status', 'Posyandu berhasil ditambahkan.');
    }

    public function show(Posyandu $posyandu): View
    {
        $this->authorize('view', $posyandu);
        $posyandu->load(['kaders:id,name,email,posyandu_id,is_active'])->loadCount(['schedules', 'services']);

        return view('backend-testing.admin.posyandu.show', ['posyandu' => $posyandu]);
    }

    public function edit(Posyandu $posyandu): View
    {
        $this->authorize('update', $posyandu);

        return view('backend-testing.admin.posyandu.form', ['posyandu' => $posyandu, 'regions' => $this->regions->tree()]);
    }

    public function update(PosyanduRequest $request, Posyandu $posyandu): RedirectResponse
    {
        $this->posyandus->update($posyandu, $request->posyanduData(), $request->file('photo'), $request->boolean('remove_photo'), $request->user());

        return redirect()->route('admin.posyandu.show', $posyandu)->with('status', 'Posyandu berhasil diperbarui.');
    }

    public function destroy(Request $request, Posyandu $posyandu): RedirectResponse
    {
        $this->authorize('delete', $posyandu);

        try {
            $this->posyandus->delete($posyandu, $request->user());
        } catch (BusinessRuleException $e) {
            return back()->withErrors(['delete' => $e->getMessage()]);
        }

        return redirect()->route('admin.posyandu.index')->with('status', 'Posyandu berhasil dihapus.');
    }
}
