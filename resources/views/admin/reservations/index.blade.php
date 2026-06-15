@extends('admin.layout')

@section('page-title', 'Rezervări')

@section('content')
<style>
    .reservations-panel {
        background: #fef7ef;
        padding: 32px;
        border-radius: 24px;
        border: 1px solid #eadcd0;
        box-shadow: 0 22px 42px rgba(88, 61, 40, 0.08);
    }

    .reservations-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .reservations-header-left {
        max-width: 64%;
    }

    .reservations-header-left h2 {
        font-size: 32px;
        margin: 0;
        color: #3d2d24;
        letter-spacing: -0.04em;
        line-height: 1.05;
    }

    .reservations-header-left p {
        margin: 12px 0 0;
        color: #6e5645;
        max-width: 680px;
        font-size: 15px;
        line-height: 1.75;
    }

    .search-block {
        width: min(100%, 420px);
        background: #fff;
        border: 1px solid #e8dacc;
        border-radius: 999px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: inset 0 1px 8px rgba(0, 0, 0, 0.04);
        min-width: 300px;
    }

    .search-block input {
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        color: #3d2e24;
        font-size: 14px;
    }

    .search-block input::placeholder {
        color: #a89178;
    }

    .search-block .search-icon {
        font-size: 14px;
        color: #8c7159;
    }

    .header-top {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 6px;
    }

    .header-right {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .section-badge {
        font-size: 12px;
        color: #7a604c;
        background: linear-gradient(180deg,#fffaf1,#f5e9d6);
        border: 1px solid rgba(226,205,185,0.6);
        padding: 6px 10px;
        border-radius: 999px;
        font-weight:700;
        letter-spacing:0.06em;
    }

    .total-count {
        font-size: 13px;
        color: #5a4030;
        background: linear-gradient(180deg,#fffef7,#fbf0df);
        padding: 6px 10px;
        border-radius: 10px;
        border: 1px solid rgba(230,214,196,0.5);
        font-weight:600;
    }

    .header-right { display:flex; align-items:center; gap:12px }

    .header-card {
        background: linear-gradient(180deg,#fffefb,#fbf4ea);
        border: 1px solid rgba(234,220,208,0.6);
        padding: 18px;
        border-radius: 14px;
        box-shadow: 0 10px 22px rgba(86,62,43,0.04);
        width: 100%;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .reservations-table-wrapper {
        overflow-x: hidden;
        padding-top: 6px;
    }

    .reservations-content {
        background: #ffffff;
        border: 1px solid rgba(234,220,208,0.6);
        border-radius: 14px;
        padding: 14px;
        box-shadow: 0 18px 40px rgba(86,62,43,0.05);
    }

    .reservations-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 14px;
        min-width: 760px;
        table-layout: fixed;
    }

    .reservations-table thead th {
        color: #503d31;
        font-weight: 700;
        font-size: 12px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 18px 14px 10px;
        text-align: left;
        border-bottom: 1px solid rgba(226, 206, 189, 0.9);
        background: linear-gradient(180deg,#fffaf6,#f7efe3);
    }

    /* column proportions for balanced layout */
    .reservations-table thead th:nth-child(1){ width:25%; }
    .reservations-table thead th:nth-child(2){ width:20%; }
    .reservations-table thead th:nth-child(3){ width:12%; }
    .reservations-table thead th:nth-child(4){ width:15%; }
    .reservations-table thead th:nth-child(5){ width:10%; }
    .reservations-table thead th:nth-child(6){ width:7%; }
    .reservations-table thead th:nth-child(7){ width:6%; }
    .reservations-table thead th:nth-child(8){ width:5%; }

    /* prevent email/phone from wrapping badly */
    .with-icon small{ max-width:260px; display:inline-block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }

    /* center date/guests/status visually and align actions right */
    .reservations-table thead th:nth-child(5),
    .reservations-table thead th:nth-child(6),
    .reservations-table thead th:nth-child(7) { text-align:center }
    .reservations-table thead th:nth-child(8) { text-align:right }

    .reservations-table tbody td:nth-child(5),
    .reservations-table tbody td:nth-child(6),
    .reservations-table tbody td:nth-child(7) { text-align:center; vertical-align:middle }
    .reservations-table tbody td:nth-child(8) { text-align:right; vertical-align:middle }

    /* align event type slightly to the left */
    .reservations-table tbody td:nth-child(4) { text-align:left; padding-left:8px }

    /* separate the final columns */
    .reservations-table tbody td:nth-child(6) { padding-right:14px }
    .reservations-table tbody td:nth-child(7) { padding-left:6px; padding-right:8px }
    .reservations-table tbody td:nth-child(8) { padding-left:12px }

    .action-buttons{ justify-content:flex-end }

    .reservations-table tbody tr {
        background: #fff;
        border: 1px solid #e6dacd;
        border-radius: 20px;
        box-shadow: 0 10px 22px rgba(89, 58, 33, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .reservations-table tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(91, 59, 36, 0.1);
    }

    .reservations-table tbody td {
        padding: 18px 16px;
        vertical-align: middle;
        color: #4d3a2e;
        font-size: 14px;
        line-height: 1.6;
        white-space: normal;
        word-break: break-word;
    }

    .reservations-table tbody td strong {
        color: #3d2c22;
        font-size: 15px;
        display: block;
    }

    .reservations-table tbody td small {
        color: #796354;
        display: block;
        margin-top: 4px;
    }

    .status-select {
        width: 100%;
        max-width: 220px;
        border-radius: 999px;
        border: none;
        background: transparent;
        color: #4d3a2d;
        padding: 11px 16px;
        font-size: 13px;
        font-weight: 600;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        box-shadow: inset 0 1px 1px rgba(0,0,0,0.03);
    }

    .status-select:focus {
        box-shadow: 0 0 0 4px rgba(241, 226, 206, 0.35);
    }

    /* Styled badge look depending on current status */
    .status-select[data-current-status="nouă"] {
        background: linear-gradient(180deg,#fff7ea,#f3e6d1);
        color: #5a4030;
        padding: 8px 12px;
        border-radius: 999px;
        box-shadow: 0 6px 12px rgba(90,58,33,0.06);
        border: 1px solid rgba(213,188,160,0.6);
        font-weight:700;
    }

    .status-select[data-current-status="confirmată"] {
        background: linear-gradient(180deg,#f3f6f1,#e9efe7);
        color: #3f593f;
        padding: 8px 12px;
        border-radius: 999px;
        border: 1px solid rgba(180,200,178,0.5);
        font-weight:700;
    }

    .status-select[data-current-status="în așteptare"] {
        background: linear-gradient(180deg,#fffaf1,#f6ead6);
        color: #6b513d;
        padding: 8px 12px;
        border-radius: 999px;
        border: 1px solid rgba(210,189,159,0.5);
        font-weight:700;
    }

    .status-select[data-current-status="finalizată"] {
        background: linear-gradient(180deg,#fbf9f6,#eef3ea);
        color: #4a5b46;
        padding: 8px 12px;
        border-radius: 999px;
        border: 1px solid rgba(200,213,195,0.5);
        font-weight:700;
    }

    .status-select[data-current-status="anulată"],
    .status-select[data-current-status="respinsă"] {
        background: linear-gradient(180deg,#fff7f1,#f6e7df);
        color: #6a4f45;
        padding: 8px 12px;
        border-radius: 999px;
        border: 1px solid rgba(214,187,170,0.5);
        font-weight:700;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: flex-end;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: 1px solid #d4c3b2;
        background: #fff;
        color: #4d3a2d;
        border-radius: 10px;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.18s ease;
        flex-shrink: 0;
    }

    .action-btn i {
        width: 14px;
        height: 14px;
        line-height: 14px;
        text-align: center;
        font-size: 14px;
        color: #5a4436;
    }

    .action-btn.delete {
        border-color: #d6c4b8;
    }

    .action-btn.delete i {
        color: #6b574d;
    }

    .action-btn:hover {
        border-color: #b79f83;
        background: #f6ede4;
        color: #3d2c22;
    }

    .action-buttons .action-btn + .action-btn {
        margin-left: 8px;
    }

    .action-buttons form {
        margin: 0;
    }

    .name-cell { display:flex; gap:12px; align-items:center; }
    .client-initial.small { width:36px; height:36px; font-size:14px; border-radius:999px; display:flex; align-items:center; justify-content:center; background:linear-gradient(180deg,#f7efe2,#efe0c9); color:#6b4f3a; font-weight:700 }
    .name-info strong{ display:block; font-size:14px; color:#3b2a20; max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis }
    .muted{ color:#796354; font-size:12px }
    .with-icon { display:flex; gap:8px; align-items:center; color:#6c5746 }
    .with-icon i{ color:#a88d6f; width:16px; text-align:center }

    /* reduce whitespace inside table cells */
    .reservations-table tbody td { padding: 12px 14px; }

    /* make headers subtler */
    .reservations-table thead th { padding: 12px 14px; }

    /* subtle row separators */
    .reservations-table tbody tr + tr { margin-top: 10px; }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }

    .pagination-wrapper .pagination {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination .page-item .page-link {
        border-radius: 999px;
        border: 1px solid #e3d3c3;
        color: #4d3a2d;
        background: #fff;
        padding: 8px 12px;
        min-width: 42px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(90, 57, 33, 0.05);
    }

    .pagination .page-item.active .page-link {
        background: #3d2c22;
        color: #fff;
        border-color: #3d2c22;
    }

    .pagination .page-item.disabled .page-link {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .empty-message {
        padding: 80px 20px;
        text-align: center;
        color: #7a6857;
    }

    .empty-message i {
        font-size: 42px;
        display: block;
        margin-bottom: 18px;
        color: #a18870;
    }

    /* Mobile card styles */
    .mobile-row { display: none; }
    .reservation-card {
        width: 100%;
        max-width: 100%;
        background: #fff;
        border: 1px solid rgba(230,214,196,0.6);
        border-radius: 18px;
        padding: 14px 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        box-shadow: 0 10px 22px rgba(89,58,36,0.08);
        box-sizing: border-box;
    }

    .reservation-card .card-top {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: nowrap;
    }

    .client-name {
        display: flex;
        gap: 12px;
        align-items: center;
        flex: 1 1 100%;
        min-width: 0;
    }

    .client-initial {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg,#fffaf5,#f1e6d6);
        color: #6b513d;
        font-weight: 700;
        font-size: 16px;
        flex-shrink: 0;
    }

    .client-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .client-info strong {
        font-size: 15px;
        line-height: 1.3;
        color: #3b2a20;
        font-weight: 700;
        display: block;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .reservation-card .meta.small {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        color: #7b6b5d;
        font-size: 12px;
        line-height: 1.4;
        min-width: 0;
    }

    .reservation-card .meta.small .contact {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        white-space: nowrap;
    }

    .reservation-card .meta.small .contact small {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #7b6b5d;
        font-size: 12px;
    }

    .card-details {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

    .info-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        min-width: 0;
        max-width: 100%;
    }

    .event-type {
        color: #6b513d;
        font-weight: 600;
        font-size: 13px;
        line-height: 1.4;
        padding: 6px 10px;
        border-radius: 14px;
        background: rgba(245,236,224,0.6);
        border: 1px solid rgba(226,206,189,0.7);
        white-space: nowrap;
        flex-shrink: 0;
        max-width: 100%;
    }

    .card-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 0;
        margin-top: 0;
    }

    .card-footer .status-button {
        margin-right: auto;
        white-space: nowrap;
    }

    .card-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        align-items: center;
        margin-left: 0;
    }

    .reservation-card .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .reservation-card {
        padding: 14px 14px 12px;
        gap: 10px;
    }

    .card-top {
        gap: 10px;
    }

    .card-meta {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
    }

    .card-meta span {
        white-space: nowrap;
    }

    .card-footer {
        display: flex;
    }

    .status-button {
        display: none;
        border: 1px solid #c8ab83;
        background: #fff7ed;
        color: #4a382b;
        border-radius: 999px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        justify-content: center;
        min-width: 110px;
        transition: background 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
        white-space: nowrap;
    }

    .status-button:hover {
        background: #f7ede4;
    }

    .status-dropdown {
        position: fixed;
        z-index: 1200;
        min-width: 180px;
        max-width: min(220px, calc(100vw - 32px));
        background: #fff9f0;
        border: 1px solid rgba(205,173,132,0.85);
        border-radius: 18px;
        box-shadow: 0 16px 28px rgba(82,57,36,0.14);
        padding: 6px 0;
        max-height: calc(100vh - 24px);
        overflow-y: auto;
        display: none;
    }

    .status-dropdown.active {
        display: block;
    }

    .status-dropdown .status-option {
        width: 100%;
        padding: 10px 16px;
        background: transparent;
        border: none;
        text-align: left;
        color: #4a382b;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.16s ease;
    }

    .status-dropdown .status-option:hover,
    .status-dropdown .status-option.active {
        background: rgba(245,227,209,0.80);
    }

    .card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-end;
        align-items: center;
        margin-left: 0;
    }

    .reservation-card .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .reservation-card {
        padding: 14px 14px 12px;
        gap: 10px;
    }

    .card-top {
        gap: 10px;
    }

    .card-meta {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
    }

    .card-meta span {
        white-space: nowrap;
    }

    .card-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    @media (max-width: 900px) {
        .reservations-table {
            display: block;
            width: 100%;
            min-width: 0 !important;
            table-layout: auto;
            border: none;
        }

        .reservations-table-wrapper {
            width: 100%;
            overflow: visible;
        }

        .reservations-table thead,
        .table-row {
            display: none;
        }

        .reservations-table tbody {
            display: block;
            width: 100%;
        }

        .mobile-row {
            display: block;
        }

        .mobile-row td {
            display: block;
            width: 100%;
            padding: 0;
            background: transparent;
            border: none;
        }

        .reservation-card {
            width: 100%;
            position: relative;
        }

        .status-button {
            display: inline-flex;
        }

        .status-select.mobile-hidden {
            display: none !important;
        }

        .header-card {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .header-right {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .header-right .total-count {
            margin-left: auto;
        }

        .reservations-header {
            align-items: stretch;
            width: 100%;
        }

        .reservations-header-left {
            max-width: 100%;
        }

        .reservations-header-left h2 {
            font-size: 28px;
        }

        .reservations-header-left p {
            font-size: 14px;
            max-width: 100%;
        }

        .header-right {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .header-right .total-count {
            margin: 0;
            align-self: flex-start;
            width: fit-content;
            padding: 8px 12px;
            background: linear-gradient(180deg,#fffaf7,#f7efe6);
            border: 1px solid rgba(226,206,189,0.7);
            border-radius: 12px;
            font-size: 13px;
        }

        .search-block {
            width: 100%;
            min-width: 0;
        }

        .search-block input {
            min-width: 0;
        }

        .reservations-content {
            padding: 14px 10px 10px;
        }
    }

    @media (max-width: 760px) {
        .header-card {
            padding: 16px 14px;
        }

        .card-top {
            gap: 12px;
        }

        .card-top .card-meta {
            justify-content: flex-start;
        }

        .card-body {
            gap: 12px;
        }

        .status-and-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .card-actions {
            justify-content: flex-start;
            width: 100%;
        }
    }
</style>

<div class="reservations-panel">
    <div class="header-card">
        <div class="reservations-header">
        <div class="reservations-header-left">
            <div class="header-top">
                <span class="section-badge">CERERI DE REZERVARE</span>
            </div>
            <h2>Gestionare Rezervări</h2>
            <p>Gestionați rezervările într-o interfață elegantă și profesională, cu acces rapid la căutare și actualizări de status.</p>
        </div>

        <div class="header-right">
            <div class="total-count">Total: {{ method_exists($reservations, 'total') ? $reservations->total() : $reservations->count() }}</div>
            <form action="{{ route('admin.reservations.index') }}" method="GET" class="search-block">
                <span class="search-icon"><i class="fas fa-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Caută nume, email, telefon sau tip eveniment" autocomplete="off" />
                <input type="hidden" id="reservationsCsrfToken" value="{{ csrf_token() }}">
            </form>
        </div>
        </div>
    </div>

    @if($reservations->count())
        <div class="reservations-content">
            <div class="reservations-table-wrapper">
            <table class="reservations-table">
                <colgroup>
                    <col style="width:26%">
                    <col style="width:20%">
                    <col style="width:12%">
                    <col style="width:14%">
                    <col style="width:8%">
                    <col style="width:6%">
                    <col style="width:7%">
                    <col style="width:7%">
                </colgroup>
                <thead>
                    <tr>
                        <th>Nume</th>
                        <th>Email</th>
                        <th>Telefon</th>
                        <th>Tip eveniment</th>
                        <th>Dată</th>
                        <th>Persoane</th>
                        <th>Status</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        @php
                            $rawStatus = strtolower(trim($reservation->status ?? 'nouă'));
                            $statusMap = [
                                'new' => 'nouă',
                                'nouă' => 'nouă',
                                'confirmed' => 'confirmată',
                                'confirmată' => 'confirmată',
                                'pending' => 'în așteptare',
                                'în așteptare' => 'în așteptare',
                                'finalized' => 'finalizată',
                                'finalizată' => 'finalizată',
                                'anulata' => 'anulată',
                                'anulată' => 'anulată',
                                'respinsa' => 'respinsă',
                                'respinsă' => 'respinsă',
                                'contacted' => 'contactat',
                                'contactat' => 'contactat',
                            ];
                            $normalizedStatus = $statusMap[$rawStatus] ?? $rawStatus;
                        @endphp
                        <tr class="table-row">
                            <td data-label="Nume">
                                <div class="name-cell">
                                    <div class="client-initial small">{{ strtoupper(substr($reservation->name ?? 'N',0,1)) }}</div>
                                    <div class="name-info">
                                        <strong title="{{ $reservation->name ?? '' }}">{{ $reservation->name ?: 'N/A' }}</strong>
                                        <div class="small meta muted">Rezervare pentru {{ $reservation->eventType?->name ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Email">
                                <div class="with-icon"><i class="fas fa-envelope"></i><small>{{ $reservation->email ?: 'N/A' }}</small></div>
                            </td>
                            <td data-label="Telefon">
                                <div class="with-icon"><i class="fas fa-phone"></i><small>{{ $reservation->phone ?: 'N/A' }}</small></div>
                            </td>
                            <td data-label="Tip eveniment">
                                <div class="muted">{{ $reservation->eventType?->name ?? 'N/A' }}</div>
                            </td>
                            <td data-label="Dată">
                                <span class="date-badge">{{ $reservation->date ? date('d.m.Y', strtotime($reservation->date)) : 'N/A' }}</span>
                            </td>
                            <td data-label="Persoane">
                                <span class="guests-badge">{{ $reservation->guests ?? 'N/A' }}</span>
                            </td>
                            <td data-label="Status">
                                <select aria-label="Schimbă status rezervare" class="status-select" data-status-url="{{ route('admin.reservations.status', $reservation) }}" data-current-status="{{ $normalizedStatus }}">
                                    <option value="nouă" {{ $normalizedStatus === 'nouă' ? 'selected' : '' }}>Nouă</option>
                                    <option value="confirmată" {{ $normalizedStatus === 'confirmată' ? 'selected' : '' }}>Confirmată</option>
                                    <option value="în așteptare" {{ $normalizedStatus === 'în așteptare' ? 'selected' : '' }}>În așteptare</option>
                                    <option value="finalizată" {{ $normalizedStatus === 'finalizată' ? 'selected' : '' }}>Finalizată</option>
                                    <option value="anulată" {{ $normalizedStatus === 'anulată' ? 'selected' : '' }}>Anulată</option>
                                    <option value="respinsă" {{ $normalizedStatus === 'respinsă' ? 'selected' : '' }}>Respinsă</option>
                                </select>
                            </td>
                            <td data-label="Acțiuni">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.reservations.edit', $reservation) }}" class="action-btn icon" title="Editează rezervarea">
                                        <i class="fas fa-edit" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" style="display: inline-flex;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete icon" onclick="return confirm('Ești sigur că vrei să ștergi această rezervare?')" title="Șterge rezervarea">
                                            <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Mobile card view for small screens (keeps functionality) --}}
                        <tr class="mobile-row">
                            <td colspan="8">
                                <div class="reservation-card">
                                    <div class="card-top">
                                        <div class="client-name">
                                            <div class="client-initial">{{ strtoupper(substr($reservation->name ?? 'N',0,1)) }}</div>
                                            <div class="client-info">
                                                <strong>{{ $reservation->name ?: 'N/A' }}</strong>
                                                <div class="meta small">
                                                    <span class="contact"><i class="fas fa-envelope"></i><small>{{ $reservation->email ?: 'N/A' }}</small></span>
                                                    <span class="contact"><i class="fas fa-phone"></i><small>{{ $reservation->phone ?: 'N/A' }}</small></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-details">
                                        <div class="info-badges">
                                            <span class="date-badge">{{ $reservation->date ? date('d.m.Y', strtotime($reservation->date)) : 'N/A' }}</span>
                                            <span class="guests-badge">{{ $reservation->guests ?? 'N/A' }} pers.</span>
                                        </div>
                                        <div class="event-type">{{ $reservation->eventType?->name ?? 'N/A' }}</div>
                                    </div>

                                    <div class="card-footer">
                                        <button type="button" class="status-button" data-status-url="{{ route('admin.reservations.status', $reservation) }}" data-current-status="{{ $normalizedStatus }}">
                                            {{ ucfirst($normalizedStatus) }}
                                        </button>
                                        <div class="card-actions">
                                            <a href="{{ route('admin.reservations.edit', $reservation) }}" class="action-btn icon" title="Editează rezervarea">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" style="display:inline-flex;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete icon" onclick="return confirm('Ești sigur că vrei să ștergi această rezervare?')" title="Șterge rezervarea">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <select class="status-select mobile-hidden" data-status-url="{{ route('admin.reservations.status', $reservation) }}" data-current-status="{{ $normalizedStatus }}">
                                            <option value="nouă" {{ $normalizedStatus === 'nouă' ? 'selected' : '' }}>Nouă</option>
                                            <option value="confirmată" {{ $normalizedStatus === 'confirmată' ? 'selected' : '' }}>Confirmată</option>
                                            <option value="în așteptare" {{ $normalizedStatus === 'în așteptare' ? 'selected' : '' }}>În așteptare</option>
                                            <option value="finalizată" {{ $normalizedStatus === 'finalizată' ? 'selected' : '' }}>Finalizată</option>
                                            <option value="anulată" {{ $normalizedStatus === 'anulată' ? 'selected' : '' }}>Anulată</option>
                                            <option value="respinsă" {{ $normalizedStatus === 'respinsă' ? 'selected' : '' }}>Respinsă</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>

            <div class="pagination-wrapper">
            <div class="pagination">
                {{ $reservations->links() }}
            </div>
            </div>
        </div>
    @else
        <div class="empty-message">
            <i class="fas fa-inbox"></i>
            <p>Nu sunt rezervări</p>
        </div>
    @endif
</div>

<div class="status-dropdown" id="reservationStatusDropdown" role="menu" aria-hidden="true">
    <button type="button" class="status-option" data-status="nouă">Nouă</button>
    <button type="button" class="status-option" data-status="confirmată">Confirmată</button>
    <button type="button" class="status-option" data-status="în așteptare">În așteptare</button>
    <button type="button" class="status-option" data-status="finalizată">Finalizată</button>
    <button type="button" class="status-option" data-status="anulată">Anulată</button>
    <button type="button" class="status-option" data-status="respinsă">Respinsă</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrfToken = document.getElementById('reservationsCsrfToken')?.value || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const statusSelectors = Array.from(document.querySelectorAll('.status-select'));
        const statusButtons = Array.from(document.querySelectorAll('.status-button'));
        const statusDropdown = document.getElementById('reservationStatusDropdown');
        const statusOptions = Array.from(document.querySelectorAll('.status-option'));
        let activeStatusButton = null;

        const statusLabels = {
            'nouă': 'Nouă',
            'confirmată': 'Confirmată',
            'în așteptare': 'În așteptare',
            'finalizată': 'Finalizată',
            'anulată': 'Anulată',
            'respinsă': 'Respinsă',
        };

        function updateDropdownSelection(currentStatus) {
            statusOptions.forEach(function (option) {
                option.classList.toggle('active', option.dataset.status === currentStatus);
            });
        }

        function positionDropdown(button) {
            const rect = button.getBoundingClientRect();
            statusDropdown.style.visibility = 'hidden';
            statusDropdown.style.display = 'block';
            statusDropdown.classList.add('active');

            const dropdownRect = statusDropdown.getBoundingClientRect();
            const windowWidth = window.innerWidth;
            const windowHeight = window.innerHeight;

            let left = rect.left;
            let top = rect.bottom + 8;

            if (left + dropdownRect.width + 12 > windowWidth) {
                left = Math.max(12, windowWidth - dropdownRect.width - 12);
            }

            if (top + dropdownRect.height + 12 > windowHeight) {
                top = rect.top - dropdownRect.height - 8;
            }

            if (top < 12) {
                top = 12;
            }

            if (left < 12) {
                left = 12;
            }

            statusDropdown.style.left = `${left}px`;
            statusDropdown.style.top = `${top}px`;
            statusDropdown.style.visibility = 'visible';
        }

        function setStatusText(url, status) {
            const label = statusLabels[status] || status;
            document.querySelectorAll(`.status-button[data-status-url="${url}"]`).forEach(function (button) {
                button.dataset.currentStatus = status;
                button.textContent = label;
            });
            document.querySelectorAll(`.status-select[data-status-url="${url}"]`).forEach(function (select) {
                select.dataset.currentStatus = status;
                select.value = status;
            });
        }

        async function updateStatus(url, status, sourceElement, previousValue) {
            sourceElement.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ status: status }),
                });

                if (!response.ok) {
                    throw new Error('Eroare la actualizare');
                }

                const data = await response.json();
                if (data.success) {
                    const updatedStatus = data.status || status;
                    setStatusText(url, updatedStatus);
                    return true;
                }

                throw new Error(data.message || 'Status invalid');
            } catch (error) {
                alert('Nu am putut actualiza statusul. Încearcă din nou.');
                if (sourceElement.tagName.toLowerCase() === 'select') {
                    sourceElement.value = previousValue;
                }
                return false;
            } finally {
                sourceElement.disabled = false;
            }
        }

        statusSelectors.forEach(function (select) {
            select.addEventListener('change', async function () {
                const url = this.dataset.statusUrl;
                const value = this.value;
                const previousValue = this.dataset.currentStatus;

                const success = await updateStatus(url, value, this, previousValue);
                if (!success) {
                    this.value = previousValue;
                }
            });
        });

        function openDropdown(button) {
            activeStatusButton = button;
            updateDropdownSelection(button.dataset.currentStatus || 'nouă');
            positionDropdown(button);
            statusDropdown.classList.add('active');
            statusDropdown.setAttribute('aria-hidden', 'false');
        }

        function closeDropdown() {
            statusDropdown.classList.remove('active');
            statusDropdown.style.display = 'none';
            statusDropdown.style.left = '';
            statusDropdown.style.top = '';
            statusDropdown.style.visibility = '';
            statusDropdown.setAttribute('aria-hidden', 'true');
            activeStatusButton = null;
        }

        statusButtons.forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.stopPropagation();
                if (statusDropdown.classList.contains('active') && activeStatusButton === this) {
                    closeDropdown();
                    return;
                }
                openDropdown(this);
            });
        });

        statusOptions.forEach(function (option) {
            option.addEventListener('click', async function (event) {
                event.stopPropagation();
                if (!activeStatusButton) {
                    return;
                }
                const status = this.dataset.status;
                const url = activeStatusButton.dataset.statusUrl;
                const previousValue = activeStatusButton.dataset.currentStatus;

                const success = await updateStatus(url, status, activeStatusButton, previousValue);
                if (success) {
                    closeDropdown();
                }
            });
        });

        document.addEventListener('click', function (event) {
            if (!statusDropdown.contains(event.target) && !event.target.closest('.status-button')) {
                closeDropdown();
            }
        });

        window.addEventListener('resize', function () {
            if (activeStatusButton && statusDropdown.classList.contains('active')) {
                positionDropdown(activeStatusButton);
            }
        });
    });
</script>
@endsection
