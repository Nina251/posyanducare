@props(['paginator', 'summary' => false])
{{-- Paginasi kotak (aktif hitam). $summary menampilkan "Menampilkan 1–8 dari N data" (panel). --}}
@if ($summary || $paginator->hasPages())
    <div {{ $attributes->class(['d-flex align-items-center gap-3 flex-wrap', 'justify-content-between' => $summary, 'justify-content-center' => ! $summary]) }}>
        @if ($summary)
            <span>
                @if ($paginator->total())
                    Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
                @else
                    Tidak ada data
                @endif
            </span>
        @endif
        @if ($paginator->hasPages())
            <nav class="pc-pagination" aria-label="Halaman">
                @if ($paginator->onFirstPage())
                    <span class="page is-disabled" aria-hidden="true"><x-icon name="chevron-left" size="16" /></span>
                @else
                    <a class="page" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><x-icon name="chevron-left" size="16" /></a>
                @endif
                @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span class="page is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
                @if ($paginator->hasMorePages())
                    <a class="page" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><x-icon name="chevron-right" size="16" /></a>
                @else
                    <span class="page is-disabled" aria-hidden="true"><x-icon name="chevron-right" size="16" /></span>
                @endif
            </nav>
        @endif
    </div>
@endif
