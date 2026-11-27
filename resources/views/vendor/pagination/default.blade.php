@if ($paginator->hasPages())
    <div style="margin-bottom: 10px;">
        Элементов на странице:
        <form method="get" action="{{ url()->current() }}" style="display: inline;">
            <select name="perpage" onchange="this.form.submit()">
                <option value="2" @if($paginator->perPage() == 2) selected @endif>2</option>
                <option value="3" @if($paginator->perPage() == 3) selected @endif>3</option>
                <option value="4" @if($paginator->perPage() == 4) selected @endif>4</option>
                <option value="5" @if($paginator->perPage() == 5) selected @endif>5</option>
            </select>
        </form>
    </div>

    <nav>
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">&laquo;</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo;</a></li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">&raquo;</a></li>
            @else
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">&raquo;</span></li>
            @endif
        </ul>
    </nav>
@endif