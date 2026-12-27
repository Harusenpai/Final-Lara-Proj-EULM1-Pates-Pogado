@if($paginator->hasPages())
<nav class="actions" aria-label="Pagination">
@if($paginator->onFirstPage())<span class="btn small secondary" aria-disabled="true">Previous</span>@else<a class="btn small secondary" href="{{ $paginator->previousPageUrl() }}">Previous</a>@endif
<span class="btn small secondary" aria-current="page">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
@if($paginator->hasMorePages())<a class="btn small secondary" href="{{ $paginator->nextPageUrl() }}">Next</a>@else<span class="btn small secondary" aria-disabled="true">Next</span>@endif
</nav>
@endif
