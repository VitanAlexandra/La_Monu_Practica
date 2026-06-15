<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicii | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('services_hero', 'images/hero/fon_img3.JPG')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
    <style>
        /* SERVICII PAGE STYLES */
        /* Tweak: slightly smaller hero headings for balance (only for services page) */
        .services-direct-section .section-header h2,
        .services-partners-section .section-header h2 {
            font-family: 'Cormorant Garamond', serif;
            /* slightly reduced size but still elegant */
            font-size: clamp(28px, 4.6vw, 48px);
            line-height: 1.08;
            margin: 6px 0 0 0;
            color: #7A624B; /* keep existing elegant color */
            font-weight: 700;
        }
        
        /* DIRECT SERVICES SECTION */
        .services-direct-section {
            background: #F5F3EF;
            padding: 50px 20px;
        }

        .services-direct-section .section-header {
            margin-bottom: 32px;
        }

        .services-direct-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-subtitle {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: #666;
            line-height: 1.6;
            margin-top: 16px;
        }

        .services-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            margin-bottom: 40px;
        }

        .service-card-direct {
            background: #FFFDF8;
            border: 1px solid #E8DCC8;
            border-radius: 4px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .service-card-direct:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: #D4B483;
            transform: translateY(-4px);
        }

        .service-card-direct-icon {
            width: 100%;
            min-height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px 16px 8px;
            background: #FFFDF8;
        }

        /* Larger circular icon / image with subtle brand background */
        .service-card-direct-icon img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            display: block;
            border-radius: 50%;
            border: 1px solid rgba(212,180,131,0.18);
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
            background: #FFFDF8;
        }

        .service-card-direct-icon i,
        .service-card-direct-icon-text {
            font-size: 52px;
            color: #6d523d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(212,180,131,0.10); /* subtle brand-tinted circle */
            border: 1px solid rgba(212,180,131,0.12);
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        }

        .service-card-direct-content {
            padding: 14px 18px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 16px; /* increased spacing between icon and title */
        }

        .service-card-direct h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 19px;
            font-weight: 700;
            color: #513a2a;
            margin: 0;
            letter-spacing: 0.01em;
        }

        .service-card-direct p {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: #8a6b55;
            line-height: 1.65;
            font-weight: 400;
            margin: 0;
            max-width: 320px;
        }

        /* THIRD PARTY SERVICES SECTION */
        .services-partners-section {
            background: #FFFDF8;
            padding: 80px 20px;
        }

        .services-partners-section .section-header {
            margin-bottom: 60px;
        }

        .services-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
            margin-bottom: 25px;
        }

        .service-card-partner {
            background: #F5F3EF;
            border: 1px solid #E8DCC8;
            border-radius: 4px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .service-card-partner:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: #D4B483;
            transform: translateY(-4px);
        }

        .service-card-partner img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            display: block;
        }

        .service-card-partner-content {
            padding: 22px 18px;
            text-align: center;
        }

        .service-card-partner h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 600;
            color: #1B1814;
            margin: 0 0 10px 0;
        }

        .service-card-partner p {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: #8a6b55;
            line-height: 1.65;
            font-weight: 400;
            margin: 0;
            max-width: 320px;
        }

        /* SERVICES NOTE */
        .services-note {
            background: #FFFDF8;
            border: 1px solid #E8DCC8;
            border-radius: 4px;
            padding: 22px;
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #666;
            line-height: 1.8;
        }

        /* CTA SECTION FOR SERVICES */
        .cta-services {
            background: linear-gradient(rgba(61,40,23,0.6), rgba(61,40,23,0.45)), url('{{ asset("images/hero/fon_img3.JPG") }}') center/cover;
            padding: 42px 20px;
            text-align: center;
            color: #F5EBDD; /* ivory/beige */
            position: relative;
            z-index: 1;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .cta-services-content {
            max-width: 820px;
            margin: 0 auto;
            text-align:center;
        }

        .cta-services h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            font-weight: 700;
            margin: 0 0 8px 0;
            color: #F5EBDD;
        }

        .cta-desc {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            margin: 0 0 14px 0;
            opacity: 0.95;
            color: #F3E6D6;
            line-height:1.5;
        }

        .cta-quote {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-style: italic;
            color: #F7EDE0;
            margin: 6px auto 0 auto;
            max-width: 760px;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .services-grid-4 {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .services-grid-3 {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .cta-services h2 {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .services-direct-section,
            .services-partners-section {
                padding: 50px 15px;
            }

            .services-grid-4 {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .services-grid-3 {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .service-card-direct-icon img,
            .service-card-partner img {
                max-height: 120px;
            }

            .cta-services {
                padding: 48px 20px;
            }

            .cta-services h2 {
                font-size: 26px;
            }

            .cta-services p {
                font-size: 14px;
            }

            .services-note {
                padding: 20px;
                font-size: 13px;
            }

            .services-direct-section .section-header,
            .services-partners-section .section-header {
                margin-bottom: 40px;
            }

            .services-direct-section .section-header h2,
            .services-partners-section .section-header h2 {
                font-size: 32px;
            }
        }

        @media (max-width: 480px) {
            .services-direct-section,
            .services-partners-section {
                padding: 40px 12px;
            }

            .services-grid-4,
            .services-grid-3 {
                gap: 15px;
            }

            .service-card-direct-icon img,
            .service-card-partner img {
                max-height: 100px;
            }

            .service-card-direct-content,
            .service-card-partner-content {
                padding: 20px 15px;
            }

            .service-card-direct h3,
            .service-card-partner h3 {
                font-size: 18px;
            }

            .cta-services h2 {
                font-size: 20px;
            }

            .cta-services .btn-cta {
                padding: 12px 28px;
                font-size: 12px;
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

    <!-- HERO SECTION - SERVICII -->
    @include('site.partials.hero', [
        'id' => 'services-hero',
        'image' => site_image('services_hero', 'images/hero/fon_img3.JPG'),
        'label' => 'SERVICII',
        'title' => 'Detalii care<br>completează experiența',
        'subtitle' => 'Un eveniment frumos se simte în ansamblu, dar se ține minte prin detalii. La Monu îți oferă opțiuni care adaugă confort, gust și rafinament experienței invitaților tăi.',
    ])

    <!-- SERVICII OFERITE DIRECT DE LOCAȚIE -->
    <section class="services-direct-section">
        <div class="services-direct-container">
            <div class="section-header">
                <p class="section-label">SERVICII OFERITE DIRECT DE LOCAȚIE</p>
                <h2>Confort și rafinament, oferite de noi</h2>
            </div>

            <div class="services-grid-4">
                @forelse($services as $service)
                    @php
                        $iconCode = trim($service->icon_code ?? $service->icon ?? '');
                        $showIconClass = $iconCode && preg_match('/\b(fa[srldb]?|fab|fad|fal|far)\b|\bfa-/i', $iconCode);
                    @endphp
                    <div class="service-card-direct">
                        <div class="service-card-direct-icon">
                            @if($service->image_path)
                                <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}" loading="lazy" decoding="async">
                            @elseif($showIconClass)
                                <i class="{{ $iconCode }}" aria-hidden="true"></i>
                            @elseif($iconCode)
                                <span class="service-card-direct-icon-text">{{ $iconCode }}</span>
                            @else
                                <img src="{{ asset('images/gallery/g1.JPG') }}" alt="{{ $service->title }}" loading="lazy" decoding="async">
                            @endif
                        </div>
                        <div class="service-card-direct-content">
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="service-card-direct">
                        <div class="service-card-direct-content">
                            <h3>Nu există servicii disponibile</h3>
                            <p>Adaugă servicii din panoul de administrare pentru a le afișa aici.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- SERVICII PRIN CONTRACTORI TERȚI -->
    <section class="services-partners-section">
        <div class="services-direct-container">
            <div class="section-header">
                <p class="section-label">SERVICII DISPONIBILE PRIN CONTRACTORI TERȚI</p>
                <h2>Servicii speciale pentru momente memorabile</h2>
                <p class="section-subtitle">Pentru anumite servicii speciale, colaborăm sau putem facilita legătura cu contractori terți, în funcție de stilul și nevoile evenimentului tău.</p>
            </div>

            <div class="services-grid-3">
                @forelse($thirdPartyServices as $service)
                    <div class="service-card-partner">
                        @if($service->image_path)
                            <img src="{{ asset($service->image_path) }}" alt="{{ $service->title }}" loading="lazy" decoding="async">
                        @else
                            <div style="width: 100%; height: 200px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; color: #999;">Fără imagine</div>
                        @endif
                        <div class="service-card-partner-content">
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->description }}</p>
                        </div>
                    </div>
                @empty
                    <p style="grid-column: 1 / -1; text-align: center; color: #999; padding: 40px 20px;">
                        Servicii prin contractori terți vor fi disponibile în curând.
                    </p>
                @endforelse
            </div>

            <!-- Services Note -->
            <div class="services-note">
                Serviciile prin contractori terți se discută individual, în funcție de disponibilitate, buget și conceptul evenimentului.
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-services">
        <div class="cta-services-content">
            <h2>Hai să discutăm despre evenimentul tău!</h2>
            <p class="cta-desc">O vizită la La Monu îți arată mai mult decât poze: îți arată atmosfera, grădina, sala și felul în care poate arăta evenimentul tău aici.</p>
            <blockquote class="cta-quote">„Cele mai frumoase evenimente nu se măsoară în ore, ci în emoțiile care rămân peste ani.”</blockquote>
        </div>
    </section>

    <!-- FOOTER -->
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
