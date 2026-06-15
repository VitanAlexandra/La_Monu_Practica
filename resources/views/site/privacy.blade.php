<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politica de Confidențialitate | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
    <style>
        /* PRIVACY POLICY PAGE */
        
        .privacy-hero {
            background: linear-gradient(135deg, rgba(101, 67, 33, 0.85) 0%, rgba(61, 40, 23, 0.9) 100%);
            padding: 80px 20px;
            text-align: center;
            color: white;
            min-height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .privacy-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 44px;
            color: #fff;
            margin: 0 0 16px 0;
            font-weight: 700;
            line-height: 1.1;
        }

        .privacy-hero p {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: rgba(255, 255, 255, 0.85);
            max-width: 720px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .privacy-content-section {
            background: #FBF7F2;
            padding: 60px 20px;
        }

        .privacy-content-container {
            max-width: 880px;
            margin: 0 auto;
        }

        .privacy-content {
            background: white;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(61, 40, 23, 0.08);
        }

        .privacy-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #3D2817;
            margin: 0 0 24px 0;
            font-weight: 700;
            line-height: 1.3;
        }

        .privacy-content p {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            color: #5B4A3A;
            line-height: 1.8;
            margin: 0 0 18px 0;
        }

        .privacy-content p:last-child {
            margin-bottom: 0;
        }

        .privacy-content .highlight {
            color: #3D2817;
            font-weight: 600;
        }

        .privacy-back-link {
            margin-top: 32px;
            text-align: center;
        }

        .privacy-back-link a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #D4B483;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        .privacy-back-link a:hover {
            color: #3D2817;
        }

        .privacy-back-link i {
            transition: transform 0.3s ease;
        }

        .privacy-back-link a:hover i {
            transform: translateX(-4px);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .privacy-hero {
                padding: 60px 16px;
                min-height: 240px;
            }

            .privacy-hero h1 {
                font-size: 32px;
                margin-bottom: 12px;
            }

            .privacy-hero p {
                font-size: 14px;
            }

            .privacy-content-section {
                padding: 40px 16px;
            }

            .privacy-content {
                padding: 30px 24px;
            }

            .privacy-content h2 {
                font-size: 22px;
                margin-bottom: 18px;
            }

            .privacy-content p {
                font-size: 14px;
                line-height: 1.7;
                margin-bottom: 16px;
            }
        }

        @media (max-width: 480px) {
            .privacy-hero {
                padding: 48px 12px;
                min-height: 200px;
            }

            .privacy-hero h1 {
                font-size: 26px;
                margin-bottom: 10px;
            }

            .privacy-hero p {
                font-size: 13px;
            }

            .privacy-content-section {
                padding: 30px 12px;
            }

            .privacy-content {
                padding: 24px 18px;
            }

            .privacy-content h2 {
                font-size: 20px;
                margin-bottom: 16px;
            }

            .privacy-content p {
                font-size: 13px;
                line-height: 1.65;
                margin-bottom: 14px;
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

    <!-- PRIVACY HERO SECTION -->
    <section class="privacy-hero">
        <div>
            <h1>Politica de Confidențialitate</h1>
            <p>Cum sunt tratate datele dumneavoastră personale</p>
        </div>
    </section>

    <!-- PRIVACY CONTENT SECTION -->
    <section class="privacy-content-section">
        <div class="privacy-content-container">
            <div class="privacy-content">
                <h2>Protejarea datelor dumneavoastră</h2>

                <p>
                    Datele completate în formularul de rezervare sunt folosite <span class="highlight">doar pentru a vă contacta</span> în legătură cu solicitarea transmisă și pentru organizarea evenimentului dumneavoastră.
                </p>

                <p>
                    <span class="highlight">Nu transmitem datele personale</span> către alte persoane sau companii fără acordul dumneavoastră. Informațiile rămân confidențiale și sunt tratate cu discreție.
                </p>

                <p>
                    Datele pot include:
                    <br>• Numele dumneavoastră
                    <br>• Numărul de telefon
                    <br>• Adresa de email
                    <br>• Data și tipul evenimentului
                    <br>• Detaliile și comentariile transmise în formular
                </p>

                <p>
                    <span class="highlight">Prin trimiterea formularului</span>, confirmați că sunteți de acord ca echipa La Monu să vă contacteze pentru detalii suplimentare despre rezervare, ofertă și organizarea evenimentului.
                </p>

                <p>
                    Dacă aveți orice întrebări despre modul în care sunt tratate datele dumneavoastră, nu ezitați să ne contactați prin intermediul formularului de contact sau la numărul de telefon {{ $siteSettings['phone'] ?? '+37369739308' }}.
                </p>

                <div class="privacy-back-link">
                    <a href="{{ route('site.reservations') }}">
                        <i class="fas fa-arrow-left"></i>
                        Înapoi la formularul de rezervare
                    </a>
                </div>
            </div>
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
