<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Checklist persiapan kunjungan (FR-PUB-016). Tanpa database; centang disimpan di localStorage.
 */
class ChecklistController extends Controller
{
    public function __invoke(): View
    {
        return view('backend-testing.public.checklist', ['groups' => config('posyanducare.checklist')]);
    }
}
