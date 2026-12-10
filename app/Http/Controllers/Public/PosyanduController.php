<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicInformationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Cari Posyandu & detail (FR-PUB-002..009). Posyandu nonaktif → 404 (FR-PUB-018).
 */
class PosyanduController extends Controller
{
    public function __construct(private readonly PublicInformationService $public) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request, ['search', 'city', 'district', 'village']);

        return view('backend-testing.public.posyandu-index', [
            'posyandus' => $this->public->searchPosyandu($filters),
            'mapPoints' => $this->public->mapPoints($filters),
            'regions' => $this->public->regionOptions(),
            'filters' => $filters,
        ]);
    }

    public function show(string $slug): View
    {
        $detail = $this->public->posyanduDetail($slug);
        abort_if($detail === null, 404);

        return view('backend-testing.public.posyandu-show', $detail);
    }
}
