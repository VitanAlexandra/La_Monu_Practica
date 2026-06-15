<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezervări | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('reservations_hero', 'images/hero/fon_img7.JPG')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
    <style>
        /* REZERVĂRI PAGE - CUSTOM STYLES */
        

        /* MAIN CONTENT SECTION */
        .rezervari-main {
            background: #F5F3EF;
            padding: 50px 40px; /* reduced top/bottom padding to raise cards */
        }

        .rezervari-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: flex-start;
        }

        /* CALENDAR SECTION */
        .calendar-box {
            background: white;
            padding: 34px 30px;
            border: 1px solid #D4B483;
            border-radius: 3px;
        }

        .calendar-box h3 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #3D2817;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .calendar-box .subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #8B7355;
            margin-bottom: 22px;
            letter-spacing: 0.5px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #D4B483;
        }

        .calendar-nav {
            display: flex;
            gap: 10px;
        }

        .calendar-nav button {
            width: 36px;
            height: 36px;
            border: 1px solid #D4B483;
            background: white;
            color: #3D2817;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .calendar-nav button:hover {
            background: #3D2817;
            color: #F5E6D3;
            border-color: #3D2817;
        }

        .calendar-month-label {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #3D2817;
            font-weight: 600;
        }

        .calendar-selects {
            display: flex;
            gap: 10px;
            margin-top: 8px;
        }

        .calendar-selects select {
            border: 1px solid #D4B483;
            background: white;
            color: #3D2817;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            padding: 10px 12px;
            border-radius: 2px;
            cursor: pointer;
            transition: border-color 0.25s ease;
            min-width: 110px;
        }

        .calendar-selects select:focus {
            outline: none;
            border-color: #3D2817;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }

        .calendar-day-header {
            text-align: center;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #8B7355;
            padding: 10px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #E8D7C3;
            border-radius: 2px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #3D2817;
            transition: all 0.3s ease;
            position: relative;
            background: white;
        }

        .calendar-day.empty {
            cursor: default;
            border: none;
            background: transparent;
        }

        .calendar-day.available {
            border-color: #D4B483;
            background: #FFFBF7;
        }

        .calendar-day.available:hover {
            background: #E8D7C3;
            border-color: #3D2817;
        }

        .calendar-day.selected {
            background: #3D2817;
            color: #F5E6D3;
            border-color: #3D2817;
        }

        .calendar-day.available::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4CAF50;
            position: absolute;
            top: 4px;
            right: 4px;
        }

        .calendar-day.unavailable {
            color: #C0A080;
            border-color: #E8D7C3;
            background: #F5F3EF;
            cursor: not-allowed;
        }

        .calendar-day.unavailable::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #F44336;
            position: absolute;
            top: 4px;
            right: 4px;
        }

        .calendar-day.pending {
            border-color: #FFC107;
            background: #FFFBF7;
        }

        .calendar-day.pending::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #FFC107;
            position: absolute;
            top: 4px;
            right: 4px;
        }

        .calendar-legend {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            padding: 14px;
            background: #F5F3EF;
            border-radius: 2px;
            margin-bottom: 20px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #3D2817;
        }

        .legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .legend-dot.available {
            background: #4CAF50;
        }

        .legend-dot.unavailable {
            background: #F44336;
        }

        .legend-dot.pending {
            background: #FFC107;
        }

        .calendar-tip {
            background: #F5F3EF;
            border-left: 3px solid #D4B483;
            padding: 16px;
            border-radius: 2px;
        }

        .calendar-tip-title {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #3D2817;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .calendar-tip-title i {
            color: #D4B483;
            font-size: 16px;
        }

        .calendar-tip-text {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }

        /* BOOKING FORM SECTION */
        .booking-box {
            background: white;
            padding: 32px 30px;
            border: 1px solid #D4B483;
            border-radius: 18px;
            box-shadow: 0 18px 30px rgba(85, 61, 37, 0.08);
        }

        .booking-box h3 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #3D2817;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .booking-box .subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #8B7355;
            margin-bottom: 22px;
            letter-spacing: 0.5px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #3D2817;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 16px 18px;
            border: 1px solid #D4B483;
            border-radius: 12px;
            background: #FFFBF7;
            color: #3D2817;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            min-height: 52px;
        }

        .form-group select {
            padding-right: 46px;
            background: #FFFBF7 url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%233D2817' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E") right 16px center no-repeat;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }

        .form-group select:hover {
            background-color: #fff9f2;
            border-color: rgba(139, 115, 85, 0.55);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #8B7355;
            background: #fffdf7;
            box-shadow: 0 0 0 2px rgba(139, 115, 85, 0.16);
        }

        .form-group select option {
            color: #3D2817;
            background: #FFFBF7;
        }

        .form-group select option[value=""] {
            color: #AC8D6F;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 140px;
        }

        .date-picker-wrapper {
            position: relative;
        }

        .date-picker-hint {
            display: block;
            margin-top: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #8B7355;
        }

        .date-input--picker {
            cursor: pointer;
        }

        .date-input--picker:hover {
            border-color: #3D2817;
        }

        .calendar-box.highlight-calendar {
            box-shadow: 0 0 0 3px rgba(212, 180, 131, 0.35);
            transition: box-shadow 0.3s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder,
        .form-group select option {
            color: #C0A080;
            opacity: 1;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .checkbox-wrapper {
            width: 100%;
            max-width: 100%;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 12px;
            align-items: start;
            margin-bottom: 18px;
            box-sizing: border-box;
            overflow-wrap: break-word;
        }

        .checkbox-wrapper input[type="checkbox"] {
            width: 18px;
            min-width: 18px;
            min-height: 18px;
            margin-top: 4px;
            cursor: pointer;
            accent-color: #D4B483;
            flex: 0 0 auto;
        }

        .checkbox-wrapper label {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #666;
            margin: 0;
            cursor: pointer;
            line-height: 1.65;
            flex: 1;
            min-width: 0;
            overflow-wrap: break-word;
        }

        .checkbox-wrapper a {
            color: #8B7355;
            text-decoration: none;
            border-bottom: 1px solid rgba(139, 115, 85, 0.35);
            transition: all 0.3s ease;
            white-space: normal;
        }

        .checkbox-wrapper a:hover {
            color: #3D2817;
            border-bottom-color: #3D2817;
        }

        @media (max-width: 480px) {
            .checkbox-wrapper {
                grid-template-columns: 18px 1fr;
                gap: 10px;
            }

            .checkbox-wrapper label {
                font-size: 12px;
                line-height: 1.5;
            }
        }

        .form-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: stretch;
            margin-top: 16px;
        }

        @media (max-width: 768px) {
            .booking-box {
                width: min(100%, 420px);
                max-width: calc(100vw - 32px);
                margin: 0 auto;
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .checkbox-wrapper {
                align-items: flex-start;
                gap: 12px;
            }

            .checkbox-wrapper label {
                font-size: 14px;
                line-height: 1.6;
            }

            .btn-submit {
                padding: 16px 18px;
                font-size: 15px;
            }
        }

        .btn-submit {
            width: 100%;
            padding: 16px 20px;
            background: #D4B483;
            color: #3D2817;
            border: 1px solid #D4B483;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: #8B7355;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 115, 85, 0.2);
        }

        .btn-secondary {
            padding: 14px 30px;
            background: transparent;
            color: #3D2817;
            border: 1px solid #D4B483;
            border-radius: 2px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #3D2817;
            color: #F5E6D3;
            border-color: #3D2817;
        }

        /* HOW IT WORKS SECTION */
        .how-it-works {
            background: #F5F3EF;
            padding: 38px 40px;
            text-align: center;
        }

        .how-it-works-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .how-it-works h2 {
            font-family: 'Playfair Display', serif;
            font-size: 40px;
            color: #3D2817;
            font-weight: 600;
            margin-bottom: 20px;
            line-height: 1.22;
        }

        .steps-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            position: relative;
        }

        .steps-container::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 22%;
            right: 22%;
            height: 1px;
            background: #D4B483;
            z-index: 0;
        }

        .step-item {
            position: relative;
            z-index: 1;
        }

        .step-number {
            width: 46px;
            height: 46px;
            background: #D4B483;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: white;
            font-weight: 600;
        }

        .step-item h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #3D2817;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .step-item p {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #666;
            line-height: 1.45;
            margin-top: 4px;
        }

        /* FINAL CTA SECTION */
        .final-cta {
            background: linear-gradient(135deg, rgba(61, 40, 23, 0.65) 0%, rgba(61,40,23,0.45) 100%),
                        url('{{ asset("images/hero/fon_img7.JPG") }}') center/cover no-repeat;
            padding: 44px 28px;
            text-align: center;
            color: #F5EBDD;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .final-cta-inner {
            max-width: 820px;
            margin: 0 auto;
            text-align:center;
        }

        .final-cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #F5E6D3;
            line-height: 1.15;
        }

        .final-cta-text {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            color: #F0E3D0;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .final-cta-quote {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #F7EDE0;
            font-style: italic;
            margin-top: 6px;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .rezervari-container {
                gap: 60px;
            }

            .calendar-box,
            .booking-box {
                padding: 30px;
            }

            .steps-container {
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .rezervari-hero {
                min-height: 450px;
                padding: 80px 40px;
            }

            .rezervari-hero-content h1 {
                font-size: 48px;
            }

            .rezervari-hero-content .hero-subtitle {
                font-size: 22px;
            }

            .rezervari-main {
                padding: 30px 20px;
            }

            .rezervari-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .calendar-box,
            .booking-box {
                padding: 30px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .how-it-works {
                padding: 30px 20px;
            }

            .how-it-works h2 {
                font-size: 32px;
                margin-bottom: 30px;
            }

            .steps-container {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .steps-container::before {
                display: none;
            }

            .calendar-legend {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .final-cta {
                padding: 60px 20px;
            }

            .final-cta h2 {
                font-size: 36px;
            }

            .cta-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .rezervari-hero {
                min-height: 350px;
                padding: 60px 20px;
            }

            .rezervari-hero-content h1 {
                font-size: 36px;
            }

            .rezervari-hero-content .hero-subtitle {
                font-size: 18px;
            }

            .calendar-box h3,
            .booking-box h3 {
                font-size: 28px;
            }

            .steps-container {
                gap: 14px;
            }

            .step-number {
                width: 46px;
                height: 46px;
                font-size: 20px;
            }

            .step-item h3 {
                font-size: 18px;
            }

            .calendar-legend {
                grid-template-columns: 1fr;
            }

            .form-buttons {
                gap: 10px;
            }

            .btn-submit,
            .btn-secondary {
                padding: 12px 20px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR - IDENTICAL TO HOME PAGE -->
    <header class="navbar">
        <div class="navbar-container header-container">
            <div class="navbar-logo">
                <h1>LA MONU</h1>
                <p>Sala de Evenimente</p>
            </div>
            
            <nav class="nav-menu">
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">ACASĂ</a>
                <a href="/despre-noi" class="{{ request()->is('despre-noi') ? 'active' : '' }}">DESPRE NOI</a>
                <a href="/servicii" class="{{ request()->is('servicii') ? 'active' : '' }}">SERVICII</a>
                <a href="/evenimente" class="{{ request()->is('evenimente') ? 'active' : '' }}">EVENIMENTE</a>
                <a href="/galerie" class="{{ request()->is('galerie') ? 'active' : '' }}">GALERIE</a>
                <a href="/meniu" class="{{ request()->is('meniu') ? 'active' : '' }}">MENIU</a>
                <a href="/rezervari" class="{{ request()->is('rezervari') ? 'active' : '' }}">REZERVĂRI</a>
                <a href="{{ route('site.contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">CONTACT</a>
                <a href="{{ route('site.reservations') }}" class="nav-btn">PROGRAMEAZĂ O VIZITĂ</a>
            </nav>

            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    @include('site.partials.hero', [
        'id' => 'rezervari-hero',
        'image' => site_image('reservations_hero', 'images/hero/fon_img7.JPG'),
        'label' => 'REZERVĂRI',
        'title' => 'REZERVĂRI',
        'subtitle' => 'Verifică disponibilitatea<br>pentru evenimentul tău',
        'note' => 'Datele bune se rezervă din timp, mai ales pentru nunți și evenimente de familie. Alege perioada potrivită și fă primul pas către un eveniment de neuitat la La Monu.'
    ])

    <!-- MAIN CONTENT - CALENDAR & FORM -->
    <section class="rezervari-main">
        <div class="rezervari-container">
            <!-- CALENDAR SECTION -->
            <div class="calendar-box">
                <h3>Disponibilitate</h3>
                <p class="subtitle">Verifică rapid datele disponibile</p>
                
                <div class="calendar-header">
                    <div class="calendar-nav">
                        <button id="prev-btn" type="button">❮</button>
                        <button id="next-btn" type="button">❯</button>
                    </div>
                    <div>
                        <div class="calendar-month-label" id="month-label">{{ $calendar['monthLabel'] ?? 'Disponibilitate' }}</div>
                        <div class="calendar-selects">
                            <select id="month-select" aria-label="Selectează luna"></select>
                            <select id="year-select" aria-label="Selectează anul"></select>
                        </div>
                    </div>
                </div>

                <div class="calendar-grid" id="calendar-grid">
                    <div class="calendar-day-header">LUN</div>
                    <div class="calendar-day-header">MAR</div>
                    <div class="calendar-day-header">MIE</div>
                    <div class="calendar-day-header">JOI</div>
                    <div class="calendar-day-header">VIN</div>
                    <div class="calendar-day-header">SÂM</div>
                    <div class="calendar-day-header">DUM</div>

                    @foreach($calendar['days'] as $cell)
                        @if(!empty($cell['empty']))
                            <div class="calendar-day empty"></div>
                        @else
                            <div class="calendar-day {{ $cell['status'] }}" data-date="{{ $cell['date'] }}">
                                <div style="font-weight:700;">{{ $cell['day'] }}</div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="calendar-legend">
                    <div class="legend-item">
                        <div class="legend-dot available"></div>
                        <span>Disponibil</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot unavailable"></div>
                        <span>Indisponibil</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot pending"></div>
                        <span>În așteptare</span>
                    </div>
                </div>

                <div class="calendar-tip">
                    <div class="calendar-tip-title">
                        <i class="fas fa-calendar"></i>
                        Nu găsești data dorită disponibilă?
                    </div>
                    <p class="calendar-tip-text">Scrie-ne oricum! Te putem anunța dacă se eliberează sau îți propunem alte opțiuni potrivite.</p>
                </div>
            </div>

            <!-- BOOKING FORM SECTION -->
            <div class="booking-box">
                <h3>Trimite-ne o cerere</h3>
                <p class="subtitle">și revenim cu detalii</p>

                <form id="booking-form" class="booking-form" action="{{ route('reservations.store') }}" method="POST">
                    @csrf
                    @if(session('success'))
                        <div class="form-message success" style="margin-bottom:20px;padding:16px;border:1px solid #4caf50;background:#e8f5e9;color:#2e7d32;border-radius:4px;">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="form-message error" style="margin-bottom:20px;padding:16px;border:1px solid #f44336;background:#ffebee;color:#b71c1c;border-radius:4px;">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="form-message error" style="margin-bottom:20px;padding:16px;border:1px solid #f44336;background:#ffebee;color:#b71c1c;border-radius:4px;">
                            <ul style="margin:0;padding-left:18px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nume și prenume *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Telefon *</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="event-type">Tip eveniment *</label>
                        <select id="event-type" name="event_type_id" required>
                            <option value="" disabled hidden @selected(old('event_type_id', $selectedEventTypeId ?? '') === '')>Alege tipul de eveniment</option>
                            @foreach($eventTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('event_type_id', $selectedEventTypeId ?? null) == $type->id)>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="guests">Număr aproximativ de invitați *</label>
                        <input type="number" id="guests" name="guests" placeholder="ex. 150" value="{{ old('guests') }}" required min="1">
                    </div>
                </div>

                <div class="form-group date-picker-wrapper">
                    <label for="desired-date">Data dorită *</label>
                    <input type="date" id="desired-date" name="date" value="{{ old('date') }}" required>

                    <div class="form-group">
                        <label for="message">Mesaj (opțional)</label>
                        <textarea id="message" name="message" placeholder="Spune-ne orice detalii ne ajută să înțelegem mai bine evenimentul tău...">{{ old('message') }}</textarea>
                    </div>

                    <div class="checkbox-wrapper">
                        <input type="checkbox" id="privacy" name="privacy" required>
                        <label for="privacy">Sunt de acord cu prelucrarea datelor mele personale. <a href="{{ route('site.privacy') }}" target="_blank" style="color: #D4B483; text-decoration: none;">Detalii în Politica de confidențialitate</a></label>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="btn-submit">PROGRAMEAZĂ O VIZITĂ</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS SECTION -->
    <section class="how-it-works">
        <div class="how-it-works-inner">
            <h2>Cum funcționează rezervarea la La Monu</h2>
            
            <div class="steps-container">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <h3>Verifici disponibilitatea</h3>
                    <p>Alege data dorită în calendar și vezi imediat dacă este disponibilă.</p>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <h3>Ne contactezi</h3>
                    <p>Completezi formularul sau ne scrii direct. Îți răspundem rapid cu toate detaliile.</p>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <h3>Confirmăm împreună</h3>
                    <p>Stabilim o vizită, discutăm toate detaliile și rezervăm data pentru voi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA SECTION -->
    <section class="final-cta">
        <div class="final-cta-inner">
            <h2>Hai să discutăm despre evenimentul tău!</h2>
            <p class="final-cta-text">O vizită la La Monu îți arată mai mult decât poze: îți arată atmosfera, grădina, sala și felul în care poate arăta evenimentul tău aici.</p>
            <div class="final-cta-quote">„Cele mai frumoase evenimente nu se măsoară în ore, ci în emoțiile care rămân peste ani.”</div>
        </div>
    </section>

    <!-- FOOTER - IDENTICAL TO HOME PAGE -->
    <footer class="footer" id="contact">
        <div class="footer-container">
            <div class="footer-column">
                <h3 class="footer-logo">LA MONU</h3>
                <p class="footer-subtitle">SALA DE EVENIMENTE</p>
                <p class="footer-description">Eleganță, rafinament și servicii premium pentru evenimente de neuitat.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/restaurantlamonu/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/lamonu.md?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@lamonu1?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="https://wa.me/37369739308" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="footer-column">
                <h4>LINK-URI UTILE</h4>
                <ul>
                    <li><a href="/">Acasă</a></li>
                    <li><a href="/despre-noi">Despre noi</a></li>
                    <li><a href="/servicii">Servicii</a></li>
                    <li><a href="/meniu">Meniu</a></li>
                    <li><a href="/evenimente">Regne</a></li>
                    <li><a href="/galerie">Galerie</a></li>
                    <li><a href="/rezervari">Rezervări</a></li>
                    <li><a href="{{ route('site.contact') }}">Contact</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>CONTACT</h4>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-phone"></i> TELEFON</p>
                    <p><a href="tel:{{ str_replace([' ', '(', ')', '-'], '', $siteSettings['phone'] ?? '0777 123 456') }}">{{ $siteSettings['phone'] ?? '0777 123 456' }}</a></p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-envelope"></i> EMAIL</p>
                    <p><a href="mailto:{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}">{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}</a></p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-map-marker-alt"></i> ADRESĂ</p>
                    <p>{{ $siteSettings['address'] ?? 'Satul Cociulia, raionul Dubăsari, la aproximativ 110 km de Chișinău' }}</p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-clock"></i> PROGRAM</p>
                    <p>{!! nl2br(e($siteSettings['schedule'] ?? 'Luni – Duminică: 09:00 – 22:00')) !!}</p>
                </div>
            </div>

            <div class="footer-column">
                <h4>LOCAȚIE</h4>
                <div class="location-map-wrapper">
                    <iframe class="location-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2878.4783789405047!2d28.258333!3d47.806667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40c695c5e5e5e5e5%3A0x5e5e5e5e5e5e5e5e!2sSatul%20Cociulia%2C%20Dub%C4%83sari!5e0!3m2!1sro!2smd!4v1234567890" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a href="https://maps.app.goo.gl/dWjdQAL7WtBGiJbK7" target="_blank" class="location-button">VEZI LOCAȚIA PE HARTĂ</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 La Monu. Toate drepturile rezervate.</p>
        </div>
    </footer>

    <script src="{{ asset('js/site.js') }}" defer></script>
    <script>
        const availability = @json($availability->pluck('status', 'date'));
        const monthNames = ['IANUARIE', 'FEBRUARIE', 'MARTIE', 'APRILIE', 'MAI', 'IUNIE', 'IULIE', 'AUGUST', 'SEPTEMBRIE', 'OCTOMBRIE', 'NOIEMBRIE', 'DECEMBRIE'];
        const statusLabels = {
            available: 'Disponibilă',
            pending: 'În așteptare',
            unavailable: 'Indisponibilă'
        };
        const startYear = 2026;
        const endYear = 2200;

        const monthLabel = document.getElementById('month-label');
        const calendarGrid = document.getElementById('calendar-grid');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const monthSelect = document.getElementById('month-select');
        const yearSelect = document.getElementById('year-select');
        const dateInput = document.getElementById('desired-date');
        let calendarBox = null;

        function isMobileDateMode() {
            return window.matchMedia('(max-width: 768px)').matches;
        }

        function scrollToCalendar() {
            if (!calendarBox) return;
            calendarBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
            calendarBox.classList.add('highlight-calendar');
            setTimeout(() => calendarBox.classList.remove('highlight-calendar'), 1200);
        }

        function onDateInputMobileClick() {
            scrollToCalendar();
        }

        function onDateInputMobileKeydown(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                scrollToCalendar();
            }
        }

        function applyDateInputMode() {
            if (!dateInput) return;

            if (isMobileDateMode()) {
                dateInput.type = 'text';
                dateInput.readOnly = true;
                dateInput.placeholder = dateInput.value || 'Alege data dorită din calendar';
                dateInput.classList.add('date-input--picker');
                dateInput.addEventListener('click', onDateInputMobileClick);
                dateInput.addEventListener('keydown', onDateInputMobileKeydown);
            } else {
                if (dateInput.type !== 'date') {
                    dateInput.type = 'date';
                }
                dateInput.readOnly = false;
                dateInput.placeholder = '';
                dateInput.classList.remove('date-input--picker');
                dateInput.removeEventListener('click', onDateInputMobileClick);
                dateInput.removeEventListener('keydown', onDateInputMobileKeydown);
            }
        }

        window.matchMedia('(max-width: 768px)').addEventListener('change', applyDateInputMode);

        let activeYear = new Date().getFullYear();
        if (activeYear < startYear) activeYear = startYear;
        if (activeYear > endYear) activeYear = endYear;
        let activeMonth = new Date().getMonth();

        function buildMonthSelectors() {
            monthSelect.innerHTML = monthNames.map((name, index) => {
                return `<option value="${index}">${name}</option>`;
            }).join('');

            let years = '';
            for (let year = startYear; year <= endYear; year++) {
                years += `<option value="${year}">${year}</option>`;
            }
            yearSelect.innerHTML = years;
        }

        function getCellStatus(dateString) {
            return availability[dateString] || 'available';
        }

        function pad(n) {
            return n.toString().padStart(2, '0');
        }

        function formatDate(year, month, day) {
            return `${year}-${pad(month + 1)}-${pad(day)}`;
        }

        function renderCalendar(year, month) {
            const firstDay = new Date(year, month, 1);
            const firstWeekday = firstDay.getDay();
            const emptyCells = (firstWeekday + 6) % 7;
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            const cells = [];
            for (let i = 0; i < emptyCells; i++) {
                cells.push('<div class="calendar-day empty"></div>');
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const dateString = formatDate(year, month, day);
                const status = getCellStatus(dateString);
                const statusClass = ` ${status}`;
                cells.push(
                    `<div class="calendar-day${statusClass}" data-date="${dateString}" data-status="${status}">
                        <div style="font-weight:700;">${day}</div>
                    </div>`
                );
            }

            const headers = [
                '<div class="calendar-day-header">LUN</div>',
                '<div class="calendar-day-header">MAR</div>',
                '<div class="calendar-day-header">MIE</div>',
                '<div class="calendar-day-header">JOI</div>',
                '<div class="calendar-day-header">VIN</div>',
                '<div class="calendar-day-header">SÂM</div>',
                '<div class="calendar-day-header">DUM</div>'
            ].join('');

            calendarGrid.innerHTML = headers + cells.join('');
            monthLabel.textContent = `${monthNames[month]} ${year}`;
            monthSelect.value = month;
            yearSelect.value = year;

            attachDayListeners();
            if (dateInput && dateInput.value) {
                const selectedDay = calendarGrid.querySelector(`.calendar-day[data-date="${dateInput.value}"]`);
                if (selectedDay && !selectedDay.classList.contains('unavailable')) {
                    selectedDay.classList.add('selected');
                }
            }
        }

        function attachDayListeners() {
            const dayElements = calendarGrid.querySelectorAll('.calendar-day:not(.empty)');
            dayElements.forEach(day => {
                day.addEventListener('click', () => {
                    const status = day.dataset.status;
                    if (status === 'unavailable') {
                        return;
                    }

                    dayElements.forEach(d => d.classList.remove('selected'));
                    day.classList.add('selected');
                    if (dateInput) {
                        dateInput.value = day.dataset.date;
                    }
                });
            });
        }

        function changeMonth(delta) {
            let newMonth = activeMonth + delta;
            let newYear = activeYear;

            if (newMonth < 0) {
                newMonth = 11;
                newYear = activeYear - 1;
            }
            if (newMonth > 11) {
                newMonth = 0;
                newYear = activeYear + 1;
            }

            if (newYear < startYear || newYear > endYear) {
                return;
            }

            activeMonth = newMonth;
            activeYear = newYear;
            renderCalendar(activeYear, activeMonth);
        }

        function syncSelectors() {
            monthSelect.value = activeMonth;
            yearSelect.value = activeYear;
        }

        prevBtn.addEventListener('click', () => changeMonth(-1));
        nextBtn.addEventListener('click', () => changeMonth(1));

        monthSelect.addEventListener('change', () => {
            activeMonth = parseInt(monthSelect.value, 10);
            renderCalendar(activeYear, activeMonth);
        });

        yearSelect.addEventListener('change', () => {
            activeYear = parseInt(yearSelect.value, 10);
            renderCalendar(activeYear, activeMonth);
        });

        function initCalendar() {
            buildMonthSelectors();
            calendarBox = document.querySelector('.calendar-box');
            renderCalendar(activeYear, activeMonth);
            applyDateInputMode();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCalendar);
        } else {
            initCalendar();
        }
    </script>
</body>
</html>
