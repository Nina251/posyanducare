<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Services\PosyanduService;
use App\Services\ServiceManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ServiceManagementService $services,
        private readonly PosyanduService $posyandus,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Service::class);
        $filters = $this->filters($request, ['search', 'posyandu_id', 'category']);

        return view('backend-testing.services.index', [
            'services' => $this->services->paginateFor($request->user(), $filters),
            'filters' => $filters,
            'posyanduOptions' => $this->posyandus->options(),
            'routePrefix' => 'admin',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Service::class);

        return view('backend-testing.services.form', ['service' => new Service(['is_active' => true]), 'posyanduOptions' => $this->posyandus->options(), 'routePrefix' => 'admin']);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = $this->services->create($request->validated(), $request->user());

        return redirect()->route('admin.layanan.show', $service)->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function show(Service $service): View
    {
        $this->authorize('view', $service);

        return view('backend-testing.services.show', ['service' => $service->load(['posyandu', 'creator', 'editor']), 'routePrefix' => 'admin']);
    }

    public function edit(Service $service): View
    {
        $this->authorize('update', $service);

        return view('backend-testing.services.form', ['service' => $service, 'posyanduOptions' => $this->posyandus->options(), 'routePrefix' => 'admin']);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $this->services->update($service, $request->validated(), $request->user());

        return redirect()->route('admin.layanan.show', $service)->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service): RedirectResponse
    {
        $this->authorize('delete', $service);
        $this->services->delete($service, $request->user());

        return redirect()->route('admin.layanan.index')->with('status', 'Layanan berhasil dihapus.');
    }
}
