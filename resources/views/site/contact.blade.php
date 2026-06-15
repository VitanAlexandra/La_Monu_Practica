<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('contact_hero', 'images/hero/hero_4.JPG')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
    <style>
        /* CONTACT PAGE COMPACT DESIGN */
        
        .contact-info-section {
            background: #F8F4EE;
            padding: 45px 24px;
        }

        .contact-info-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-info-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .contact-info-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #3D2817;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .contact-info-line {
            width: 50px;
            height: 1px;
            background: #D4B483;
            margin: 0 auto;
        }

        .contact-info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px;
            margin-top: 38px;
        }

        .contact-info-card {
            text-align: center;
            padding: 20px 12px;
        }

        .contact-icon {
            width: 54px;
            height: 54px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #D4B483;
            border-radius: 50%;
            font-size: 20px;
            color: #3D2817;
        }

        .contact-info-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #3D2817;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .contact-info-card p {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #5B4A3A;
            line-height: 1.6;
            margin: 0;
        }

        .contact-info-card p a {
            color: #3D2817;
            text-decoration: none;
            transition: color 0.3s;
        }

        .contact-info-card p a:hover {
            color: #D4B483;
        }

        /* SOCIAL SECTION */
        .social-section {
            background: rgba(61, 40, 23, 0.94);
            padding: 40px 24px;
        }

        .social-container {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .social-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: white;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .social-line {
            width: 50px;
            height: 1px;
            background: #D4B483;
            margin: 0 auto 32px;
        }

        .social-icons-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px;
            max-width: 500px;
            margin: 0 auto;
        }

        .social-icon-card a {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .social-icon-circle {
            width: 54px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #D4B483;
            border-radius: 50%;
            font-size: 20px;
            color: #D4B483;
            transition: all 0.3s ease;
        }

        .social-icon-card a:hover .social-icon-circle {
            background: #D4B483;
            color: #3D2817;
            transform: translateY(-3px);
        }

        .social-icon-card p {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: white;
            margin: 0;
            font-weight: 600;
        }

        /* MAP SECTION */
        .map-section {
            background: #F8F4EE;
            padding: 45px 24px;
        }

        .map-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .map-text {
            max-width: 500px;
        }

        .map-label {
            font-size: 11px;
            letter-spacing: 1.5px;
            color: #D4B483;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }

        .map-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #3D2817;
            line-height: 1.2;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .map-description {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            line-height: 1.7;
            color: #5B4A3A;
            margin-bottom: 20px;
        }

        .map-button {
            display: inline-block;
            padding: 12px 28px;
            background: #3D2817;
            color: white;
            border: 1px solid #3D2817;
            border-radius: 24px;
            font-size: 12px;
            letter-spacing: 1.2px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .map-button:hover {
            background: white;
            color: #3D2817;
        }

        .map-embed-wrapper {
            position: relative;
            width: 100%;
            height: 320px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(212, 180, 131, 0.2);
            box-shadow: 0 10px 30px rgba(61, 40, 23, 0.08);
        }

        .map-embed-wrapper iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .contact-info-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .map-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .map-embed-wrapper {
                height: 280px;
            }
        }

        @media (max-width: 768px) {
            .contact-info-section,
            .social-section,
            .map-section {
                padding: 35px 16px;
            }

            .contact-info-grid {
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .contact-info-header h2,
            .social-header h2,
            .map-title {
                font-size: 26px;
            }

            .social-icons-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .map-embed-wrapper {
                height: 240px;
            }
        }

        @media (max-width: 576px) {
            .contact-info-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .contact-info-header h2,
            .social-header h2,
            .map-title {
                font-size: 22px;
            }

            .social-icons-grid {
                grid-template-columns: 1fr 1fr;
            }

            .map-embed-wrapper {
                height: 200px;
            }
        }

        /* (no page-specific overrides; rely on global site.css for navbar/hero) */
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
                <a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">CONTACT</a>
            </nav>

            <a href="{{ route('site.reservations') }}" class="nav-btn">PROGRAMEAZĂ O VIZITĂ</a>

            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <!-- HERO -->
    @include('site.partials.hero', [
        'id' => 'contact-hero',
        'image' => site_image('contact_hero', 'images/hero/hero_4.JPG'),
        'label' => 'CONTACT',
        'title' => 'CONTACT',
        'subtitle' => 'Suntem aici pentru a răspunde întrebărilor tale și pentru a te ajuta să organizezi evenimentul perfect.'
    ])

    <section class="contact-info-section">
        <div class="contact-info-container">
            <div class="contact-info-header">
                <h2>CONTACT</h2>
                <div class="contact-info-line"></div>
            </div>
            <div class="contact-info-grid">
                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>TELEFON</h3>
                    <p><a href="tel:{{ str_replace([' ', '(', ')', '-'], '', $siteSettings['phone'] ?? '0777 123 456') }}">{{ $siteSettings['phone'] ?? '0777 123 456' }}</a></p>
                </div>

                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>EMAIL</h3>
                    <p><a href="mailto:{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}">{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}</a></p>
                </div>

                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>ADRESĂ</h3>
                    <p>{{ $siteSettings['address'] ?? 'Satul Cociulia, raionul Dubăsari' }}</p>
                </div>

                <div class="contact-info-card">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>PROGRAM</h3>
                    <p>{!! nl2br(e($siteSettings['schedule'] ?? 'Luni – Duminică: 09:00 – 22:00')) !!}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- URMĂREȘTE-NE -->
    <section class="social-section">
        <div class="social-container">
            <div class="social-header">
                <h2>URMĂREȘTE-NE</h2>
                <div class="social-line"></div>
            </div>

            <div class="social-icons-grid">
                <div class="social-icon-card">
                    <a href="https://www.facebook.com/restaurantlamonu/" target="_blank" rel="noopener noreferrer">
                        <div class="social-icon-circle">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <p>Facebook</p>
                    </a>
                </div>

                <div class="social-icon-card">
                    <a href="https://www.instagram.com/lamonu.md" target="_blank" rel="noopener noreferrer">
                        <div class="social-icon-circle">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <p>Instagram</p>
                    </a>
                </div>

                <div class="social-icon-card">
                    <a href="https://wa.me/37369739308" target="_blank" rel="noopener noreferrer">
                        <div class="social-icon-circle">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <p>WhatsApp</p>
                    </a>
                </div>

                <div class="social-icon-card">
                    <a href="https://maps.app.goo.gl/crXYnj3BpQCWqDhV9" target="_blank" rel="noopener noreferrer">
                        <div class="social-icon-circle">
                            <i class="fas fa-globe"></i>
                        </div>
                        <p>Hartă</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- HARTĂ -->
    <section class="map-section">
        <div class="map-container">
            <div class="map-text">
                <span class="map-label">UN LOC DE POVESTE</span>
                <h2 class="map-title">La Monu în Cociulia</h2>
                <p class="map-description">La aproximativ 110 km de Chișinău, într-o zonă liniștită și accesibilă, perfectă pentru evenimente memorabile.</p>
                <a href="https://maps.app.goo.gl/crXYnj3BpQCWqDhV9" target="_blank" class="map-button">VEZI PE HARTĂ</a>
            </div>

            <div class="map-embed-wrapper">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2878.4783789405047!2d28.258333!3d47.806667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40c695c5e5e5e5e5%3A0x5e5e5e5e5e5e5e5e!2sSatul%20Cociulia%2C%20Dub%C4%83sari!5e0!3m2!1sro!2smd!4v1234567890" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
                    <a href="https://www.instagram.com/lamonu.md" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@lamonu1" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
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
                <h4>CONTACT RAPID</h4>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-phone"></i> TELEFON</p>
                    <p><a href="tel:{{ str_replace([' ', '(', ')', '-'], '', $siteSettings['phone'] ?? '0777 123 456') }}">{{ $siteSettings['phone'] ?? '0777 123 456' }}</a></p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-envelope"></i> EMAIL</p>
                    <p><a href="mailto:{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}">{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}</a></p>
                </div>
            </div>

            <div class="footer-column">
                <h4>PROGRAM & LOCAȚIE</h4>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-map-marker-alt"></i> ADRESĂ</p>
                    <p>{{ $siteSettings['address'] ?? 'Satul Cociulia, raionul Dubăsari' }}</p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-clock"></i> PROGRAM</p>
                    <p>{!! nl2br(e($siteSettings['schedule'] ?? 'Luni – Duminică: 09:00 – 22:00')) !!}</p>
                </div>
            </div>

            <div class="footer-column">
                <h4>LOCAȚIE</h4>
                <div class="location-map-wrapper">
                    <a href="https://maps.app.goo.gl/crXYnj3BpQCWqDhV9" target="_blank" rel="noopener noreferrer" style="display:block;">
                        <iframe class="location-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2878.4783789405047!2d28.258333!3d47.806667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40c695c5e5e5e5e5%3A0x5e5e5e5e5e5e5e5e!2sSatul%20Cociulia%2C%20Dub%C4%83sari!5e0!3m2!1sro!2smd!4v1234567890" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 La Monu. Toate drepturile rezervate.</p>
        </div>
    </footer>

    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
