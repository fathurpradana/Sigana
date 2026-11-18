@if($paginator->hasPages())
    <nav class="record-pagination" aria-label="Navigasi halaman {{ $label }}">
        @if($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}#{{ $anchor }}">← Sebelumnya</a>
        @else
            <span></span>
        @endif
        <span>Halaman {{ $paginator->currentPage() }}</span>
        @if($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}#{{ $anchor }}">Berikutnya →</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
