@extends('admin.layout')

@section('page-title', 'Dashboard')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 14px 16px;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.03);
        transition: all 0.22s ease;
    }

    .stat-card:hover {
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background-color: rgba(200, 164, 109, 0.10);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--champagne-dark);
        font-size: 18px;
        margin-bottom: 10px;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: var(--dark-brown);
        margin-bottom: 4px;
        line-height: 1;
    }

    .stat-label {
        font-size: 12px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .stat-link {
        font-size: 12px;
        color: var(--champagne);
        text-decoration: none;
        margin-top: 8px;
        font-weight: 600;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .card {
        background-color: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 24px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    /* Recent reservations - refined, compact admin table */
    .recent-card {
        background: #fff8f1;
        border: 1px solid #E8DED2;
        border-radius: 12px;
        padding: 16px 18px;
        box-shadow: 0 2px 6px rgba(34, 22, 12, 0.04);
        min-height: 0;
    }

    .recent-card .card-header {
        margin-bottom: 10px;
        padding-bottom: 4px;
        border-bottom: 1px solid rgba(232, 222, 210, 0.9);
        align-items: center;
    }

    .recent-card .card-title {
        font-size: 17px;
        font-weight: 600;
        letter-spacing: -0.01em;
        color: #3A2A22;
        margin: 0;
    }

    .recent-card .card-link {
        background: transparent;
        padding: 5px 10px;
        border-radius: 8px;
        border: 1px solid rgba(212, 175, 55, 0.14);
        color: #8F6B3D;
        font-weight: 600;
        font-size: 13px;
        line-height: 1.3;
        transition: background 0.2s ease, border-color 0.2s ease;
    }

    .recent-card .card-link:hover {
        background: rgba(212, 175, 55, 0.08);
        border-color: rgba(212, 175, 55, 0.24);
    }

    .recent-card .data-table {
        margin-top: 6px;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        font-size: 14px;
        table-layout: fixed;
        min-width: 100%;
        background: #fff8f3;
    }

    .recent-card .data-table thead th {
        background: rgba(252, 245, 238, 0.95);
        color: #3A2A22;
        font-weight: 700;
        font-size: 11px;
        padding: 14px 16px;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid rgba(232, 222, 210, 0.75);
    }

    .recent-card .data-table thead th:first-child {
        border-top-left-radius: 12px;
    }

    .recent-card .data-table thead th:last-child {
        border-top-right-radius: 12px;
    }

    .recent-card .data-table thead th:nth-child(1),
    .recent-card .data-table tbody td.name-cell { width: 30%; }
    .recent-card .data-table thead th:nth-child(2),
    .recent-card .data-table tbody td.type-cell { width: 24%; }
    .recent-card .data-table thead th:nth-child(3),
    .recent-card .data-table tbody td.date-cell { width: 18%; }
    .recent-card .data-table thead th:nth-child(4),
    .recent-card .data-table tbody td.people-cell { width: 14%; }
    .recent-card .data-table thead th:nth-child(5),
    .recent-card .data-table tbody td.status-cell { width: 14%; }

    .recent-card .data-table tbody tr {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 6px 22px rgba(40, 24, 17, 0.06);
        border: 1px solid rgba(232, 222, 210, 0.7);
        overflow: hidden;
    }

    .recent-card .data-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        color: #3A2A22;
        font-size: 13px;
        line-height: 1.55;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .recent-card .data-table tbody td.name-cell {
        font-weight: 600;
        font-size: 14px;
        line-height: 1.6;
    }

    .recent-card .data-table tbody td.type-cell,
    .recent-card .data-table tbody td.people-cell {
        color: #7A6656;
    }

    .recent-card .data-table tbody td.date-cell {
        color: #7A6656;
    }

    .recent-card .data-table tbody td.people-cell,
    .recent-card .data-table tbody td.status-cell {
        text-align: center;
    }

    .recent-card .data-table tbody td.status-cell {
        padding-top: 16px;
        padding-bottom: 16px;
    }

    .recent-card .data-table tbody tr:last-child {
        border-bottom: none;
    }

    .recent-card .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 72px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.02em;
        line-height: 1.2;
        white-space: nowrap;
    }

    .recent-card .badge-new {
        background-color: #FBF0E2;
        color: #8A6D47;
        border: 1px solid rgba(212, 175, 55, 0.18);
    }

    .recent-card .badge-confirmed {
        background-color: #F7EFE5;
        color: #7F5F3D;
        border: 1px solid rgba(212, 175, 55, 0.14);
    }

    .recent-card .badge-contacted {
        background-color: #FCF4E8;
        color: #836A4C;
        border: 1px solid rgba(212, 175, 55, 0.12);
    }

    .recent-card .recent-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
    }

    .recent-card .badge-new {
        background-color: #fff4e5;
        color: #6e4b2d;
        padding: 4px 8px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(212, 175, 55, 0.12);
        min-width: 60px;
        text-align: center;
    }

    @media (max-width: 1024px) {
        .recent-card { padding: 15px 16px; }
        .recent-card .data-table { border-spacing: 0 8px; }
        .recent-card .data-table thead th { padding: 12px 13px; font-size: 11px; }
        .recent-card .data-table tbody td { padding: 12px 13px; font-size: 12px; }
    }

    @media (max-width: 768px) {
        .recent-card { padding: 14px 14px; }
        .recent-card .card-header { flex-wrap: wrap; gap: 10px; }
        .recent-card .recent-actions { width: 100%; justify-content: flex-start; }
        .recent-card .data-table thead { display: none; }
        .recent-card .data-table tbody tr {
            display: block;
            padding: 0;
            border: none;
            box-shadow: none;
            border-radius: 0;
            background: transparent;
            margin-bottom: 14px;
        }
        .recent-card .data-table tbody tr > td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 14px;
            background: #ffffff;
            border: 1px solid rgba(232, 222, 210, 0.75);
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(40, 24, 17, 0.05);
            margin-bottom: 10px;
        }
        .recent-card .data-table tbody tr > td:nth-child(1) {
            width: 100%;
            display: block;
            padding: 14px 14px 8px;
        }
        .recent-card .data-table tbody tr > td:not(:first-child) {
            width: 100%;
            justify-content: space-between;
            padding: 8px 14px;
            background: #fff8f3;
            border-radius: 10px;
            margin-bottom: 6px;
        }
        .recent-card .data-table tbody tr > td.status-cell {
            padding-bottom: 12px;
        }
        .recent-card .data-table tbody td.name-cell {
            font-size: 14px;
            font-weight: 600;
            padding-bottom: 4px;
        }
        .recent-card .data-table tbody td.type-cell,
        .recent-card .data-table tbody td.date-cell,
        .recent-card .data-table tbody td.people-cell {
            color: #7A6656;
            font-size: 12px;
        }
        .recent-card .data-table tbody td.people-cell,
        .recent-card .data-table tbody td.status-cell {
            text-align: right;
        }
        .recent-card .data-table tbody td {
            white-space: normal;
        }
        .recent-card .data-table tbody tr:last-child {
            margin-bottom: 0;
        }
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border);
    }

    .card-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
    }

    .card-link {
        font-size: 12px;
        color: var(--champagne);
        text-decoration: none;
        font-weight: 600;
        padding: 6px 12px;
        border: 1px solid var(--border);
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        font-size: 13px;
    }

    .data-table thead {
        background-color: transparent;
    }

    .data-table th {
        padding: 14px 12px 8px;
        text-align: left;
        color: var(--text-primary);
        font-weight: 700;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .data-table tbody tr {
        background-color: #fff;
        border: 1px solid #ece4d9;
        border-radius: 10px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    }

    .data-table tbody tr td {
        padding: 16px 12px;
        color: var(--text-primary);
        vertical-align: middle;
        border: none;
    }

    .data-table tbody tr td:first-child {
        font-weight: 600;
    }

    .data-table tbody tr td,
    .data-table tbody tr th {
        white-space: normal;
        word-break: break-word;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 80px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .badge-new {
        background-color: #fff2d9;
        color: #6e4b2d;
    }

    .badge-contacted {
        background-color: #faf0df;
        color: #8b6b4f;
    }

    .badge-confirmed {
        background-color: #e6f4ea;
        color: #2b6a3d;
    }

    .calendar-card {
        grid-column: 1 / -1;
        padding: 12px 0 0 0;
        background: transparent;
        box-shadow: none;
        border: none;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 16px;
        align-items: stretch;
    }

    .calendar-day {
        background-color: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 12px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .calendar-status {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin: 8px auto 0;
    }

    .status-available {
        background-color: #4caf50;
    }

    .status-unavailable {
        background-color: #f44336;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
    }

    .quick-action-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        background-color: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 6px;
        text-decoration: none;
        color: var(--text-primary);
        transition: all 0.3s ease;
        font-size: 13px;
        font-weight: 500;
    }

    .quick-action-icon {
        width: 32px;
        height: 32px;
        border-radius: 4px;
        background-color: rgba(200, 164, 109, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--champagne);
        font-size: 14px;
    }

    @media (max-width: 1024px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- STATS CARDS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-book"></i></div>
        <div class="stat-number">{{ $reservations }}</div>
        <div class="stat-label">Total rezervări</div>
        <a href="{{ route('admin.reservations.index') }}" class="stat-link">Vezi detalii →</a>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-images"></i></div>
        <div class="stat-number">{{ $galleries }}</div>
        <div class="stat-label">Poze în galerie</div>
        <a href="{{ route('admin.gallery.index') }}" class="stat-link">Vezi detalii →</a>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-utensils"></i></div>
        <div class="stat-number">{{ $menuItems }}</div>
        <div class="stat-label">Produse în meniu</div>
        <a href="{{ route('admin.menu.index') }}" class="stat-link">Vezi detalii →</a>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-comments"></i></div>
        <div class="stat-number">{{ $testimonials }}</div>
        <div class="stat-label">Recenzii active</div>
        <a href="{{ route('admin.testimonials.index') }}" class="stat-link">Vezi detalii →</a>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-number">{{ $unavailableDates }}</div>
        <div class="stat-label">Date indisponibile</div>
        <a href="{{ route('admin.availability.index') }}" class="stat-link">Vezi detalii →</a>
    </div>
</div>

<!-- MAIN GRID -->
<div class="dashboard-grid">
    <!-- RECENT RESERVATIONS -->
    <div class="card recent-card">
        <div class="card-header">
            <div class="card-title">Ultimele rezervări</div>
            <a href="{{ route('admin.reservations.index') }}" class="card-link">Vezi toate</a>
        </div>
        @if(!empty($latestReservations) && $latestReservations->count() > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nume</th>
                        <th>Tip eveniment</th>
                        <th>Data</th>
                        <th>Persoane</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestReservations as $reservation)
                        <tr>
                            <td class="name-cell">{{ trim($reservation->name ?? '') ?: '-' }}</td>
                            <td class="type-cell">{{ $reservation->eventType?->name ?: '-' }}</td>
                            <td class="date-cell">{{ $reservation->date ? \Carbon\Carbon::parse($reservation->date)->format('d.m.Y') : '-' }}</td>
                            <td class="people-cell">{{ is_numeric($reservation->guests) ? $reservation->guests : '-' }}</td>
                            <td class="status-cell">
                                @php
                                    $status = strtolower(trim($reservation->status ?? 'nouă'));
                                    $badgeClass = match($status) {
                                        'confirmată', 'confirmat', 'confirmed' => 'badge-confirmed',
                                        'contactat', 'contactată', 'contacted' => 'badge-contacted',
                                        default => 'badge-new',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="padding: 30px; text-align: center; color: var(--text-secondary);">Nu sunt rezervări</p>
        @endif
    </div>

    <!-- QUICK ACTIONS -->
    <div class="card card-compact">
        <div class="card-title" style="margin-bottom: 12px;">Acțiuni rapide</div>
        <div class="quick-actions-grid">
            <a href="{{ route('admin.gallery.create') }}" class="quick-action-link">
                <div class="quick-action-icon"><i class="fas fa-plus"></i></div>
                Adaugă imagine
            </a>
            <a href="{{ route('admin.menu.create') }}" class="quick-action-link">
                <div class="quick-action-icon"><i class="fas fa-plus"></i></div>
                Adaugă produs
            </a>
            <a href="{{ route('admin.services.create') }}" class="quick-action-link">
                <div class="quick-action-icon"><i class="fas fa-plus"></i></div>
                Adaugă serviciu
            </a>
            <a href="{{ route('admin.testimonials.create') }}" class="quick-action-link">
                <div class="quick-action-icon"><i class="fas fa-plus"></i></div>
                Adaugă recenzie
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="quick-action-link">
                <div class="quick-action-icon"><i class="fas fa-check"></i></div>
                Rezervări noi
            </a>
            <a href="{{ route('admin.availability.index') }}" class="quick-action-link">
                <div class="quick-action-icon"><i class="fas fa-calendar"></i></div>
                Disponibilitate
            </a>
        </div>
    </div>
</div>

<!-- CALENDAR -->
<div class="dashboard-grid full-width-calendar">
    <!-- CALENDAR -->
    <div class="card calendar-card">
        <div class="card-title" style="margin-bottom: 16px;">Calendar disponibilitate</div>
        <div class="calendar-grid">
            @php
                $days = ['Luni', 'Marți', 'Miercuri', 'Joi', 'Vineri', 'Sâmbătă', 'Duminică'];
                $today = \Carbon\Carbon::now();
                $unavailableDatesStatus = \App\Models\AvailabilityCalendar::where('date', '>=', $today)->where('date', '<=', $today->copy()->addDays(6))->get()->keyBy('date');
            @endphp
            @foreach(range(0, 6) as $i)
                @php
                    $date = \Carbon\Carbon::now()->addDays($i);
                    $dayName = $days[$date->dayOfWeek];
                    $formattedDate = $date->format('d M');
                    $availability = $unavailableDatesStatus[$date->format('Y-m-d')] ?? null;
                    $status = $availability ? $availability->status : 'available';
                @endphp
                <div class="calendar-day">
                    <div style="font-size: 11px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 6px; font-weight: 600;">{{ $dayName }}</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">{{ $formattedDate }}</div>
                    <div class="calendar-status {{ $status === 'unavailable' ? 'status-unavailable' : 'status-available' }}"></div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
