@props(['article'])
<a href="{{ route('public.artikel.show', $article->slug) }}" class="pc-article-card">
    <x-thumb :article="$article" />
    <div class="pc-article-card__meta">
        <span class="pc-chip is-mint">{{ $article->category->label() }}</span>
        <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('j F Y') }}</time>
    </div>
    <h3 class="pc-article-card__title">{{ $article->title }}</h3>
    <p class="pc-article-card__excerpt">{{ $article->plainExcerpt(170) }}</p>
</a>
