@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, min($current - 2, $last - 4));
        $end = min($last, $start + 4);
    @endphp
    <nav class="kw-pagination" role="navigation" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="kw-page-btn disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </span>
        @else
            <a class="kw-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
        @endif

        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $current)
                <span class="kw-page-btn active" aria-current="page">{{ $page }}</span>
            @else
                <a class="kw-page-btn" href="{{ $paginator->url($page) }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
            @endif
        @endfor

        @if ($paginator->hasMorePages())
            <a class="kw-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @else
            <span class="kw-page-btn disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        @endif
    </nav>
@endif
