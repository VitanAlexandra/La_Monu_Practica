<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LA MONU | Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('home_hero', 'images/hero/fon_img.jpg')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/gallery-overrides.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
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

    <!-- HERO SECTION -->
    @include('site.partials.hero', [
        'id' => 'home',
        'image' => site_image('home_hero', 'images/hero/fon_img.jpg'),
        'titleTag' => 'h2',
        'label' => null,
        'title' => 'Locul unde<br>evenimentul tău<br>prinde viață',
        'subtitle' => 'Eleganță. Rafinament. Experiențe memorabile.<br>Transformăm fiecare eveniment într-o poveste unică.',
        'note' => 'Vino să vezi locația, grădina și atmosfera înainte să alegi data evenimentului tău.'
    ])

    <!-- DESPRE LOCAȚIE -->
    <section class="about-location" id="about">
        <div class="about-container">
                <div class="about-image">
                <img src="{{ asset('images/hero/hero_2.JPG') }}" alt="Locația">
            </div>

            <div class="about-content">
                <p class="section-label">DESPRE LOCAȚIE</p>
                <h2>O locație cu eleganță, verdeață și suflet</h2>
                <p class="about-text">La Monu este creată pentru evenimente care au nevoie de frumusețe, liniște și atenție la detalii. Grădina verde și spațioasă oferă cadrul natural perfect, iar atmosfera caldă și primitoare transformă fiecare moment într-o amintire de neuitat.</p>
                <a href="{{ route('site.about') }}" class="btn btn-luxury">AFLĂ MAI MULTE</a>
                <p class="about-tagline">Momente de suflet, în fiecare clipă.</p>
            </div>
        </div>
        <img class="about-ornament" src="{{ asset('images/menu/ornament.svg') }}" alt="Ornament decorativ">
        <img class="floral-ornament" src="{{ asset('images/hero/ornament.png') }}" alt="Ornament">
    </section>

    <!-- BENEFICII -->
    <section class="benefits" id="benefits">
        <div class="section-header">
            <p class="section-label">DE CE LA MONU</p>
            <h2>Mai mult decât o sală.<br>O experiență completă.</h2>
        </div>

        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="icon-wrap">
                    <i data-lucide="gem"></i>
                </div>
                <h3>Un singur eveniment</h3>
                <p>Toată locația și atenția echipei sunt dedicate exclusiv evenimentului vostru.</p>
            </div>

            <div class="benefit-card">
                <div class="icon-wrap">
                    <i data-lucide="leaf"></i>
                </div>
                <h3>Grădină spațioasă</h3>
                <p>Un cadru verde și aerisit pentru momente elegante, relaxare și fotografii memorabile.</p>
            </div>

            <div class="benefit-card">
                <div class="icon-wrap">
                    <i data-lucide="sparkles"></i>
                </div>
                <h3>Atmosferă elegantă</h3>
                <p>Lumini calde, decor rafinat și o atmosferă care se simte primitoare din primul moment.</p>
            </div>

            <div class="benefit-card">
                <div class="icon-wrap">
                    <i data-lucide="car"></i>
                </div>
                <h3>Parcare privată</h3>
                <p>Confort și acces ușor pentru invitați, aproape de locație și de eveniment.</p>
            </div>

            <div class="benefit-card">
                <div class="icon-wrap">
                    <i data-lucide="message-circle"></i>
                </div>
                <h3>Comunicare eficientă</h3>
                <p>Răspunsuri clare, sprijin și atenție la fiecare detaliu important.</p>
            </div>

            <div class="benefit-card">
                <div class="icon-wrap">
                    <i data-lucide="heart"></i>
                </div>
                <h3>Grijă reală</h3>
                <p>Fiecare eveniment este organizat cu implicare, atenție și respect pentru invitați.</p>
            </div>
        </div>

        <a href="{{ route('site.reservations') }}" class="btn btn-primary">PROGRAMEAZĂ O VIZITĂ</a>
    </section>

    <style>
        .benefits .btn.btn-primary {
            color: #5a3a28 !important;
        }

        /* Event and Service Descriptions */
        .event-card p {
            color: #8a6b55 !important;
            font-size: 16px !important;
            line-height: 1.55 !important;
            font-weight: 400 !important;
            max-width: 235px !important;
            min-height: 112px !important;
            margin: 0 auto 18px !important;
            text-align: center;
            display: flex !important;
            align-items: flex-start !important;
            justify-content: center !important;
        }

        .event-card h3 {
            min-height: 56px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            margin-bottom: 14px !important;
        }

        .service-item .service-text p {
            color: #8a6b55;
            font-size: 16px;
            line-height: 1.65;
            font-weight: 400;
            max-width: 320px;
            margin-top: 6px;
            text-align: left;
        }
    </style>

    <div class="section-divider" aria-hidden="true"></div>

    <!-- GALERIE -->
    <section class="gallery-section" id="gallery" style="background:#f8f4ee; padding:50px 24px 45px;">
        <div class="gallery-container">
            <div class="gallery-content">

                <!-- Left: Text -->
                <div class="gallery-text">
                    <div class="gallery-subtitle">GALERIE</div>

                    <h2 class="gallery-title">
                        Privește atmosfera La Monu
                    </h2>

                    <p class="gallery-description">
                        Imaginile surprind lumina, eleganța și detaliile care dau tonul evenimentului.
                        Descoperă câteva cadre și imaginează-ți cum ar putea arăta aici ziua ta specială.
                    </p>

                    <a href="{{ route('site.gallery') }}" class="gallery-button">VEZI GALERIA</a>
                </div>

                <!-- Right: 4 images in a row -->
                <div class="gallery-images gallery-images-grid">
                    @php $galleryCount = $homeGalleries->count(); @endphp

                    @forelse($homeGalleries->take(4) as $galleryItem)
                        <div class="gallery-img">
                            <img src="{{ asset($galleryItem->image) }}" alt="{{ $galleryItem->title }}" loading="lazy" decoding="async">
                        </div>
                    @empty
                        <p class="gallery-empty-text">Galeria noastră foto va fi disponibilă în curând.</p>
                    @endforelse

                    @if($galleryCount > 0 && $galleryCount < 4)
                        @for($i = $galleryCount; $i < 4; $i++)
                            <div class="gallery-img">
                                <img src="{{ asset($homeGalleries->first()->image) }}" alt="Galerie" loading="lazy" decoding="async">
                            </div>
                        @endfor
                    @endif
                </div>

            </div>
        </div>
    </section>

    <!-- EVENIMENTE -->
    <section class="events" id="events">
        <div class="section-header">
            <p class="section-label">EVENIMENTE</p>
            <h2>Evenimente create cu grijă,<br>indiferent de ocazie</h2>
        </div>

        <div class="events-grid">
            <div class="event-card">
                <div class="event-icon">
                    <i class="fas fa-heart" aria-hidden="true"></i>
                </div>
                <h3>Nunți</h3>
                <p>Pentru ziua în care fiecare detaliu contează. Eleganță, emoție și momente care rămân în suflete.</p>
                <a href="/evenimente#nunta" class="event-link">DETALII NUNTĂ →</a>
            </div>

            <div class="event-card">
                <div class="event-icon">
                    <i class="fas fa-users" aria-hidden="true"></i>
                </div>
                <h3>Cumetrii</h3>
                <p>Atmosferă caldă și primitoare pentru un eveniment de familie de neuitat.</p>
                <a href="/evenimente#cumetrie" class="event-link">DETALII CUMETRIE →</a>
            </div>

            <div class="event-card">
                <div class="event-icon">
                    <i class="fas fa-glass-cheers" aria-hidden="true"></i>
                </div>
                <h3>Petreceri private</h3>
                <p>Aniversări, reuniuni sau seri speciale alături de cei dragi, într-un cadru elegant și relaxat.</p>
                <a href="/evenimente#petreceri-private" class="event-link">DETALII PETRECERE →</a>
            </div>

            <div class="event-card">
                <div class="event-icon">
                    <i class="fas fa-briefcase" aria-hidden="true"></i>
                </div>
                <h3>Evenimente corporate</h3>
                <p>Un cadru diferit de agitația orașului, ideal pentru echipe, parteneri și clienți.</p>
                <a href="/evenimente#corporate" class="event-link">DETALII CORPORATE →</a>
            </div>

            <div class="event-card">
                <div class="event-icon">
                    <i class="fas fa-camera" aria-hidden="true"></i>
                </div>
                <h3>Sesiuni foto</h3>
                <p>Grădina și spațiile noastre sunt decorul perfect pentru amintiri frumoase.</p>
                <a href="/evenimente#sesiuni-foto" class="event-link">DETALII SESIUNI FOTO →</a>
            </div>
        </div>
    </section>

    <!-- SERVICII -->
    <section class="services" id="services">
        <div class="services-inner">
            <div class="section-header">
                <p class="section-label">SERVICII</p>
                <h2>Detalii care completează experiența</h2>
            </div>

            <div class="services-container">
                <div class="services-column">
                    <h3>SERVICII OFERITE DE LA MONU</h3>
                    <div class="services-grid">
                        <div class="service-item">
                            <div class="service-icon"><i class="fas fa-cocktail" aria-hidden="true"></i></div>
                            <div class="service-text">
                                <h4>Cocktail Bar</h4>
                                <p>Un colț elegant care dă tonul serii și adaugă stil evenimentului.</p>
                            </div>
                        </div>
                        <div class="service-item">
                            <div class="service-icon"><i class="fas fa-cheese" aria-hidden="true"></i></div>
                            <div class="service-text">
                                <h4>Bar sărat</h4>
                                <p>O alegere practică și rafinată pentru momentele de întâmpinare.</p>
                            </div>
                        </div>
                        <div class="service-item">
                            <div class="service-icon"><i class="fas fa-candy-cane"></i></div>
                            <div class="service-text">
                                <h4>Cafea și ceai</h4>
                                <p>Selecție de cafea proaspătă și ceaiuri aromate pentru confortul invitaților.</p>
                            </div>
                        </div>
                        <div class="service-item">
                            <div class="service-icon"><i class="fas fa-tint" aria-hidden="true"></i></div>
                            <div class="service-text">
                                <h4>Băuturi nealcoolice</h4>
                                <p>Apă, sucuri, cola și alte opțiuni pentru confortul invitaților.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="services-column">
                    <h3>SERVICII PRIN PARTENERI</h3>
                    <div class="services-grid">
                        <div class="service-item">
                            <div class="service-icon"><i class="fas fa-candy-cane"></i></div>
                            <div class="service-text">
                                <h4>Bar dulce</h4>
                                <p>Delicatețe și culoare pentru un plus de rafinament.</p>
                            </div>
                        </div>
                        <div class="service-item">
                            <div class="service-icon"><i class="fas fa-birthday-cake" aria-hidden="true"></i></div>
                            <div class="service-text">
                                <h4>Tortul miresei</h4>
                                <p>Moment central al serii, creat după preferințele voastre.</p>
                            </div>
                        </div>
                        <div class="service-item">
                            <div class="service-icon"><i class="fas fa-seedling" aria-hidden="true"></i></div>
                            <div class="service-text">
                                <h4>Decor</h4>
                                <p>Concepte florale și vizuale adaptate stilului vostru.</p>
                            </div>
                        </div>
                        <!-- Foto & video removed per request -->
                    </div>
                </div>
            </div>

            <a href="{{ route('site.services') }}" class="services-btn">AFLĂ MAI MULTE DESPRE SERVICII</a>
        </div>
        <div class="services-floral"></div>
    </section>

    <!-- RECENZII -->
    <section class="reviews-section" id="testimonials">
        <div class="reviews-container">
            <div class="reviews-header">
                <p class="section-label">RECENZII</p>
                <h2>Ce spun clienții noștri</h2>
            </div>

            @if($testimonials->count())
                <div class="reviews-carousel-wrapper" data-testimonials='@json($testimonials->map(function($testimonial) { return ["text" => $testimonial->text, "author" => "— " . $testimonial->name]; }))'>
                    <div class="reviews-carousel">
                        <div class="review-card">
                            <div class="review-card-top">
                                <div class="review-icon">"</div>
                            </div>
                            <p class="review-text"></p>
                            <p class="review-author"></p>
                        </div>
                    </div>

                    <div class="reviews-nav">
                        <button class="reviews-btn reviews-prev" aria-label="Anterior">‹</button>
                        <div class="reviews-dots" aria-label="Navigare recenzii"></div>
                        <button class="reviews-btn reviews-next" aria-label="Următor">›</button>
                    </div>
                </div>
            @else
                <p class="testimonial-empty-text">Nu există recenzii publicate încă.</p>
            @endif
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta" id="cta">
        <div class="cta-content">
            <div class="cta-left">
                <div class="cta-icon">
                    <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                </div>
                <div class="cta-copy">
                    <h2>Planifici un eveniment?</h2>
                    <p>Contactează-ne pentru o ofertă personalizată!</p>
                </div>
            </div>
            <a href="{{ route('site.contact') }}" class="btn btn-gold cta-button">CONTACTEAZĂ-NE</a>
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
                    <a href="https://www.facebook.com/restaurantlamonu/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/lamonu.md?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    <a href="https://www.tiktok.com/@lamonu1?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok" aria-hidden="true"></i></a>
                    <a href="https://wa.me/37369739308" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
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
                    <p class="contact-label"><i class="fas fa-phone" aria-hidden="true"></i> TELEFON</p>
                    <p><a href="tel:{{ str_replace([' ', '(', ')', '-'], '', $siteSettings['phone'] ?? '0777 123 456') }}">{{ $siteSettings['phone'] ?? '0777 123 456' }}</a></p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-envelope" aria-hidden="true"></i> EMAIL</p>
                    <p><a href="mailto:{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}">{{ $siteSettings['email'] ?? 'contact@lamonu.md' }}</a></p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> ADRESĂ</p>
                    <p>{{ $siteSettings['address'] ?? 'Satul Cociulia, raionul Dubăsari, la aproximativ 110 km de Chișinău' }}</p>
                </div>
                <div class="contact-item">
                    <p class="contact-label"><i class="fas fa-clock" aria-hidden="true"></i> PROGRAM</p>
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
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) {
            lucide.createIcons({
                strokeWidth: 1.5,
                color: '#D4B483',
                width: 52,
                height: 52
            });
        }
    </script>
</body>
</html>
