@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman pesanan">
        <p>
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} pesanan
        </p>

        <div class="pagination-arrows">
            @if ($paginator->onFirstPage())
                <span class="is-disabled" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif

            <ul class="pagination-list">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li><span class="pagination-ellipsis" aria-disabled="true">{{ $element }}</span></li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <li>
                                @if ($page == $paginator->currentPage())
                                    <span class="pagination-current" aria-current="page">{{ $page }}</span>
                                @else
                                    <a class="pagination-link" href="{{ $url }}">{{ $page }}</a>
                                @endif
                            </li>
                        @endforeach
                    @endif
                @endforeach
            </ul>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="is-disabled" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
