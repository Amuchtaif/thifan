@if ($paginator->hasPages())
    <nav class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 w-100" aria-label="Navigasi Halaman">
        {{-- Info text --}}
        <div class="text-muted small" style="font-size: 0.82rem;">
            Menampilkan
            <span class="fw-semibold text-dark">{{ $paginator->firstItem() }}</span>
            sampai
            <span class="fw-semibold text-dark">{{ $paginator->lastItem() }}</span>
            dari
            <span class="fw-semibold text-dark">{{ $paginator->total() }}</span>
            data
        </div>

        {{-- Page buttons --}}
        <ul class="pagination pagination-sm mb-0" style="gap: 4px;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="border-radius: 8px; border: 1px solid #E2E8F0; color: #94A3B8; min-width: 34px; text-align: center;">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="border-radius: 8px; border: 1px solid #E2E8F0; color: #475569; min-width: 34px; text-align: center;">&lsaquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" style="border-radius: 8px; border: 1px solid #E2E8F0; color: #94A3B8; min-width: 34px; text-align: center;">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link" style="border-radius: 8px; background: linear-gradient(135deg, #0B6B1F 0%, #2E8B32 100%); border-color: #0B6B1F; color: #fff; min-width: 34px; text-align: center; font-weight: 600; box-shadow: 0 2px 6px rgba(11, 107, 31, 0.25);">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}" style="border-radius: 8px; border: 1px solid #E2E8F0; color: #475569; min-width: 34px; text-align: center; transition: all 0.2s ease;">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" style="border-radius: 8px; border: 1px solid #E2E8F0; color: #475569; min-width: 34px; text-align: center;">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" style="border-radius: 8px; border: 1px solid #E2E8F0; color: #94A3B8; min-width: 34px; text-align: center;">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
