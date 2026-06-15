@extends('admin.layout')

@section('page-title', 'Dashboard')

@section('content')
<!-- STATISTICS CARDS -->
<div class="stats-grid">
    <a href="{{ route('admin.reservations.index') }}" class="stat-card" style="border-left-color: #3b82f6;">
        <div class="stat-icon" style="color: #3b82f6;">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number">{{ $reservations }}</div>
            <div class="stat-label">Rezervări Totale</div>
        </div>
    </a>

    <a href="{{ route('admin.gallery.index') }}" class="stat-card" style="border-left-color: #10b981;">
        <div class="stat-icon" style="color: #10b981;">
            <i class="fas fa-image"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number">{{ $galleries }}</div>
            <div class="stat-label">Imagini în Galerie</div>
        </div>
    </a>

    <a href="{{ route('admin.menu.index') }}" class="stat-card" style="border-left-color: #8b5cf6;">
        <div class="stat-icon" style="color: #8b5cf6;">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number">{{ $menuItems }}</div>
            <div class="stat-label">Produse Meniu</div>
        </div>
    </a>

    <a href="{{ route('admin.testimonials.index') }}" class="stat-card" style="border-left-color: #ec4899;">
        <div class="stat-icon" style="color: #ec4899;">
            <i class="fas fa-star"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number">{{ $testimonials }}</div>
            <div class="stat-label">Recenzii Active</div>
        </div>
    </a>

    <a href="{{ route('admin.availability.index') }}" class="stat-card" style="border-left-color: #f59e0b;">
        <div class="stat-icon" style="color: #f59e0b;">
            <i class="fas fa-calendar"></i>
        </div>
        <div class="stat-content">
            <div class="stat-number">{{ $unavailableDates }}</div>
            <div class="stat-label">Zile Indisponibile</div>
        </div>
    </a>
</div>

<!-- TWO COLUMN LAYOUT -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
    <!-- RECENT RESERVATIONS -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-history" style="margin-right: 10px; color: #D4AF37;"></i>Ultimele Rezervări</h2>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-arrow-right"></i> Vezi toate
            </a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Nume</th>
                    <th>Tip Eveniment</th>
                    <th>Dată</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReservations as $reservation)
                    <tr>
                        <td>
                            <strong>{{ $reservation->name }}</strong>
                            <br><small style="color: #999;">{{ $reservation->email }}</small>
                        </td>
                        <td>{{ $reservation->eventType?->name ?? 'N/A' }}</td>
                        <td>
                            <small>{{ $reservation->date ? date('d.m.Y', strtotime($reservation->date)) : 'N/A' }}</small>
                        </td>
                        <td>
                            @switch($reservation->status)
                                @case('new')
                                    <span class="badge badge-info">Nouă</span>
                                    @break
                                @case('contacted')
                                    <span class="badge badge-warning">Contactată</span>
                                    @break
                                @case('confirmed')
                                    <span class="badge badge-success">Confirmată</span>
                                    @break
                                @default
                                    <span class="badge badge-danger">Respinsă</span>
                            @endswitch
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999; padding: 30px;">
                            <i class="fas fa-inbox"></i> Nu sunt rezervări
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- RECENT MESSAGES REMOVED -->
            <thead>
                <tr>
                    <th>De la</th>
                    <th>Email</th>
                    <th>Mesaj</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentMessages as $message)
                    <tr>
                        <td>
                            <strong>{{ $message->name }}</strong>
                        </td>
                        <td>
                            <small>{{ $message->email }}</small>
                        </td>
                        <td>
                            <small>{{ Str::limit($message->message, 30, '...') }}</small>
                        </td>
                        <td>
                            @if($message->status == 1)
                                <span class="badge badge-success">Citit</span>
                            @else
                                <span class="badge badge-warning">Necitit</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #999; padding: 30px;">
                            <i class="fas fa-inbox"></i> Nu sunt mesaje
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- AVAILABILITY CALENDAR AND ACTIONS -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
    <!-- CALENDAR -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-calendar-alt" style="margin-right: 10px; color: #D4AF37;"></i>Calendar Disponibilitate</h2>
            <a href="{{ route('admin.availability.index') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-edit"></i> Gestionează
            </a>
        </div>

        @php
            $now = now();
            $month = $now->month;
            $year = $now->year;
            $daysInMonth = $now->daysInMonth;
            $firstDayOfMonth = \Carbon\Carbon::createFromDate($year, $month, 1)->dayOfWeek;
            
            $unavailableDatesThisMonth = \App\Models\AvailabilityCalendar::whereMonth('date', $month)
                ->whereYear('date', $year)
                ->where('is_available', false)
                ->pluck('date')
                ->map(function($date) { return date('d', strtotime($date)); })
                ->toArray();
        @endphp

        <div style="padding: 20px;">
            <div style="text-align: center; margin-bottom: 20px;">
                <h3 style="color: #8B6F47; font-size: 18px; margin-bottom: 15px;">
                    {{ __('cal.' . strtolower($now->format('F'))) ?? $now->format('F') }} {{ $year }}
                </h3>
            </div>

            <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px;">
                @foreach(['Lun', 'Mar', 'Mie', 'Joi', 'Vin', 'Sâm', 'Dum'] as $day)
                    <div style="text-align: center; font-weight: 600; color: #8B6F47; padding: 10px 0; font-size: 12px;">
                        {{ $day }}
                    </div>
                @endforeach

                @for($i = 0; $i < $firstDayOfMonth; $i++)
                    <div style="aspect-ratio: 1; display: flex; align-items: center; justify-content: center; background: #f5f5f5; border-radius: 8px;"></div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $isUnavailable = in_array(str_pad($day, 2, '0', STR_PAD_LEFT), $unavailableDatesThisMonth);
                        $isToday = $day == $now->day;
                        $dateObj = \Carbon\Carbon::createFromDate($year, $month, $day);
                        $isPast = $dateObj->isPast();
                    @endphp
                    <div style="
                        aspect-ratio: 1;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border-radius: 8px;
                        font-weight: 600;
                        font-size: 14px;
                        border: 2px solid transparent;
                        @if($isUnavailable)
                            background: #FFE4E4;
                            color: #D32F2F;
                        @elseif($isToday)
                            background: #E8D7C6;
                            color: #5B4037;
                            border-color: #D4AF37;
                        @else
                            background: #f9f9f9;
                            color: #333;
                        @endif
                    ">
                        {{ $day }}
                    </div>
                @endfor
            </div>

            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 13px;">
                <div style="margin-bottom: 8px;">
                    <span style="display: inline-block; width: 12px; height: 12px; background: #FFE4E4; border-radius: 3px; margin-right: 8px;"></span>
                    Indisponibil
                </div>
                <div>
                    <span style="display: inline-block; width: 12px; height: 12px; background: #E8D7C6; border-radius: 3px; margin-right: 8px;"></span>
                    Astazi
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-bolt" style="margin-right: 10px; color: #D4AF37;"></i>Acțiuni Rapide</h2>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px;">
            <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary" style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <i class="fas fa-plus"></i> Adaugă Imagine
            </a>

            <a href="{{ route('admin.menu.create') }}" class="btn btn-primary" style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <i class="fas fa-plus"></i> Adaugă la Meniu
            </a>

            <a href="{{ route('admin.services.create') }}" class="btn btn-primary" style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <i class="fas fa-plus"></i> Adaugă Serviciu
            </a>

            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary" style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <i class="fas fa-plus"></i> Adaugă Recenzie
            </a>

            <a href="{{ route('admin.availability.index') }}" class="btn btn-primary" style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <i class="fas fa-calendar"></i> Calendar Disponibilitate
            </a>

            <a href="{{ route('admin.settings.index') }}" class="btn btn-primary" style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <i class="fas fa-cog"></i> Setări Site
            </a>
        </div>
    </div>
</div>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: var(--white);
        border-radius: var(--border-radius);
        padding: 25px;
        box-shadow: var(--shadow);
        transition: var(--transition);
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: center;
        gap: 20px;
        border-left: 5px solid var(--gold);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .stat-icon {
        font-size: 40px;
        min-width: 60px;
        text-align: center;
    }

    .stat-content {
        flex: 1;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: var(--primary-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 13px;
        color: var(--text-light);
        margin-top: 8px;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }

        div[style*="grid-template-columns: 2fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
