<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evenimente | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('events_hero', 'images/hero/fon_img4.JPG')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
    <style>
        /* EVENIMENTE PAGE STYLES */
        
        /* EVENT TYPES SECTION */
        .events-type-section {
            background: #F5F3EF;
            padding: 60px 20px;
        }

        .events-type-section .section-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .events-type-section .section-header h2 {
            font-size: 36px;
            line-height: 1.1;
            margin-top: 12px;
        }

        .events-type-section .section-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: #666;
            line-height: 1.75;
            max-width: 760px;
            margin: 0 auto;
            margin-top: 14px;
        }

        .events-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .event-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: center;
            justify-items: start;
            margin-bottom: 36px;
            padding: 20px 30px;
            background: white;
            border: 1px solid #D4B483;
            border-radius: 4px;
            min-height: 260px;
            transition: all 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .event-row:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(61, 40, 23, 0.12);
            border-color: #C9A570;
        }

        .event-row.reverse {
            direction: rtl;
        }

        .event-row.reverse > * {
            direction: ltr;
        }

        .event-image {
            width: 100%;
            height: 320px;
            overflow: hidden;
            border-radius: 2px;
            flex-shrink: 0;
        }

        .event-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .event-content {
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
            gap: 18px;
        }

        .event-content h3 {
            font-size: 32px;
            font-family: 'Playfair Display', serif;
            color: #3D2817;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .event-content p {
            font-size: 16px;
            line-height: 1.65;
            color: #8a6b55;
            margin-bottom: 18px;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            max-width: 100%;
        }

        .event-btn {
            display: inline-block;
            padding: 11px 26px;
            border: 1px solid #D4B483;
            background: transparent;
            color: #3D2817;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: capitalize;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            width: fit-content;
        }

        .event-btn:hover {
            background: #3D2817;
            color: #D4B483;
            transform: translateY(-2px);
        }

        /* EVENTS QUOTE BANNER */
        .events-quote-banner {
            background: linear-gradient(rgba(101, 67, 33, 0.75), rgba(101, 67, 33, 0.75)), url('{{ asset("images/hero/fon_img4.JPG") }}') center/cover;
            padding: 76px 20px;
            text-align: center;
            color: white;
            position: relative;
            z-index: 1;
        }

        .events-quote-banner-content {
            max-width: 760px;
            margin: 0 auto;
        }

        .events-quote-banner h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px;
            font-weight: 700;
            margin: 0 0 16px 0;
            line-height: 1.1;
        }

        .events-quote-banner p {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            margin: 0;
            opacity: 0.95;
        }

        .hero-content.hero-quote {
            max-width: 720px;
            margin: 0;
            padding: 0 20px;
            margin-left: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            min-height: 100%;
            text-align: left;
        }

        .hero-content.hero-quote .hero-label {
            margin-bottom: 18px;
        }

        .hero-content.hero-quote .hero-title {
            margin: 0;
            line-height: 1.1;
        }

        .hero-content.hero-quote .hero-note {
            margin-top: 22px;
            max-width: 640px;
            color: #fff;
            font-size: 18px;
            line-height: 1.8;
        }

        @media (max-width: 1024px) {
            .event-row {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 18px;
                min-height: auto;
            }

            .event-row:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 28px rgba(61, 40, 23, 0.1);
            }

            .event-row.reverse {
                direction: ltr;
            }

            .event-image {
                height: 300px;
            }

            .event-content h3 {
                font-size: 28px;
                margin-bottom: 10px;
            }

            .event-content p {
                margin-bottom: 15px;
            }

            .events-type-section .section-header h2,
            .events-quote-banner h2 {
                font-size: 36px;
            }

            .events-type-section,
            .events-quote-banner {
                padding: 50px 18px;
            }
        }

        @media (max-width: 768px) {
            .events-type-section,
            .events-quote-banner {
                padding: 34px 16px;
            }

            .event-row {
                gap: 16px;
                padding: 18px;
                margin-bottom: 28px;
                min-height: auto;
            }

            .event-row:hover {
                transform: translateY(-2px);
            }

            .event-image {
                height: 260px;
                order: -1;
            }

            .event-content {
                padding: 0;
            }

            .event-content h3 {
                font-size: 24px;
                margin-bottom: 8px;
            }

            .event-content p {
                font-size: 14px;
                line-height: 1.6;
                margin-bottom: 14px;
            }

            .event-btn {
                padding: 10px 20px;
                font-size: 11px;
            }

            .events-type-section .section-header h2,
            .events-quote-banner h2 {
                font-size: 32px;
            }

            .events-quote-banner p {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .events-type-section,
            .events-quote-banner {
                padding: 26px 12px;
            }

            .event-row {
                gap: 12px;
                padding: 14px;
                margin-bottom: 22px;
            }

            .event-image {
                height: 220px;
            }

            .event-content h3 {
                font-size: 20px;
                margin-bottom: 6px;
            }

            .event-content p {
                font-size: 13px;
                line-height: 1.5;
                margin-bottom: 12px;
            }

            .event-btn {
                padding: 9px 18px;
                font-size: 10px;
            }

            .events-quote-banner h2 {
                font-size: 28px;
            }

            .events-quote-banner p {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER / NAVBAR -->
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
            </nav>

            <a href="{{ route('site.reservations') }}" class="nav-btn">PROGRAMEAZĂ O VIZITĂ</a>

            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    @include('site.partials.hero', [
        'id' => 'events-hero',
        'image' => site_image('events_hero', 'images/hero/fon_img4.JPG'),
        'label' => 'MOMENTE CARE RĂMÂN PESTE ANI',
        'title' => '„Peste ani, nu îți vei aminti fiecare detaliu.<br>Îți vei aminti cum te-ai simțit.”',
        'note' => 'La Monu creează cadrul în care emoțiile devin amintiri de neuitat.'
    ])

    <!-- EVENT TYPES SECTION -->
    <section class="events-type-section">
        <div class="section-header">
            <p class="section-label">EVENIMENTE</p>
            <h2>Alege tipul de eveniment și descoperă detaliile</h2>
            <p class="section-subtitle">Alege tipul de eveniment și descoperă detaliile care te ajută să planifici evenimentul perfect.</p>
        </div>

        <div class="events-container">
            @php
                $eventAnchors = [
                    'nunta' => 'nunta',
                    'cununicie' => 'cumetrie',
                    'petrecere-privata' => 'petreceri-private',
                    'eveniment-corporate' => 'corporate',
                    'sesiune-foto' => 'sesiuni-foto',
                ];
            @endphp
            @forelse($eventTypes as $eventType)
                @php
                    $anchorId = $eventAnchors[$eventType->slug] ?? $eventType->slug;
                @endphp
                <div id="{{ $anchorId }}" class="event-row {{ $loop->iteration % 2 === 0 ? 'reverse' : '' }}">
                    <div class="event-image">
                        @if($eventType->image_path)
                            <img src="{{ asset($eventType->image_path) }}" alt="{{ $eventType->name }}" loading="lazy" decoding="async">
                        @else
                            <img src="{{ asset('images/hero/fon_img4.JPG') }}" alt="{{ $eventType->name }}">
                        @endif
                    </div>
                    <div class="event-content">
                        <h3>{{ $eventType->name }}</h3>
                        <p>{{ $eventType->description }}</p>
                        <a href="{{ $eventType->button_link ?: route('site.reservations', ['tip' => $eventType->slug]) }}" class="event-btn">{{ $eventType->button_text ?: 'Vezi detalii' }}</a>
                    </div>
                </div>
            @empty
                <p class="no-event-types">Momentan nu sunt tipuri de evenimente disponibile.</p>
            @endforelse
        </div>
    </section>

    <!-- EVENTS QUOTE BANNER -->
    <section class="events-quote-banner">
        <div class="events-quote-banner-content">
            <span class="small-label">MOMENTE CARE RĂMÂN PESTE ANI</span>
            <h2>„Peste ani, nu îți vei aminti fiecare detaliu.<br>Îți vei aminti cum te-ai simțit.”</h2>
            <p>La Monu creează cadrul în care emoțiile devin amintiri de neuitat.</p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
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
                    <li><a href="/evenimente">Evenimente</a></li>
                    <li><a href="/galerie">Galerie</a></li>
                    <li><a href="/rezervari">Rezervări</a></li>
                    <li><a href="/contact">Contact</a></li>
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
</body>
</html>
