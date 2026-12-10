<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private readonly ArticleService $articles) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Article::class);
        $filters = $this->filters($request, ['search', 'category', 'status']);

        return view('backend-testing.admin.article.index', ['articles' => $this->articles->paginate($filters), 'filters' => $filters]);
    }

    public function create(): View
    {
        $this->authorize('create', Article::class);

        return view('backend-testing.admin.article.form', ['article' => new Article(['status' => ArticleStatus::Draft, 'published_at' => today()])]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = $this->articles->create($request->articleData(), $request->file('thumbnail'), $request->user());

        return redirect()->route('admin.artikel.show', $article)->with('status', 'Artikel berhasil disimpan.');
    }

    public function show(Article $article): View
    {
        $this->authorize('view', $article);

        return view('backend-testing.admin.article.show', ['article' => $article->load('author')]);
    }

    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        return view('backend-testing.admin.article.form', ['article' => $article]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $this->articles->update($article, $request->articleData(), $request->file('thumbnail'), $request->boolean('remove_thumbnail'), $request->user());

        return redirect()->route('admin.artikel.show', $article)->with('status', 'Artikel berhasil diperbarui.');
    }

    public function publish(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('publish', $article);
        $this->articles->publish($article, $request->user());

        return back()->with('status', 'Artikel diterbitkan.');
    }

    public function unpublish(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('publish', $article);
        $this->articles->unpublish($article, $request->user());

        return back()->with('status', 'Artikel dikembalikan ke draf.');
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);
        $this->articles->delete($article, $request->user());

        return redirect()->route('admin.artikel.index')->with('status', 'Artikel berhasil dihapus.');
    }
}
