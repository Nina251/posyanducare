<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicInformationService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(PublicInformationService $public): View
    {
        return view('backend-testing.public.home', $public->home() + ['regions' => $public->regionOptions()]);
    }
}
