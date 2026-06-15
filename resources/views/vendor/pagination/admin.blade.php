@if ($paginator->hasPages())
    <style>
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin: 24px 0 10px;
        }

        .pagination-links {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            background: rgba(250, 246, 240, 0.9);
            border: 1px solid rgba(232, 222, 210, 0.95);
            border-radius: 999px;
            padding: 8px 10px;
            box-shadow: 0 2px 18px rgba(34, 22, 12, 0.06);
        }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            min-height: 38px;
            padding: 0 12px;
            border-radius: 14px;
            border: 1px solid transparent;
            color: #5c4937;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            background: transparent;
            transition: all 0.18s ease;
        }

        .page-link.page-control {
            background: #fff;
            border-color: rgba(232, 222, 210, 0.9);
        }

        .page-link.page-control:hover:not(.disabled) {
            background: #fbf1e3;
            border-color: rgba(212, 175, 55, 0.24);
            color: #8a6d4d;
        }

        .page-link.page-current {
            width: 42px;
            height: 42px;
            padding: 0;
            border-radius: 50%;
            background: #8a6d4d;
            color: #fff;
            font-size: 14px;
            box-shadow: 0 8px 20px rgba(58, 34, 18, 0.12);
            border-color: transparent;
        }

        .page-link.disabled {
            opacity: 0.4;
            pointer-events: none;
            color: #a09082;
        }

        @media (max-width: 640px) {
            .pagination-wrapper {
                margin: 18px 0 8px;
            }
            .pagination-links {
                gap: 10px;
                padding: 6px 8px;
            }
            .page-link {
                min-width: 34px;
                min-height: 34px;
                padding: 0 10px;
                font-size: 15px;
            }
            .page-link.page-current {
                width: 36px;
                height: 36px;
            }
        }
    </style>

    <div class="pagination-wrapper">
        <nav class="pagination-links" role="navigation" aria-label="Paginare galerie">
            @if ($paginator->onFirstPage())
                <span class="page-link page-control disabled" aria-disabled="true" aria-label="Pagina anterioară">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-link page-control" aria-label="Pagina anterioară">‹</a>
            @endif

            <span aria-current="page" class="page-link page-current">{{ $paginator->currentPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-link page-control" aria-label="Pagina următoare">›</a>
            @else
                <span class="page-link page-control disabled" aria-disabled="true" aria-label="Pagina următoare">›</span>
            @endif
        </nav>
    </div>
@endif
