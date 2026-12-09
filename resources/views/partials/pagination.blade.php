@if ($paginator->hasPages())
    <ul class="pagination">
        @if ($paginator->onFirstPage())
            <li class="is-disabled"><span>&laquo;</span></li>
        @else
            <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo;</a></li>
        @endif

        @php
            $current = $paginator->currentPage();
            $last = $paginator->lastPage();
            $start = max(1, $current - 2);
            $end = min($last, $current + 2);
        @endphp

        @if ($start > 1)
            <li><a href="{{ $paginator->url(1) }}">1</a></li>
            @if ($start > 2)
                <li class="is-disabled"><span>&hellip;</span></li>
            @endif
        @endif

        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $current)
                <li class="is-active"><span>{{ $page }}</span></li>
            @else
                <li><a href="{{ $paginator->url($page) }}">{{ $page }}</a></li>
            @endif
        @endfor

        @if ($end < $last)
            @if ($end < $last - 1)
                <li class="is-disabled"><span>&hellip;</span></li>
            @endif
            <li><a href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
        @endif

        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">&raquo;</a></li>
        @else
            <li class="is-disabled"><span>&raquo;</span></li>
        @endif
    </ul>
@endif
