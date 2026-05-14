@if ($paginator->hasPages())
    @section('relLinks')
        @if (PaginateRoute::previousPageUrl())
            <link rel="prev" href="{{ PaginateRoute::previousPageUrl() }}/">
        @endif

        @if (PaginateRoute::nextPageUrl($paginator))
            <link rel="next" href="{{ PaginateRoute::nextPageUrl($paginator) }}/">
        @endif
    @endsection

    <nav class="pagination-wrapper">
        <div class="pagination">
            @if ($paginator->onFirstPage())
                <a class="disabled prev" href="#" title="Prev"><span class="icons icon-arrow-left"></span></a>
            @else
                <a class="prev" href="{{ PaginateRoute::previousPageUrl().'/' }}" title="Prev"><span
                            class="icons icon-arrow-left"></span></a>
            @endif

            @foreach ($elements as $element)

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <a class="active" href="#">{{ $page }}</a>
                        @elseif (
                            $page == 1 ||
                            $page == $paginator->lastPage() ||
                            ($page >= $paginator->currentPage() - 1 && $page <= $paginator->currentPage() + 1)
                        )
                            <a href="{{ PaginateRoute::pageUrl($page).'/' }}">{{ $page }}</a>
                        @elseif ($page == $paginator->currentPage() - 2 || $page == $paginator->currentPage() + 2)
                            <div class="dots"><span>...</span></div>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="next" href="{{ PaginateRoute::nextPageUrl($paginator).'/' }}" title="Next"><span
                            class="icons icon-arrow-right"></span></a>
            @else
                <a class="disabled next" href="#" title="Next"><span class="icons icon-arrow-right"></span></a>
            @endif
        </div>
    </nav>
@endif
