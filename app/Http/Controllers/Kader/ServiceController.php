<?php

namespace App\Http\Controllers\Kader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kader\ServiceRequest;
use App\Models\Service;
use App\Services\ServiceManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Layanan Posyandu milik Kader. Tidak ada aksi hapus (BR-007).
 */
class ServiceController extends Controller
{
    public function __construct(private readonly ServiceManagementService $services) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Service::class);
        $filters = $this->filters($request, ['search', 'category']);

        return view('backend-testing.services.index', [
            'services' => $this->services->paginateFor($request->user(), $filters),
            'filters' => $filters,
            'posyanduOptions' => collect(),
            'routePrefix' => 'kader',
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Service::class);

        return view('backend-testing.services.form', ['service' => new Service(['is_active' => true]), 'posyanduOptions' => collect(), 'routePrefix' => 'kader']);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = $this->services->create($request->validated(), $request->user());

        return redirect()->route('kader.layanan.show', $service)->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function show(Service $service): View
    {
        $this->authorize('view', $service);

        return view('backend-testing.services.show', ['service' => $service->load(['posyandu', 'creator', 'editor']), 'routePrefix' => 'kader']);
    }

    public function edit(Service $service): View
    {
        $this->authorize('update', $service);

        return view('backend-testing.services.form', ['service' => $service, 'posyanduOptions' => collect(), 'routePrefix' => 'kader']);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $this->services->update($service, $request->validated(), $request->user());

        return redirect()->route('kader.layanan.show', $service)->with('status', 'Layanan berhasil diperbarui.');
    }
}
