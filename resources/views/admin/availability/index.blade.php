@extends('admin.layout')

@section('page-title', 'Calendar Disponibilitate')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
        <div class="calendar-toolbar">
            <div>
                <div class="calendar-toolbar-label">Luna selectată</div>
                <div class="calendar-title">{{ $monthsRo[$month-1] }} {{ $year }}</div>
            </div>
            <div class="calendar-picker-row">
                <button id="prevMonth" type="button" class="calendar-nav-btn" title="Luna precedentă">←</button>
                <input
                    type="month"
                    id="calendar_month"
                    name="month"
                    class="calendar-month-picker"
                    value="{{ sprintf('%04d-%02d', $year, $month) }}"
                    aria-label="Selectează luna și anul"
                >
                <button id="nextMonth" type="button" class="calendar-nav-btn" title="Luna următoare">→</button>
            </div>
        </div>
    </div>

    <div class="availability-top">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">Zile disponibile</div>
                <div class="stat-value">{{ $availableCount }} / {{ $totalDays }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">În așteptare</div>
                <div class="stat-value">{{ $pendingCount }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Indisponibile</div>
                <div class="stat-value">{{ $unavailableCount }}</div>
            </div>
        </div>

        <div style="margin-left:auto; display:flex; gap:8px; align-items:center;">
            <button id="setMonthUnavailable" class="month-btn month-unavailable">Setează luna indisponibilă</button>
            <button id="setMonthPending" class="month-btn month-pending">Setează luna în așteptare</button>
            <button id="setMonthAvailable" class="month-btn month-available">Setează luna disponibilă</button>
        </div>
    </div>

    <div class="availability-wrapper">
        <div id="calendar"></div>
    </div>

    <!-- Modal -->
    <div id="dayModal" class="modal" style="display:none;">
        <div class="modal-content availability-modal card">
            <h3 id="modalTitle">Modifică data</h3>
            <form id="dayForm">
                <input type="hidden" name="date" id="modalDate">
                <div class="form-group">
                    <label for="status">Status</label>
                    <div class="status-select-wrapper">
                        <input type="hidden" name="status" id="modalStatus" value="available">
                        <button type="button" id="modalStatusToggle" class="status-dropdown-btn" aria-haspopup="listbox" aria-expanded="false">
                            <span class="status-dropdown-title">Disponibilă</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <ul class="status-dropdown-menu" id="modalStatusMenu" role="listbox">
                            <li role="option" class="status-dropdown-option status-available active" data-value="available">Disponibilă</li>
                            <li role="option" class="status-dropdown-option status-pending" data-value="pending">În așteptare</li>
                            <li role="option" class="status-dropdown-option status-unavailable" data-value="unavailable">Indisponibilă</li>
                        </ul>
                    </div>
                </div>
                <div class="form-group">
                    <label for="notes">Notiță (doar admin)</label>
                    <textarea name="notes" id="modalNotes" placeholder="Ex: Nuntă Ion"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" id="modalCancel" class="btn">Anulează</button>
                    <button type="submit" class="btn btn-primary">Salvează</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Container */
        .availability-wrapper { max-width: 1160px; margin: 10px auto 40px; padding: 6px; }
        /* FullCalendar container styling for luxury look */
        #calendar {
            background: #F7F5F2; /* ivory/light */
            border-radius: 14px;
            padding: 14px;
            box-shadow: 0 6px 20px rgba(16,12,8,0.06);
        }

        /* Top area */
        .availability-top { display:flex; gap:18px; align-items:center; margin:18px 0; }
        .stats { display:flex; gap:12px; }
        .stat-card { background: transparent; padding:10px 14px; border-radius:10px; border:1px solid rgba(141,122,102,0.08); }
        .stat-label { font-size:12px; color:#6b5a4a; }
        .stat-value { font-size:16px; font-weight:700; color:#3d2817; }

        .calendar-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            width: 100%;
            flex-wrap: wrap;
            padding: 6px 0;
        }

        .calendar-toolbar-label {
            font-size: 12px;
            color: #7d6f5f;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .calendar-title {
            font-size: 18px;
            font-weight: 700;
            color: #2f2118;
        }

        .calendar-picker-row {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .calendar-month-picker {
            height: 56px;
            min-width: 220px;
            border: 1px solid rgba(111, 81, 53, 0.22);
            border-radius: 16px;
            padding: 0 18px;
            font-size: 17px;
            font-weight: 600;
            color: #2f2118;
            background: #fffaf4;
        }

        .calendar-select {
            height: 52px;
            min-width: 160px;
            border: 1px solid rgba(111, 81, 53, 0.22);
            border-radius: 14px;
            background: #fffaf4;
            color: #2f2118;
            padding: 0 18px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.3);
        }

        .calendar-nav-btn {
            width: 56px;
            height: 56px;
            border: none;
            border-radius: 16px;
            background: #f0dfc6;
            color: #3a2419;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(66, 45, 28, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.22s ease, background 0.22s ease;
        }

        .calendar-nav-btn:hover {
            background: #e3c28d;
            transform: translateY(-1px);
        }

        .calendar-nav-btn:focus {
            outline: 3px solid rgba(200, 164, 109, 0.25);
            outline-offset: 2px;
        }

        .calendar-month-picker::-webkit-calendar-picker-indicator {
            filter: invert(0.25) sepia(0.4) saturate(1.5) hue-rotate(10deg);
        }

        .calendar-nav-btn {
            width: 50px;
            height: 50px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #f1e3cf 0%, #e7d3ab 100%);
            color: #3a2419;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(66, 45, 28, 0.08);
            transition: transform 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .calendar-nav-btn:hover {
            background: linear-gradient(135deg, #e3c28d 0%, #d8b174 100%);
            transform: translateY(-1px);
        }

        .calendar-nav-btn:focus {
            outline: 3px solid rgba(200, 164, 109, 0.25);
            outline-offset: 2px;
        }

        /* Month buttons (luxury style) */
        .month-btn {
            min-height: 44px;
            padding: 12px 18px;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.01em;
            border: none;
            cursor: pointer;
            transition: transform 0.28s ease, box-shadow 0.28s ease, background 0.28s ease;
            box-shadow: 0 14px 26px rgba(27, 18, 11, 0.10);
        }
        .month-available {
            background: linear-gradient(135deg, #edf7ec 0%, #c4d7b8 100%);
            color: #2a3427;
        }
        .month-available:hover { transform: translateY(-1px); box-shadow: 0 18px 28px rgba(27, 18, 11, 0.14); }
        .month-pending {
            background: linear-gradient(135deg, #fff7eb 0%, #ebd2a7 100%);
            color: #5f4a2f;
        }
        .month-pending:hover { transform: translateY(-1px); box-shadow: 0 18px 28px rgba(27, 18, 11, 0.14); }
        .month-unavailable {
            background: linear-gradient(135deg, #f8e8e7 0%, #d7b1ae 100%);
            color: #4d2424;
        }
        .month-unavailable:hover { transform: translateY(-1px); box-shadow: 0 18px 28px rgba(27, 18, 11, 0.14); }

        /* Nav arrows */
        .nav-arrow {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #f9f2e7 0%, #e0d0b8 100%);
            color: #3d2817;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 12px 22px rgba(27, 18, 11, 0.10);
            transition: transform 0.28s ease, box-shadow 0.28s ease, background 0.28s ease;
        }
        .nav-arrow:hover { transform: translateY(-1px); box-shadow: 0 16px 24px rgba(27, 18, 11, 0.14); }

        /* Modal basic styles */
        #dayModal {
            position: fixed;
            inset: 0;
            background: rgba(35, 24, 17, 0.45);
            backdrop-filter: none;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }

        #dayModal .modal-content {
            background: #fffaf4;
            border: 1px solid rgba(111, 81, 53, 0.22);
            border-radius: 24px;
            box-shadow: 0 28px 70px rgba(35, 24, 17, 0.28);
            padding: 34px 38px;
            max-width: min(560px, calc(100% - 32px));
            width: 100%;
            color: #2f2118;
            min-height: auto;
        }

        #dayModal h3 {
            color: #3a2419;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        #dayModal label {
            color: #4a2f20;
            font-weight: 700;
            margin-bottom: 8px;
            display: block;
            font-size: 15px;
        }

        #dayModal .form-group {
            margin-bottom: 18px;
        }

        #dayModal input[type="hidden"],
        #dayModal textarea,
        #dayModal input:not([type="hidden"]) {
            width: 100%;
            background: #ffffff;
            border: 1px solid rgba(111, 81, 53, 0.22);
            border-radius: 14px;
            padding: 14px 16px;
            color: #2f2118;
            font-size: 16px;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            box-sizing: border-box;
        }

        .status-select-wrapper {
            position: relative;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        .status-dropdown-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 14px;
            border: 1px solid rgba(111, 81, 53, 0.22);
            background: #ffffff;
            color: #2f2118;
            font-size: 16px;
            cursor: pointer;
            transition: box-shadow 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
            min-height: 48px;
            text-align: left;
            box-sizing: border-box;
        }

        .status-dropdown-btn:hover,
        .status-dropdown-btn:focus-visible {
            border-color: rgba(141, 122, 102, 0.35);
            box-shadow: 0 6px 16px rgba(87, 54, 26, 0.08);
            transform: translateY(-0.5px);
            outline: none;
        }

        .status-dropdown-menu {
            position: absolute;
            left: 0;
            top: calc(100% + 8px);
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            background: #fffaf4;
            border: 1px solid rgba(111, 81, 53, 0.18);
            border-radius: 18px;
            padding: 8px 0;
            box-shadow: 0 18px 40px rgba(35, 24, 17, 0.12);
            z-index: 20;
            list-style: none;
            margin: 0;
            display: none;
            min-width: 0;
        }

        .status-dropdown-menu.open {
            display: block;
        }

        .status-dropdown-option {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            width: 100%;
            padding: 10px 16px;
            font-size: 15px;
            color: #3d2817;
            cursor: pointer;
            background: transparent;
            border: none;
            text-align: left;
            box-sizing: border-box;
            white-space: nowrap;
        }

        .status-dropdown-option + .status-dropdown-option {
            margin-top: 4px;
        }

        .status-dropdown-option:hover,
        .status-dropdown-option.active {
            background: rgba(141, 122, 102, 0.08);
        }

        .status-dropdown-option::before {
            content: '';
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .status-dropdown-option.status-available::before { background: #4caf50; }
        .status-dropdown-option.status-pending::before { background: #ff9800; }
        .status-dropdown-option.status-unavailable::before { background: #f44336; }

        .status-dropdown-btn i {
            color: #3d2817;
        }

        #dayModal textarea:focus,
        #dayModal input:not([type="hidden"]):focus {
            border-color: #d8ad68;
            box-shadow: 0 0 0 3px rgba(216, 173, 104, 0.15);
        }

        #dayModal textarea {
            min-height: 120px;
            max-height: 140px;
            resize: vertical;
            padding: 14px 16px;
        }

        #dayModal .modal-actions,
        #dayModal form > div:last-child {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        #dayModal .btn {
            border-radius: 14px;
            min-width: 120px;
            height: 48px;
            padding: 0 20px;
            font-size: 15px;
            font-weight: 700;
        }

        #dayModal .btn-primary {
            background: #e3b96d;
            color: #3a2419;
            border: none;
        }

        /* Day badge styling (small rounded status) */
        .fc .day-badge { 
            display: block; 
            margin: 4px auto; 
            font-size: 10px; 
            padding: 6px 8px; 
            border-radius: 0; 
            text-align: center; 
            box-shadow: none; 
            font-weight: 600; 
            border: none !important;
            width: calc(100% - 12px);
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            box-sizing: border-box;
            background-color: transparent !important;
            color: #5a4a3a !important;
        }
        .fc .day-badge.status-available { 
            background-color: transparent !important; 
            color: #4caf50 !important;
            border: none !important;
        }
        .fc .day-badge.status-pending { 
            background-color: transparent !important; 
            color: #ff9800 !important;
            border: none !important;
        }
        .fc .day-badge.status-unavailable { 
            background-color: transparent !important; 
            color: #f44336 !important;
            border: none !important;
        }

        /* Color the day cell based on status */
        .fc-daygrid-day.has-status-available {
            background-color: rgba(76, 175, 80, 0.08) !important;
        }
        .fc-daygrid-day.has-status-pending {
            background-color: rgba(255, 152, 0, 0.08) !important;
        }
        .fc-daygrid-day.has-status-unavailable {
            background-color: rgba(244, 67, 54, 0.08) !important;
        }

        /* Remove ALL blue from FullCalendar events */
        .fc-daygrid-day-event { 
            overflow: visible !important;
            margin: 0 !important;
            padding: 0 !important;
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            pointer-events: none;
        }
        .fc-col-content { 
            padding: 2px 2px !important;
            overflow: visible !important;
        }
        .fc-event-main { 
            padding: 0 !important;
            background-color: transparent !important;
            border: none !important;
            color: inherit !important;
        }
        .fc-event-title {
            display: none !important;
        }
        .fc-event {
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            color: inherit !important;
        }
        .fc-event-bg {
            background-color: transparent !important;
        }
        .fc-event-border {
            border-color: transparent !important;
        }
        /* Override FullCalendar's blue theme defaults */
        .fc .fc-event.fc-daygrid-event {
            background-color: transparent !important;
            border: none !important;
        }
        .fc .fc-daygrid-event.fc-event-draggable {
            background-color: transparent !important;
            border: none !important;
        }
        /* Disable any blue focus/hover */
        .fc .fc-event:hover {
            background-color: transparent !important;
        }
        .fc .fc-event:focus {
            background-color: transparent !important;
            outline: none !important;
        }
        /* Force transparent on all event variants */
        .fc-theme-standard .fc-event,
        .fc-theme-standard .fc-daygrid-event,
        .fc-theme-standard .fc-daygrid-event.fc-daygrid-block-event,
        .fc-theme-standard .fc-daygrid-event.fc-daygrid-dotted-event {
            background-color: transparent !important;
            border-color: transparent !important;
            border: none !important;
        }
        /* Remove blue from event container */
        .fc-daygrid-day-frame {
            background-color: transparent !important;
        }
        /* Force full transparency on wrapper */
        .fc-daygrid-dot-event.fc-event-draggable {
            background-color: transparent !important;
        }
        .fc-daygrid-block-event.fc-event-draggable {
            background-color: transparent !important;
        }

        /* Ensure day number is prominent */
        .fc .fc-daygrid-day-number { font-weight:700; color:#3d2817; }

        /* Control padding in day cells */
        .fc-daygrid-day-frame {
            padding: 4px 2px !important;
        }

        /* Compact card look */
        .card { background: transparent; border: none; }

        /* Modal Styling - Compact and Square-shaped */
        #dayModal .availability-modal {
            width: 560px !important;
            max-width: calc(100vw - 40px) !important;
            min-height: auto !important;
            padding: 30px 34px !important;
            border-radius: 24px !important;
        }

        #dayModal .availability-modal h3 {
            font-size: 28px !important;
            margin-bottom: 22px !important;
        }

        #dayModal .availability-modal .form-group {
            margin-bottom: 18px !important;
        }

        #dayModal .availability-modal label {
            font-size: 16px !important;
            margin-bottom: 8px !important;
        }

        #dayModal .availability-modal textarea {
            height: 125px !important;
            min-height: 125px !important;
            max-height: 125px !important;
            padding: 16px 18px !important;
            font-size: 16px !important;
            border-radius: 14px !important;
        }

        #dayModal .availability-modal .modal-actions {
            display: flex !important;
            justify-content: center !important;
            gap: 12px !important;
            margin-top: 18px !important;
        }

        #dayModal .availability-modal .btn {
            width: auto !important;
            min-width: 115px !important;
            height: 50px !important;
            padding: 0 22px !important;
            border-radius: 16px !important;
            font-size: 15px !important;
        }

        /* Responsive mobile fixes */
        @media (max-width: 900px) {
            .availability-wrapper { max-width: 100%; padding: 6px 12px 40px; }
            .availability-top { flex-direction: column; align-items: stretch; gap: 18px; }
            .stats { flex-wrap: wrap; }
            .stat-card { flex: 1 1 auto; min-width: 120px; }
            .availability-top > div:last-child { margin-left: 0; width: 100%; display: flex; flex-direction: column; gap: 10px; }
            .month-btn { width: 100%; }
            .calendar-toolbar { flex-direction: column; gap: 14px; }
            .calendar-picker-row { width: 100%; flex-wrap: wrap; }
            .calendar-month-picker { flex: 1 1 100%; min-width: 0; }
            .calendar-nav-btn { flex: 0 0 50px; height: 50px; }
            #calendar { padding: 10px; }
            .fc .fc-daygrid-day { font-size: 12px; }
            .fc .fc-daygrid-day-number { font-size: 13px; }
            .fc .day-badge { font-size: 10px; padding: 5px 8px; }
            .fc .fc-daygrid-day-frame { min-height: 100px; }
        }

        @media (max-width: 768px) {
            .stats { flex-direction: column; }
            .stat-card { width: 100%; }
            .calendar-picker-row { gap: 8px; }
            .calendar-month-picker, .calendar-nav-btn { width: 100%; }
            .month-btn { width: 100%; }
            .fc .fc-daygrid-day-number { font-size: 12px; }
            .fc .day-badge { font-size: 9px; padding: 4px 6px; }
            .fc .fc-daygrid-day-frame { min-height: 90px; }
            #dayModal .availability-modal { padding: 20px 16px !important; max-width: 92vw !important; }
            #dayModal .availability-modal h3 { font-size: 24px !important; }
            #dayModal .availability-modal label { font-size: 14px !important; }
            #dayModal .availability-modal textarea { font-size: 14px !important; padding: 12px 14px !important; }
            #dayModal .availability-modal .btn { font-size: 13px !important; }
        }

        @media (max-width: 480px) {
            .availability-wrapper { padding: 4px 8px 20px; }
            .stats { gap: 8px; }
            .stat-card { padding: 10px; }
            #calendar { padding: 4px; }
            .fc .fc-daygrid-day { font-size: 11px; padding: 2px; }
            .fc .fc-daygrid-day-number { font-size: 11px; }
            .fc .day-badge { font-size: 9px; padding: 3px 4px; }
            .fc .fc-daygrid-day-frame { min-height: 80px; padding: 3px 1px !important; }
            .fc-daygrid-day-bg { padding: 2px 1px !important; }
            
            /* Modal mobile fixes */
            #dayModal .availability-modal { 
                width: 100% !important; 
                max-width: 92vw !important; 
                margin: 0 4vw !important;
                padding: 16px 14px !important; 
                border-radius: 16px !important;
            }
            #dayModal .availability-modal h3 { font-size: 20px !important; margin-bottom: 14px !important; }
            #dayModal .availability-modal .form-group { margin-bottom: 12px !important; }
            #dayModal .availability-modal label { font-size: 13px !important; margin-bottom: 6px !important; }
            #dayModal .availability-modal textarea { 
                height: 100px !important; 
                min-height: 100px !important;
                max-height: 100px !important;
                padding: 10px 12px !important; 
                font-size: 13px !important;
                border-radius: 12px !important;
            }
            #dayModal .availability-modal .modal-actions { gap: 8px !important; margin-top: 12px !important; }
            #dayModal .availability-modal .btn { 
                min-width: 90px !important; 
                height: 44px !important; 
                padding: 0 16px !important;
                font-size: 12px !important;
                border-radius: 12px !important;
            }
        }
    </style>

    @push('head')
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales-all.global.min.js" rel="preload" as="script">
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales-all.global.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const calendarEl = document.getElementById('calendar');
                const monthInput = document.getElementById('calendar_month');
                const prevBtn = document.getElementById('prevMonth');
                const nextBtn = document.getElementById('nextMonth');

                function goToMonth(value) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('month', value);
                    window.location.href = url.toString();
                }

                function shiftMonth(delta) {
                    const [year, month] = monthInput.value.split('-').map(Number);
                    const date = new Date(year, month - 1 + delta, 1);

                    const newYear = date.getFullYear();
                    const newMonth = String(date.getMonth() + 1).padStart(2, '0');

                    goToMonth(`${newYear}-${newMonth}`);
                }

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialDate: '{{ sprintf('%04d-%02d-01', $year, $month) }}',
                    initialView: 'dayGridMonth',
                    headerToolbar: false,
                    height: 'auto',
                    selectable: true,
                    dayMaxEventRows: 3,
                    locale: 'ro',
                    firstDay: 1,
                    dayHeaderContent: function(arg) {
                        const names = ['Lun','Mar','Mie','Joi','Vin','Sâm','Dum'];
                        const idx = arg.date.getDay();
                        return { html: names[(idx + 6) % 7] };
                    },
                    eventDidMount: function(info) {
                        const status = info.event.extendedProps.status || 'available';
                        const statusClass = {
                            'available': 'has-status-available',
                            'pending': 'has-status-pending',
                            'unavailable': 'has-status-unavailable'
                        }[status] || 'has-status-available';
                        
                        const dayCell = info.el.closest('.fc-daygrid-day');
                        if (dayCell) {
                            dayCell.classList.remove('has-status-available', 'has-status-pending', 'has-status-unavailable');
                            dayCell.classList.add(statusClass);
                        }
                    },
                    eventContent: function(arg) {
                        const status = arg.event.extendedProps.status || 'available';
                        const statusMap = {
                            'available': { text: 'Disp.', className: 'status-available', color: '#4caf50' },
                            'pending': { text: 'Aštept.', className: 'status-pending', color: '#ff9800' },
                            'unavailable': { text: 'Indisp.', className: 'status-unavailable', color: '#f44336' }
                        };
                        const data = statusMap[status] || statusMap['available'];
                        const html = `<div class="day-badge ${data.className}" style="color: ${data.color} !important; background-color: transparent !important;">${data.text}</div>`;
                        return { html };
                    },
                    events: function(info, successCallback, failureCallback) {
                        fetch('{{ route('admin.availability.events') }}', { cache: 'no-store' })
                            .then(r => r.json())
                            .then(dbEvents => {
                                const events = [];
                                const start = info.start;
                                const end = info.end;
                                const map = {};
                                dbEvents.forEach(e => { map[e.start] = e; });

                                for (let d = new Date(start); d < end; d.setDate(d.getDate() + 1)) {
                                    const dateStr = d.toISOString().slice(0,10);
                                    if (map[dateStr]) {
                                        events.push(map[dateStr]);
                                    } else {
                                        events.push({
                                            id: 'avail-' + dateStr,
                                            title: 'Disponibilă',
                                            start: dateStr,
                                            allDay: true,
                                            backgroundColor: '#dff3e6',
                                            borderColor: '#dff3e6',
                                            extendedProps: { status: 'available', notes: '' }
                                        });
                                    }
                                }

                                successCallback(events);
                            }).catch(e => { failureCallback(e); });
                    },
                    dateClick: function(info) {
                        openModalForDate(info.dateStr);
                    },
                    eventClick: function(info) {
                        openModalForDate(info.event.startStr, info.event.extendedProps);
                    }
                });

                calendar.render();

                monthInput.addEventListener('change', () => {
                    goToMonth(monthInput.value);
                });

                prevBtn.addEventListener('click', function() {
                    shiftMonth(-1);
                });

                nextBtn.addEventListener('click', function() {
                    shiftMonth(1);
                });

                const modal = document.getElementById('dayModal');
                const modalDate = document.getElementById('modalDate');
                const modalStatus = document.getElementById('modalStatus');
                const modalNotes = document.getElementById('modalNotes');
                const modalCancel = document.getElementById('modalCancel');

                function openModalForDate(dateStr, props = null) {
                    modal.style.display = 'grid';
                    modalDate.value = dateStr;

                    const statusValue = (props && props.status) ? props.status : 'available';
                    const statusNotes = (props && props.notes) ? props.notes : '';

                    setStatusValue(statusValue, {
                        available: 'Disponibilă',
                        pending: 'În așteptare',
                        unavailable: 'Indisponibilă'
                    }[statusValue] || 'Disponibilă');

                    modalStatus.value = statusValue;
                    modalNotes.value = statusNotes;
                    closeStatusMenu();
                }

                modalCancel.addEventListener('click', function() { modal.style.display = 'none'; closeStatusMenu(); });

                const statusToggle = document.getElementById('modalStatusToggle');
                const statusMenu = document.getElementById('modalStatusMenu');
                const statusTitle = document.querySelector('.status-dropdown-title');
                const statusOptions = Array.from(document.querySelectorAll('.status-dropdown-option'));

                function openStatusMenu() {
                    statusMenu.classList.add('open');
                    statusToggle.setAttribute('aria-expanded', 'true');
                }

                function closeStatusMenu() {
                    statusMenu.classList.remove('open');
                    statusToggle.setAttribute('aria-expanded', 'false');
                }

                function toggleStatusMenu() {
                    if (statusMenu.classList.contains('open')) {
                        closeStatusMenu();
                    } else {
                        openStatusMenu();
                    }
                }

                function setStatusValue(value, label) {
                    modalStatus.value = value;
                    statusTitle.textContent = label;
                    statusOptions.forEach(option => {
                        option.classList.toggle('active', option.dataset.value === value);
                    });
                }

                statusToggle.addEventListener('click', function(event) {
                    event.stopPropagation();
                    toggleStatusMenu();
                });

                statusOptions.forEach(option => {
                    option.addEventListener('click', function() {
                        const value = this.dataset.value;
                        const label = this.textContent.trim();
                        setStatusValue(value, label);
                        closeStatusMenu();
                    });
                });

                document.addEventListener('click', function(event) {
                    if (!statusToggle.contains(event.target) && !statusMenu.contains(event.target)) {
                        closeStatusMenu();
                    }
                });

                document.getElementById('dayForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    const payload = {
                        date: modalDate.value,
                        status: modalStatus.value,
                        notes: modalNotes.value
                    };

                    fetch('{{ route('admin.availability.updateDate') }}', {
                        method: 'POST',
                        cache: 'no-store',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    }).then(async (r) => {
                        const data = await r.json().catch(() => null);
                        if (!r.ok) {
                            console.error('Server returned error', r.status, data);
                            alert('Eroare salvare: vezi consola pentru detalii');
                            return;
                        }

                        if (data && data.success) {
                            modal.style.display = 'none';
                            calendar.refetchEvents();
                        } else {
                            console.error('Unexpected save response', data);
                            alert('Eroare la salvare (server): verifică consola');
                        }
                    }).catch(err => { console.error('Fetch error', err); alert('Eroare salvare (network).'); });
                });

                async function updateMonthStatus(status, confirmationText) {
                    if (!confirm(confirmationText)) return;
                    const view = calendar.view;
                    const start = view.currentStart;
                    const end = view.currentEnd;
                    const dates = [];
                    for (let d = new Date(start); d < end; d.setDate(d.getDate() + 1)) {
                        dates.push(new Date(d).toISOString().slice(0,10));
                    }

                    const response = await fetch('{{ route('admin.availability.updateMonth') }}', {
                        method: 'POST',
                        cache: 'no-store',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ start: dates[0], end: dates[dates.length-1], status })
                    });

                    const data = await response.json().catch(() => null);
                    if (!response.ok || !data || !data.success) {
                        console.error('Bulk update error', response.status, data);
                        alert('Eroare procesare luna: vezi consola');
                        return;
                    }

                    calendar.refetchEvents();
                }

                document.getElementById('setMonthUnavailable').addEventListener('click', function() {
                    updateMonthStatus('unavailable', 'Setezi întreaga lună ca indisponibilă?');
                });

                document.getElementById('setMonthAvailable').addEventListener('click', function() {
                    updateMonthStatus('available', 'Setezi întreaga lună ca disponibilă?');
                });

                document.getElementById('setMonthPending').addEventListener('click', function() {
                    updateMonthStatus('pending', 'Setezi întreaga lună ca în așteptare?');
                });
            });
        </script>
    @endpush

@endsection
