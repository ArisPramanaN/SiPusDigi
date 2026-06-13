@if ($paginator->hasPages())
<div class="pagination">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span style="opacity:.4;cursor:not-allowed;"><i class="ti ti-chevron-left" style="font-size:13px;"></i></span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"><i class="ti ti-chevron-left" style="font-size:13px;"></i></a>
    @endif

    {{-- Page Numbers --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <span>{{ $element }}</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="active" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"><i class="ti ti-chevron-right" style="font-size:13px;"></i></a>
    @else
        <span style="opacity:.4;cursor:not-allowed;"><i class="ti ti-chevron-right" style="font-size:13px;"></i></span>
    @endif
</div>
@endif
