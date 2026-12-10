<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicInformationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __invoke(Request $request, PublicInformationService $public): View
    {
        $filters = $this->filters($request, ['search', 'posyandu_id', 'category']);

        return view('backend-testing.public.services', [
            'groups' => $public->serviceGroups($filters),
            'posyanduOptions' => $public->posyanduOptions(),
            'filters' => $filters,
        ]);
    }
}
