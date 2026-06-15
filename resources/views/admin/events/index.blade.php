@extends('admin.layout')

@push('head')
    <style>
        /* === PAGINA Evenimente - DESIGN MINIMALIST COMPACT === */
        
        .events-page-shell {
            padding: 8px 0 12px;
        }

        .events-panel {
            background: #fefdfb;
            border: 1px solid #e7dcd1;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(69, 44, 21, 0.03);
            overflow: hidden;
        }

        .events-panel-inner {
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .events-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .events-header-left {
            flex: 1;
        }

        .events-label {
            display: inline-block;
            margin-bottom: 6px;
            color: #9f8972;
            font-size: 0.7rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-weight: 700;
        }

        .events-title {
            margin: 0 0 4px 0;
            font-size: 1.6rem;
            line-height: 1.1;
            color: #3f2d22;
            font-weight: 800;
            letter-spacing: -0.01em;
        }

        .events-description {
            margin: 0;
            color: #8a7158;
            font-size: 0.85rem;
            line-height: 1.4;
            font-weight: 400;
        }

        .events-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .events-add-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 20px;
            border-radius: 10px;
            border: none;
            background: #8a6b55;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.88rem;
            line-height: 1;
            white-space: nowrap;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(87, 54, 26, 0.1);
            transition: background 0.2s ease, transform 0.15s ease;
            cursor: pointer;
        }

        .events-add-btn i {
            font-size: 0.9rem;
        }

        .events-add-btn:hover {
            background: #7a5f48;
            transform: translateY(-1px);
        }

        /* === LISTA COMPACTĂ === */
        
        .events-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .event-item {
            background: #ffffff;
            border: 1px solid #e7dcd1;
            border-radius: 12px;
            padding: 12px 16px;
            transition: border-color 0.2s ease, background 0.2s ease;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: center;
        }

        .event-item:hover {
            background: #faf8f5;
            border-color: #d9cdc4;
        }

        /* Latura stanga - titlu, slug, descriere */
        .event-summary {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .event-title {
            margin: 0;
            font-size: 0.95rem;
            color: #3f2d22;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .event-slug {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 8px;
            background: #f5ede6;
            color: #8a7158;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            width: fit-content;
            text-transform: lowercase;
        }

        .event-description {
            margin: 0;
            color: #8a7158;
            font-size: 0.8rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 400;
        }

        /* Latura dreapta - meta + actiuni */
        .event-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-shrink: 0;
            flex-wrap: nowrap;
        }

        .event-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: nowrap;
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 3px;
            padding: 4px 9px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .meta-pill.sort {
            color: #8a7158;
            background: #f5ede6;
            border-color: #e7dcd1;
        }

        .meta-pill.status.active {
            color: #2d5033;
            background: #e8f3eb;
            border-color: #d4e8d9;
        }

        .meta-pill.status.inactive {
            color: #7a6250;
            background: #f2e9e0;
            border-color: #e7dcd1;
        }

        .event-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 11px;
            height: 32px;
            border-radius: 10px;
            border: none;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            transition: background 0.2s ease, transform 0.15s ease;
            justify-content: center;
            cursor: pointer;
        }

        .action-btn i {
            font-size: 0.7rem;
        }

        .action-btn.edit {
            background: #f5ede6;
            color: #5a4035;
            border: 1px solid #e7dcd1;
        }

        .action-btn.edit:hover {
            background: #ede1d6;
            transform: translateY(-1px);
        }

        .action-btn.delete {
            background: #faf7f4;
            color: #7a6250;
            border: 1px solid #e7dcd1;
        }

        .action-btn.delete:hover {
            background: #f2e9e0;
            transform: translateY(-1px);
        }

        .events-empty {
            background: #faf8f5;
            border: 1px solid #e7dcd1;
            border-radius: 12px;
            padding: 14px 16px;
            text-align: center;
            color: #8a7158;
            font-size: 0.85rem;
            font-weight: 400;
        }

        .pagination {
            margin-top: 12px;
            display: flex;
            justify-content: center;
            gap: 4px;
        }

        /* === RESPONSIVE === */
        
        @media (max-width: 1024px) {
            .events-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .events-actions {
                width: 100%;
            }

            .events-add-btn {
                width: 100%;
                justify-content: center;
            }

            .event-item {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .event-right {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .event-meta {
                width: 100%;
                justify-content: flex-start;
            }

            .event-actions {
                width: 100%;
                justify-content: flex-start;
            }
        }

        @media (max-width: 768px) {
            .events-panel-inner {
                padding: 16px 18px;
                gap: 14px;
            }

            .events-title {
                font-size: 1.3rem;
            }

            .events-description {
                font-size: 0.8rem;
            }

            .events-add-btn {
                padding: 8px 16px;
                font-size: 0.82rem;
            }

            .event-item {
                padding: 10px 14px;
                gap: 8px;
            }

            .event-title {
                font-size: 0.9rem;
            }

            .event-slug {
                font-size: 0.65rem;
                padding: 2px 7px;
            }

            .event-description {
                font-size: 0.75rem;
                -webkit-line-clamp: 1;
            }

            .event-right {
                width: 100%;
            }

            .event-actions {
                justify-content: flex-start;
                gap: 5px;
            }

            .action-btn {
                padding: 5px 9px;
                height: 30px;
                font-size: 0.7rem;
            }

            .meta-pill {
                padding: 3px 8px;
                font-size: 0.65rem;
            }
        }

        @media (max-width: 480px) {
            .events-page-shell {
                padding: 6px 0 10px;
            }

            .events-panel-inner {
                padding: 12px 14px;
                gap: 10px;
            }

            .events-label {
                font-size: 0.65rem;
                margin-bottom: 4px;
            }

            .events-title {
                font-size: 1.1rem;
                margin-bottom: 2px;
            }

            .events-description {
                font-size: 0.75rem;
            }

            .events-add-btn {
                padding: 7px 14px;
                font-size: 0.75rem;
                gap: 5px;
            }

            .event-item {
                padding: 10px 12px;
                gap: 8px;
                grid-template-columns: 1fr;
            }

            .event-title {
                font-size: 0.85rem;
            }

            .event-slug {
                font-size: 0.6rem;
                padding: 2px 6px;
            }

            .event-description {
                font-size: 0.72rem;
            }

            .event-right {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 6px;
            }

            .event-meta {
                order: 1;
                width: 100%;
                gap: 6px;
            }

            .event-actions {
                order: 2;
                width: 100%;
                gap: 5px;
            }

            .meta-pill {
                padding: 3px 7px;
                font-size: 0.6rem;
            }

            .action-btn {
                flex: 1;
                padding: 5px 8px;
                height: 28px;
                font-size: 0.65rem;
            }

            .events-empty {
                padding: 12px 14px;
                font-size: 0.8rem;
            }
        }
    </style>
@endpush

@section('page-title', 'Evenimente')

@section('content')
<div class="events-page-shell">
    <div class="events-panel">
        <div class="events-panel-inner">
            <div class="events-header">
                <div class="events-header-left">
                    <div class="events-label">Panou Evenimente</div>
                    <h1 class="events-title">Evenimente</h1>
                    <p class="events-description">Gestionează tipurile de evenimente disponibile pentru rezervări.</p>
                </div>
                <div class="events-actions">
                    <a href="{{ route('admin.events.create') }}" class="events-add-btn">
                        <i class="fas fa-plus"></i>
                        Adaugă
                    </a>
                </div>
            </div>

            @if($eventTypes->count())
                <div class="events-list">
                    @foreach($eventTypes as $eventType)
                        <article class="event-item">
                            <div class="event-summary">
                                <h2 class="event-title">{{ $eventType->name }}</h2>
                                <span class="event-slug">{{ $eventType->slug }}</span>
                                <p class="event-description">{{ $eventType->description ?? 'Fără descriere' }}</p>
                            </div>

                            <div class="event-right">
                                <div class="event-meta">
                                    <span class="meta-pill sort">S {{ $eventType->sort_order }}</span>
                                    <span class="meta-pill status {{ $eventType->status ? 'active' : 'inactive' }}">{{ $eventType->status ? 'Activ' : 'Inactiv' }}</span>
                                </div>
                                <div class="event-actions">
                                    <a href="{{ route('admin.events.edit', $eventType) }}" class="action-btn edit" title="Editează">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $eventType) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete" title="Șterge" onclick="return confirm('Ești sigur?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pagination">
                    {{ $eventTypes->links() }}
                </div>
            @else
                <div class="events-empty">
                    Nu există tipuri de evenimente. <a href="{{ route('admin.events.create') }}" style="color: #8a6b55; text-decoration: underline; font-weight: 700;">Adaugă acum</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
