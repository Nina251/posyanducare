<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicInformationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Edukasi: hanya artikel Published dengan tanggal terbit <= hari ini (BR-018). Draft → 404.
 */
class ArticleController extends Controller
{
    public function __construct(private readonly PublicInformationService $public) {}

    public function index(Request $request): View
    {
        $filters = $this->filters($request, ['search', 'category']);

        return view('backend-testing.public.articles', [
            'featured' => $this->public->featuredArticle(),
            'articles' => $this->public->articles($filters),
            'filters' => $filters,
        ]);
    }

    public function show(string $slug): View
    {
        $data = $this->public->article($slug);
        abort_if($data === null, 404);

        return view('backend-testing.public.article-show', $data);
    }
}
