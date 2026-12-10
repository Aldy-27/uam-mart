@if ($paginator->total() > 0)
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
        <div class="small text-secondary">
            Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
            dari <strong>{{ $paginator->total() }}</strong> data
            (Halaman <strong>{{ $paginator->currentPage() }}</strong> dari <strong>{{ $paginator->lastPage() }}</strong>)
        </div>

        <nav aria-label="Navigasi halaman">
            @if ($paginator->hasPages())
                <div class="uam-pagination-links">
                    {{ $paginator->onEachSide(1)->links() }}
                </div>
            @else
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">&lsaquo;</span>
                    </li>
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">&rsaquo;</span>
                    </li>
                </ul>
            @endif
        </nav>
    </div>
@endif

