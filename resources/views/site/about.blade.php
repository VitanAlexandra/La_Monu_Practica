<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Despre Noi | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('about_hero', 'images/hero/fon_img2.JPG')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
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

    <!-- HERO SECTION - DESPRE NOI -->
    @include('site.partials.hero', [
        'id' => 'about-hero',
        'image' => 'images/hero/hero_2.JPG',
        'label' => 'DESPRE NOI',
        'title' => 'O locație creată<br>pentru momente<br>care contează.',
        'subtitle' => 'La Monu înseamnă eleganță, grijă și atenție la detalii, puse laolaltă pentru a transforma evenimentul tău într-o amintire frumoasă, trăită cu liniște.',
        'note' => 'Fiecare clipă are importanță. Fiecare detaliu, sens.',
        'variant' => 'hero_2'
    ])

    <!-- POVESTEA NOASTRĂ -->
    <section class="story-section" id="story">
        <div class="story-container">
            <div class="story-content">
                <span class="section-label">POVESTEA NOASTRĂ</span>
                <h2 class="story-title">Mai mult decât o sală.<br>O experiență completă.</h2>
                <p class="story-text">La Monu este locul în care eleganța întâlnește căldura.</p>
                <p class="story-text">Am creat acest spațiu pentru evenimente care au nevoie de frumusețe, liniște și atenție la detalii.</p>
                <p class="story-text">Grădina verde și spațioasă, atmosfera rafinată și echipa noastră dedicată lucrează împreună pentru a oferi momente memorabile, fără compromisuri.</p>
                <p class="story-text">Fiecare eveniment este unic, iar noi ne asigurăm că totul este perfect planificat, organizat și coordonat, astfel încât tu să te bucuri de fiecare clipă.</p>
            </div>
            <div class="story-image">
                <img src="{{ asset('images/hero/hero_3.JPG') }}" alt="La Monu - Experiență completă">
            </div>
        </div>
    </section>

    <!-- VALORILE NOASTRE -->
    <section class="values-section" id="values">
        <div class="values-container">
            <div class="section-header-center">
                <span class="section-label">CE NE DEFINEȘTE</span>
                <h2>Valorile noastre, în fiecare detaliu</h2>
            </div>

            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>GRIJĂ REALĂ</h3>
                    <p>Fiecare eveniment este tratat cu atenție și implicare, de la prima discuție până la final.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3>ELEGANȚĂ</h3>
                    <p>O atmosferă rafinată, prin design, servicii și atitudine.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>RESPECT</h3>
                    <p>Respectăm oamenii, timpul lor și emoțiile din spatele fiecărui eveniment.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <h3>PROFESIONALISM</h3>
                    <p>Organizare clară, echipă dedicată și soluții potrivite pentru orice situație.</p>
                </div>

                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>NATURĂ & LINIȘTE</h3>
                    <p>Grădină verde, spații aerisite și o locație departe de agitația orașului.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- STATISTICI / BANNER -->
    <section class="stats-banner" id="stats">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="stat-value">100+</div>
                <div class="stat-title">EVENIMENTE REUȘITE</div>
                <div class="stat-desc">și clienți mulțumiți</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value">1</div>
                <div class="stat-title">EVENIMENT SIMULTAN</div>
                <div class="stat-desc">toată atenția pentru voi</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="stat-value">110 KM</div>
                <div class="stat-title">DE CHIȘINĂU</div>
                <div class="stat-desc">în inima satului Cociulia</div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-tree"></i></div>
                <div class="stat-value">GRĂDINĂ MARE</div>
                <div class="stat-title stat-title-placeholder">&nbsp;</div>
                <div class="stat-desc">și spații elegante interioare & exterioare</div>
            </div>
        </div>
    </section>

    <!-- ANGAJAMENTUL NOSTRU -->
    <section class="commitment-section" id="commitment">
        <div class="commitment-container">
            <div class="commitment-content">
                <span class="section-label">ANGAJAMENTUL NOSTRU</span>
                <h2 class="commitment-title">Suntem alături de tine<br>în fiecare pas al organizării.</h2>
                <p class="commitment-text">Credem că un eveniment reușit se construiește în echipă. De aceea, îți oferim sprijin, îndrumare și soluții personalizate, astfel încât tu să te simți în siguranță și încrezător.</p>
                <a href="{{ route('site.reservations') }}" class="btn btn-primary commitment-btn">PROGRAMEAZĂ O VIZITĂ</a>
                <p class="commitment-note">Vino să vezi locația și să simți atmosfera La Monu.</p>
            </div>
            <div class="commitment-image">
                <img src="{{ asset('images/hero/hero_4.JPG') }}" alt="Angajamentul nostru">
            </div>
        </div>
    </section>

    <div class="section-separator-wrapper">
        <div class="section-separator"></div>
    </div>

    <!-- FAQ CAROUSEL -->
    <section class="faq-section" id="faq">
        <div class="faq-container">
            <div class="faq-header section-header-center">
                <span class="section-label">ÎNTREBĂRI FRECVENTE</span>
                <h2>Tot ce trebuie să știi despre La Monu</h2>
            </div>

            <div class="faq-carousel-wrapper">
                <div class="faq-carousel" data-faqs='[
                    {"question":"Unde se află La Monu?","answer":"La Monu se află în satul Cociulia, la aproximativ 110 km de Chișinău. Locația este potrivită pentru cei care își doresc un eveniment într-un cadru mai liniștit, verde și aerisit, departe de agitația orașului."},
                    {"question":"Se organizează mai multe evenimente în aceeași zi?","answer":"Nu. La Monu organizează un singur eveniment simultan, astfel încât spațiul, atenția și atmosfera să fie dedicate evenimentului tău."},
                    {"question":"Ce tipuri de evenimente pot fi organizate la La Monu?","answer":"La Monu este potrivită pentru nunți, cumetrii, petreceri private, evenimente corporate și sesiuni foto."},
                    {"question":"Există parcare pentru invitați?","answer":"Da, locația dispune de parcare privată, astfel încât invitații să ajungă mai comod și mai relaxați la eveniment."},
                    {"question":"Pot programa o vizită înainte de rezervare?","answer":"Da. Recomandăm să programezi o vizită pentru a vedea locația, grădina și atmosfera înainte de a lua decizia finală."},
                    {"question":"Ce servicii adiționale sunt disponibile?","answer":"La Monu oferă direct Cocktail Bar, bar sărat, ceai și cafea, băuturi nealcoolice precum apă naturală, apă minerală, suc, cola și alte opțiuni. Prin contractori terți pot fi discutate servicii precum bar dulce, tortul miresei și decor."},
                    {"question":"Pot aduce propriii contractori pentru decor, tort sau alte servicii?","answer":"Această parte se discută individual, în funcție de tipul evenimentului, disponibilitate și condițiile locației. Scrie-ne și îți oferim detalii clare."},
                    {"question":"Cum pot verifica dacă data mea este disponibilă?","answer":"Ne poți scrie în privat sau poți solicita verificarea disponibilității prin formularul de pe site. Trimite data dorită, tipul evenimentului și un număr aproximativ de invitați."}
                ]'>
                    <div class="faq-card">
                        <div class="faq-card-top">
                            <div class="faq-icon"><i class="fas fa-question-circle"></i></div>
                            <div class="faq-question">Unde se află La Monu?</div>
                        </div>
                        <div class="faq-answer">La Monu se află în satul Cociulia, la aproximativ 110 km de Chișinău. Locația este potrivită pentru cei care își doresc un eveniment într-un cadru mai liniștit, verde și aerisit, departe de agitația orașului.</div>
                    </div>
                </div>

                <div class="faq-nav">
                    <button class="faq-btn faq-prev" aria-label="Întrebarea anterioară"><i class="fas fa-chevron-left"></i></button>
                    <div class="faq-dots"></div>
                    <button class="faq-btn faq-next" aria-label="Următoarea întrebare"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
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
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) {
            lucide.createIcons({
                strokeWidth: 1.5,
                color: '#D4B483',
                width: 52,
                height: 52,
            });
        }
    </script>
</body>
</html>
