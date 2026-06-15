@extends('admin.layout')

@section('page-title', 'Servicii')

@section('content')

<style>
    :root {
        --color-primary: #3d2817;
        --color-secondary: #5c4534;
        --color-tertiary: #8b7d72;
        --color-light: #f5ede1;
        --color-lighter: #fefdfb;
        --color-accent: #d2ac7d;
        --color-border: rgba(210, 172, 121, 0.12);
        --color-border-light: rgba(210, 172, 121, 0.08);
        --color-text-muted: #6f5d4b;
        --color-success: #4a7a3d;
        --color-success-bg: rgba(168, 213, 155, 0.12);
        --color-danger: #8b5a4d;
        --color-danger-bg: rgba(218, 148, 131, 0.12);
    }

    /* ========== PAGE LAYOUT ========== */
    .services-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 28px 24px;
    }

    /* HEADER */
    .services-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
        gap: 20px;
    }

    .services-header h1 {
        margin: 0;
        font-size: 32px;
        font-weight: 700;
        color: var(--color-primary);
        letter-spacing: -0.5px;
    }

    .services-header-right {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-shrink: 0;
    }

    /* ========== TAB NAVIGATION ========== */
    .services-tabs-wrapper {
        margin-bottom: 28px;
    }

    .services-tabs {
        display: flex;
        gap: 32px;
        border-bottom: 2px solid var(--color-border);
        padding: 0;
        margin: 0;
    }

    .tab-button {
        padding: 14px 0;
        border: none;
        background: transparent;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: var(--color-tertiary);
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        position: relative;
        margin: 0;
        white-space: nowrap;
    }

    .tab-button:hover {
        color: var(--color-secondary);
    }

    .tab-button.active {
        color: var(--color-primary);
        border-bottom-color: var(--color-accent);
        font-weight: 700;
    }

    /* ========== SECTIONS ========== */
    .services-section {
        display: none;
        animation: fadeIn 0.3s ease;
    }

    .services-section.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(2px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 20px;
    }

    .section-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--color-primary);
    }

    .btn-add-service {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        background: var(--color-light);
        border: 1px solid rgba(210, 172, 121, 0.15);
        border-radius: 8px;
        color: var(--color-secondary);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .btn-add-service:hover {
        background: rgba(210, 172, 121, 0.1);
        border-color: rgba(210, 172, 121, 0.25);
    }

    .services-mobile-list {
        display: none;
    }

    .btn-add-service::before {
        content: '+';
        font-size: 14px;
        font-weight: 700;
    }

    /* ========== TABLE STYLES ========== */
    .services-table-wrapper {
        overflow-x: auto;
    }

    .services-table {
        width: 100%;
        border-collapse: collapse;
    }

    .services-table thead {
        background: rgba(245, 240, 232, 0.6);
    }

    .services-table th {
        padding: 15px 14px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #8a7563;
        border-bottom: 1px solid rgba(210, 172, 121, 0.15);
    }

    /* Align specific header cells to match column contents */
    .services-table th:nth-child(3) { text-align: center; }
    .services-table th:nth-child(4) { text-align: center; }
    .services-table th:nth-child(5) { text-align: right; }

    /* Column widths - desktop */
    .services-table th:nth-child(1),
    .services-table td:nth-child(1) { width: 18%; min-width: 140px; text-align: left; }

    .services-table th:nth-child(2),
    .services-table td:nth-child(2) { width: 42%; min-width: 280px; text-align: left; }

    .services-table th:nth-child(3),
    .services-table td:nth-child(3) { width: 12%; min-width: 100px; text-align: center; }

    .services-table th:nth-child(4),
    .services-table td:nth-child(4) { width: 10%; min-width: 90px; text-align: center; }

    .services-table th:nth-child(5),
    .services-table td:nth-child(5) { width: 18%; min-width: 140px; text-align: right; }

    .services-table tbody tr {
        background: var(--color-lighter);
        border-bottom: 1px solid var(--color-border-light);
        transition: background-color 0.2s ease;
        height: auto;
    }

    .services-table tbody tr:hover {
        background: rgba(245, 241, 235, 0.85);
    }

    .services-table td {
        padding: 15px 14px;
        color: #5f4738;
        font-size: 14px;
        vertical-align: middle;
        line-height: 1.4;
    }

    /* TITLE COLUMN */
    .table-col-title {
        font-weight: 700;
        color: #3d2817;
        font-size: 14px;
        text-align: left;
        word-break: break-word;
    }

    /* DESCRIPTION COLUMN */
    .table-col-description {
        color: #6f5d4b;
        line-height: 1.35;
        text-align: left;
        font-size: 14px;
    }

    .table-col-description span {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* IMAGE COLUMN */
    .table-col-image {
        text-align: center;
        vertical-align: middle;
    }

    .table-col-image img,
    .table-col-image-placeholder {
        width: 56px;
        height: 56px;
        border-radius: 8px;
        object-fit: cover;
        background: #f5ede1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #8a6b4c;
        border: 1px solid rgba(210, 172, 121, 0.15);
        flex-shrink: 0;
    }

    /* STATUS COLUMN */
    .table-col-status {
        text-align: center;
        vertical-align: middle;
    }

    /* ACTIONS COLUMN */
    .table-col-actions {
        text-align: right;
        vertical-align: middle;
    }

    /* ========== BADGES ========== */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .badge-success {
        background: var(--color-success-bg);
        color: var(--color-success);
        border-color: rgba(168, 213, 155, 0.2);
    }

    .badge-danger {
        background: var(--color-danger-bg);
        color: var(--color-danger);
        border-color: rgba(218, 148, 131, 0.2);
    }

    /* ========== ACTIONS BUTTONS ========== */
    .actions,
    .service-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: nowrap;
    }

    .btn-edit,
    .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 34px;
        padding: 0 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        min-width: auto;
        line-height: 1;
    }

    .btn-edit {
        background: rgba(242, 232, 212, 0.92);
        color: #5c4534;
        border-color: rgba(210, 172, 121, 0.14);
    }

    .btn-edit:hover {
        background: rgba(239, 225, 205, 0.95);
        border-color: rgba(210, 172, 121, 0.3);
    }

    .btn-delete {
        background: rgba(252, 248, 244, 0.95);
        color: #8b5a4d;
        border-color: rgba(141, 93, 91, 0.12);
    }

    .btn-delete:hover {
        background: rgba(250, 246, 242, 1);
        border-color: rgba(141, 93, 91, 0.25);
    }

    /* ========== EMPTY STATE ========== */
    .empty-state {
        text-align: center;
        padding: 48px 24px;
        color: var(--color-tertiary);
    }

    .empty-state p {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
    }

    /* ========== PAGINATION ========== */
    .pagination-wrapper {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        padding-top: 16px;
        border-top: 1px solid var(--color-border);
    }

    /* ========== RESPONSIVE TABLET ========== */
    @media (max-width: 820px) {
        .services-container {
            padding: 20px 16px;
        }

        .services-header {
            flex-direction: column;
            align-items: flex-start;
            margin-bottom: 24px;
        }

        .services-header h1 {
            font-size: 26px;
        }

        .services-header-right {
            width: 100%;
        }

        .services-tabs {
            gap: 20px;
        }

        .tab-button {
            font-size: 13px;
            padding: 12px 0;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-add-service {
            width: 100%;
            justify-content: center;
        }

        .services-table td {
            padding: 14px 12px;
            font-size: 13px;
        }

        .services-table th {
            padding: 10px 12px;
            font-size: 10px;
        }

        .table-col-title {
            font-size: 13px;
        }

        .table-col-description {
            font-size: 13px;
        }

        .table-col-description span {
            -webkit-line-clamp: 2;
        }

        .table-col-image img,
        .table-col-image-placeholder {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .btn-edit,
        .btn-delete {
            height: 32px;
            padding: 0 12px;
            font-size: 12px;
        }

        .actions {
            gap: 6px;
        }
    }

    /* ========== RESPONSIVE MOBILE ========== */
    @media (max-width: 768px) {
        .services-container {
            padding: 16px 12px;
        }

        .services-header {
            margin-bottom: 20px;
        }

        .services-header h1 {
            font-size: 22px;
        }

        .services-tabs-wrapper {
            margin-bottom: 20px;
        }

        .services-tabs {
            gap: 16px;
            padding: 0;
        }

        .tab-button {
            font-size: 12px;
            padding: 10px 0;
        }

        .section-header {
            margin-bottom: 16px;
        }

        .section-header h2 {
            font-size: 15px;
        }

        .btn-add-service {
            width: 100%;
            font-size: 11px;
            padding: 8px 12px;
        }

        .services-table-wrapper {
            display: none !important;
        }

        .services-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 0;
        }

        .service-mobile-card {
            display: grid;
            grid-template-columns: 52px 1fr;
            gap: 10px;
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            background: #fffaf4;
            border: 1px solid rgba(150, 110, 75, 0.18);
            box-sizing: border-box;
            overflow: hidden;
            box-shadow: 0 10px 24px rgba(45, 28, 15, 0.06);
        }

        .service-mobile-media {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: #f4eadc;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .service-mobile-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .service-mobile-media i {
            color: #8a6b4c;
            font-size: 20px;
        }

        .service-mobile-content {
            min-width: 0;
            text-align: left;
        }

        .service-mobile-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .service-mobile-top h3 {
            margin: 0;
            font-size: 13px;
            line-height: 1.25;
            color: #4a2f20;
            text-align: left;
        }

        .service-status {
            flex-shrink: 0;
            font-size: 10px;
            padding: 4px 8px;
            border-radius: 999px;
            background: rgba(229, 240, 227, 0.92);
            color: #4f6f49;
            border: 1px solid rgba(88, 120, 89, 0.16);
            white-space: nowrap;
        }

        .service-status.status-inactive {
            background: rgba(248, 243, 238, 0.9);
            color: #7a6457;
            border-color: rgba(163, 134, 110, 0.14);
        }

        .service-mobile-description {
            margin: 5px 0 8px;
            font-size: 11px;
            line-height: 1.35;
            color: #6b4a35;
            text-align: left;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .service-mobile-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            justify-content: flex-start;
            flex-wrap: wrap;
        }

        .service-mobile-actions a,
        .service-mobile-actions button {
            width: auto;
            min-width: 70px;
            height: 28px;
            padding: 0 9px;
            font-size: 11px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            white-space: nowrap;
            border: 1px solid transparent;
            text-decoration: none;
        }

        .service-mobile-actions a.btn-edit {
            background: rgba(245, 238, 226, 0.96);
            color: #5f4931;
            border-color: rgba(184, 146, 104, 0.18);
        }

        .service-mobile-actions a.btn-edit:hover {
            background: rgba(245, 238, 226, 1);
        }

        .service-mobile-actions button.btn-delete {
            background: rgba(255, 250, 248, 0.96);
            color: #7b3f41;
            border-color: rgba(145, 74, 74, 0.16);
        }

        .service-mobile-actions button.btn-delete:hover {
            background: rgba(255, 250, 248, 1);
        }

        .service-mobile-actions a.btn-edit i,
        .service-mobile-actions button.btn-delete i {
            color: #6e553f;
            margin-right: 4px;
        }
    }

    @media (max-width: 640px) {
        .services-container {
            padding: 16px 10px;
        }

        .services-header h1 {
            font-size: 20px;
        }

        .tab-button {
            font-size: 11px;
        }

        .service-mobile-card {
            padding: 12px;
            grid-template-columns: 46px 1fr;
        }

        .service-mobile-media {
            width: 46px;
            height: 46px;
        }

        .service-mobile-top h3 {
            font-size: 12px;
        }

        .service-mobile-description {
            font-size: 10px;
        }

        .service-mobile-actions a,
        .service-mobile-actions button {
            min-width: 64px;
            height: 28px;
            padding: 0 8px;
            font-size: 10px;
        }
    }

    .services-table th,
    .services-table td {
        font-size: 13px;
    }

    /* ========== RESPONSIVE EXTRA SMALL ========== */
    @media (max-width: 400px) {
        .services-container {
            padding: 12px 8px;
        }

        .services-header h1 {
            font-size: 20px;
        }

        .services-tabs {
            gap: 12px;
        }

        .tab-button {
            font-size: 11px;
        }

        .services-table tr {
            padding: 9px !important;
        }

        .services-table tr .table-col-title {
            font-size: 13px !important;
            padding: 0 0 5px 0 !important;
        }

        .services-table tr .table-col-description {
            font-size: 12px !important;
            padding: 0 0 7px 0 !important;
        }

        .services-table tr .table-col-description span {
            -webkit-line-clamp: 2 !important;
        }

        .services-table tr .table-col-image img,
        .services-table tr .table-col-image-placeholder {
            width: 36px !important;
            height: 36px !important;
        }

        .services-table tr .table-col-image {
            margin-right: 6px !important;
            margin-bottom: 7px !important;
        }

        .services-table tr .table-col-actions {
            padding: 7px 0 0 0 !important;
            margin-top: 7px !important;
        }

        .services-table tr .actions {
            gap: 6px !important;
        }

        .services-table tr .btn-edit,
        .services-table tr .btn-delete {
            padding: 0 6px !important;
            font-size: 11px !important;
            height: 31px !important;
        }

        .btn-add-service {
            font-size: 10px !important;
            padding: 8px 10px !important;
        }
    }
</style>

<div class="services-container">
    <!-- PAGE HEADER -->
    <div class="services-header">
        <h1>Servicii</h1>
        <div class="services-header-right">
            <!-- Optional: admin card or stats here -->
        </div>
    </div>

    <!-- TAB NAVIGATION -->
    <div class="services-tabs-wrapper">
        <div class="services-tabs">
            <button class="tab-button active" onclick="showTab(event, 'direct')">Servicii directe</button>
            <button class="tab-button" onclick="showTab(event, 'third_party')">Servicii prin contractori</button>
        </div>
    </div>

    <!-- DIRECT SERVICES SECTION -->
    <div id="direct" class="services-section active">
        <div class="section-header">
            <h2>Servicii oferite direct</h2>
            <a href="{{ route('admin.services.create', ['type' => 'direct']) }}" class="btn-add-service">Adaugă serviciu</a>
        </div>

        @if($directServices->count())
            <div class="services-table-wrapper">
                <table class="services-table">
                    <thead>
                        <tr>
                            <th>Titlu</th>
                            <th>Descriere</th>
                            <th>Imagine</th>
                            <th>Status</th>
                            <th>Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($directServices as $service)
                            <tr>
                                <td class="table-col-title" data-label="Titlu">{{ $service->title }}</td>
                                <td class="table-col-description" data-label="Descriere">
                                    <span>{{ $service->description }}</span>
                                </td>
                                <td class="table-col-image" data-label="Imagine">
                                    @if($service->image_path)
                                        <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}">
                                    @else
                                        <div class="table-col-image-placeholder">—</div>
                                    @endif
                                </td>
                                <td class="table-col-status" data-label="Status">
                                    @if($service->status)
                                        <span class="badge badge-success">Activ</span>
                                    @else
                                        <span class="badge badge-danger">Inactiv</span>
                                    @endif
                                </td>
                                <td class="table-col-actions" data-label="Acțiuni">
                                    <div class="actions">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn-edit">Editează</a>
                                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" onclick="return confirm('Ești sigur că vrei să ștergi acest serviciu?')">Șterge</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="services-mobile-list">
                @foreach($directServices as $service)
                    <div class="service-mobile-card">
                        <div class="service-mobile-media">
                            @if($service->image_path)
                                <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}">
                            @else
                                <i class="fas fa-concierge-bell"></i>
                            @endif
                        </div>
                        <div class="service-mobile-content">
                            <div class="service-mobile-top">
                                <h3>{{ $service->title }}</h3>
                                @if($service->status)
                                    <span class="service-status">Activ</span>
                                @else
                                    <span class="service-status status-inactive">Inactiv</span>
                                @endif
                            </div>
                            <p class="service-mobile-description">{{ Str::limit($service->description, 100) }}</p>
                            <div class="service-mobile-actions">
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn-edit"><i class="fas fa-edit"></i>Editează</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Ești sigur că vrei să ștergi acest serviciu?')"><i class="fas fa-trash-alt"></i>Șterge</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($directServices->hasPages())
                <div class="pagination-wrapper">
                    {{ $directServices->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <p>Nu sunt servicii directe adăugate încă.</p>
            </div>
        @endif
    </div>

    <!-- THIRD-PARTY SERVICES SECTION -->
    <div id="third_party" class="services-section">
        <div class="section-header">
            <h2>Servicii prin contractori terți</h2>
            <a href="{{ route('admin.services.create', ['type' => 'third_party']) }}" class="btn-add-service">Adaugă serviciu</a>
        </div>

        @if($thirdPartyServices->count())
            <div class="services-table-wrapper">
                <table class="services-table">
                    <thead>
                        <tr>
                            <th>Titlu</th>
                            <th>Descriere</th>
                            <th>Imagine</th>
                            <th>Status</th>
                            <th>Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($thirdPartyServices as $service)
                            <tr>
                                <td class="table-col-title" data-label="Titlu">{{ $service->title }}</td>
                                <td class="table-col-description" data-label="Descriere">
                                    <span>{{ $service->description }}</span>
                                </td>
                                <td class="table-col-image" data-label="Imagine">
                                    @if($service->image_path)
                                        <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}">
                                    @else
                                        <div class="table-col-image-placeholder">—</div>
                                    @endif
                                </td>
                                <td class="table-col-status" data-label="Status">
                                    @if($service->status)
                                        <span class="badge badge-success">Activ</span>
                                    @else
                                        <span class="badge badge-danger">Inactiv</span>
                                    @endif
                                </td>
                                <td class="table-col-actions" data-label="Acțiuni">
                                    <div class="actions">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn-edit">Editează</a>
                                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" onclick="return confirm('Ești sigur că vrei să ștergi acest serviciu?')">Șterge</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="services-mobile-list">
                @foreach($thirdPartyServices as $service)
                    <div class="service-mobile-card">
                        <div class="service-mobile-media">
                            @if($service->image_path)
                                <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}">
                            @else
                                <i class="fas fa-concierge-bell"></i>
                            @endif
                        </div>
                        <div class="service-mobile-content">
                            <div class="service-mobile-top">
                                <h3>{{ $service->title }}</h3>
                                @if($service->status)
                                    <span class="service-status">Activ</span>
                                @else
                                    <span class="service-status status-inactive">Inactiv</span>
                                @endif
                            </div>
                            <p class="service-mobile-description">{{ Str::limit($service->description, 100) }}</p>
                            <div class="service-mobile-actions">
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn-edit"><i class="fas fa-edit"></i>Editează</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Ești sigur că vrei să ștergi acest serviciu?')"><i class="fas fa-trash-alt"></i>Șterge</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($thirdPartyServices->hasPages())
                <div class="pagination-wrapper">
                    {{ $thirdPartyServices->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <p>Nu sunt servicii prin contractori terți adăugate încă.</p>
            </div>
        @endif
    </div>
</div>

<script>
    function showTab(event, tabName) {
        event.preventDefault();

        // Hide all sections
        document.querySelectorAll('.services-section').forEach(section => {
            section.classList.remove('active');
        });

        // Remove active class from all buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('active');
        });

        // Show selected section
        document.getElementById(tabName).classList.add('active');

        // Mark button as active
        event.target.classList.add('active');
    }
</script>

@endsection

