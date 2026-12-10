<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KaderRequest;
use App\Models\User;
use App\Services\KaderService;
use App\Services\PosyanduService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Manajemen akun Kader (FR-ADM-011..015). Route parameter {kader} terikat ke User.
 */
class KaderController extends Controller
{
    public function __construct(
        private readonly KaderService $kaders,
        private readonly PosyanduService $posyandus,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);
        $filters = $this->filters($request, ['search', 'posyandu_id', 'status']);

        return view('backend-testing.admin.kader.index', [
            'kaders' => $this->kaders->paginate($filters),
            'filters' => $filters,
            'posyanduOptions' => $this->posyandus->options(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('backend-testing.admin.kader.form', ['kader' => new User(['is_active' => true]), 'posyanduOptions' => $this->posyandus->options()]);
    }

    public function store(KaderRequest $request): RedirectResponse
    {
        $kader = $this->kaders->create($request->validated(), $request->user());

        return redirect()->route('admin.kader.show', $kader)->with('status', 'Akun kader berhasil dibuat.');
    }

    public function show(User $kader): View
    {
        $this->authorize('view', $kader);

        return view('backend-testing.admin.kader.show', ['kader' => $kader->load('posyandu')]);
    }

    public function edit(User $kader): View
    {
        $this->authorize('update', $kader);

        return view('backend-testing.admin.kader.form', ['kader' => $kader, 'posyanduOptions' => $this->posyandus->options()]);
    }

    public function update(KaderRequest $request, User $kader): RedirectResponse
    {
        $this->kaders->update($kader, $request->validated(), $request->user());

        return redirect()->route('admin.kader.show', $kader)->with('status', 'Akun kader berhasil diperbarui.');
    }

    public function destroy(Request $request, User $kader): RedirectResponse
    {
        $this->authorize('delete', $kader);
        $this->kaders->delete($kader, $request->user());

        return redirect()->route('admin.kader.index')->with('status', 'Akun kader berhasil dihapus.');
    }
}
