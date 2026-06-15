<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('gallery_hero', 'images/hero/fon_img5.JPG')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
    <style>
        /* GALERIE PAGE STYLES */
        
        /* GALLERY INTRO SECTION */
        .gallery-intro-section {
            background: #F5F3EF;
            padding: 68px 20px 56px;
            text-align: center;
        }

        .gallery-intro-section .section-label {
            display: block;
            font-size: 12px;
            letter-spacing: 2.5px;
            color: #8B7355;
            margin-bottom: 16px;
            font-weight: 700;
        }

        .gallery-intro-section h2 {
            font-size: 40px;
            font-family: 'Playfair Display', serif;
            color: #3D2817;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .gallery-intro-section p {
            font-size: 15px;
            line-height: 1.75;
            color: #5B4A3A;
            max-width: 720px;
            margin: 0 auto 40px;
            font-family: 'Poppins', sans-serif;
        }

        /* FILTER BUTTONS */
        .gallery-filters {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 42px;
        }

        .filter-btn {
            padding: 10px 22px;
            border: 1px solid rgba(212, 180, 131, 0.4);
            background: transparent;
            color: #3D2817;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            border-radius: 20px;
            min-height: 42px;
        }

        .filter-btn:hover {
            background: #D4B483;
            color: white;
        }

        .filter-btn.active {
            background: #D4B483;
            color: white;
        }

        /* GALLERY GRID */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            max-width: 1320px;
            margin: 0 auto 40px;
            padding: 0 18px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border-radius: 0;
            aspect-ratio: 4 / 3;
            min-height: 320px;
            border: none;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.04);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
            background: transparent;
        }

        .gallery-item:hover {
            transform: none;
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.08);
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.35s ease;
            border-radius: 0;
            display: block;
        }

        /* ensure no scale on hover */
        .gallery-item:hover .gallery-image {
            transform: none;
        }

        .gallery-overlay,
        .gallery-label {
            display: none !important;
        }

        /* LIGHTBOX */
        .lightbox {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(61, 40, 23, 0.9);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .lightbox.active {
            display: flex;
            opacity: 1;
        }

        .lightbox-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lightbox-image,
        .modal-image,
        .gallery-modal img {
            max-width: 90vw;
            max-height: 90vh;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .lightbox-close {
            position: fixed;
            top: 30px;
            right: 40px;
            color: #D4B483;
            font-size: 36px;
            cursor: pointer;
            z-index: 1001;
            transition: color 0.3s ease;
        }

        .lightbox-close:hover {
            color: #F5E6D3;
        }

        .lightbox-prev,
        .lightbox-next {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            color: #D4B483;
            font-size: 32px;
            cursor: pointer;
            padding: 20px;
            transition: color 0.3s ease;
            user-select: none;
            z-index: 1001;
        }

        .lightbox-prev {
            left: 40px;
        }

        .lightbox-next {
            right: 40px;
        }

        .lightbox-prev:hover,
        .lightbox-next:hover {
            color: #F5E6D3;
        }

        /* CTA SECTION */
        .gallery-cta {
            background: linear-gradient(rgba(101, 67, 33, 0.82), rgba(101, 67, 33, 0.82)), url('{{ asset('images/hero/fon_img5.JPG') }}') center/cover;
            padding: 72px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 320px;
        }

        .gallery-cta-content {
            max-width: 720px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 28px;
        }

        .gallery-cta-content h2 {
            font-size: 40px;
            font-family: 'Cormorant Garamond', serif;
            color: #fff;
            margin: 0;
            font-weight: 700;
            line-height: 1.1;
        }

        .gallery-cta-content p {
            font-size: 16px;
            color: rgba(255,255,255,0.92);
            margin: 0;
            font-family: 'Poppins', sans-serif;
            line-height: 1.8;
            max-width: 640px;
        }

        .gallery-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 36px;
            background: #D4B483;
            color: #1B1814;
            border: none;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            border-radius: 4px;
            margin: 0;
        }

        .gallery-cta-btn:hover {
            background: #C9A570;
            transform: translateY(-2px);
        }

        /* RESPONSIVE */
        @media (max-width: 1400px) {
            .gallery-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .gallery-item:nth-child(5) {
                grid-column: span 1;
            }

            .gallery-item:nth-child(8) {
                grid-column: span 1;
            }

            .gallery-item:nth-child(11) {
                grid-column: span 1;
            }
        }

        @media (max-width: 1024px) {
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .gallery-item:nth-child(5) {
                grid-column: span 1;
                aspect-ratio: 1;
                min-height: auto;
            }

            .gallery-item:nth-child(8) {
                grid-column: span 1;
                aspect-ratio: 1;
                min-height: auto;
            }

            .gallery-item:nth-child(11) {
                grid-column: span 1;
                aspect-ratio: 1;
                min-height: auto;
            }

            .gallery-intro-section h2 {
                font-size: 36px;
            }

            .gallery-filters {
                gap: 10px;
            }

            .filter-btn {
                padding: 8px 16px;
                font-size: 11px;
            }
        }

        @media (max-width: 768px) {
            .gallery-intro-section {
                padding: 60px 15px;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 50px;
            }

            .gallery-item {
                aspect-ratio: 1;
                min-height: auto;
            }

            .gallery-intro-section h2 {
                font-size: 28px;
            }

            .gallery-intro-section p {
                font-size: 14px;
            }

            .gallery-filters {
                gap: 8px;
                margin-bottom: 40px;
            }

            .filter-btn {
                padding: 8px 14px;
                font-size: 11px;
            }

            .gallery-cta {
                padding: 60px 15px;
            }

            .gallery-cta-content h2 {
                font-size: 32px;
            }

            .lightbox-prev,
            .lightbox-next {
                font-size: 24px;
                padding: 12px 16px;
            }

            .lightbox-prev {
                left: 12px;
            }

            .lightbox-next {
                right: 12px;
            }

            .lightbox-close {
                font-size: 28px;
                top: 20px;
                right: 20px;
            }
        }

        @media (max-width: 480px) {
            .gallery-intro-section {
                padding: 40px 15px;
            }

            .gallery-grid {
                gap: 8px;
                margin-bottom: 40px;
            }

            .gallery-item {
                border-radius: 2px;
            }

            .gallery-intro-section h2 {
                font-size: 24px;
            }

            .gallery-intro-section p {
                font-size: 13px;
            }

            .gallery-filters {
                gap: 6px;
                margin-bottom: 30px;
            }

            .filter-btn {
                padding: 6px 12px;
                font-size: 10px;
            }

            .gallery-cta {
                padding: 40px 15px;
            }

            .gallery-cta-content h2 {
                font-size: 24px;
            }

            .gallery-cta-content p {
                font-size: 14px;
            }

            .lightbox-prev,
            .lightbox-next {
                font-size: 20px;
                padding: 10px;
            }

            .lightbox-close {
                font-size: 24px;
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
        'id' => 'gallery-hero',
        'image' => site_image('gallery_hero', 'images/hero/fon_img5.JPG'),
        'label' => 'GALERIE',
        'title' => 'Atmosfera La Monu,<br>surprinsă în imagini.',
        'subtitle' => 'Descoperă detalii, decoruri și momente care arată eleganța locului și atmosfera evenimentelor speciale.',
        'buttonText' => 'EXPLOREAZĂ GALERIA',
        'buttonLink' => '#gallery-intro',
        'note' => 'Fiecare imagine spune o poveste despre o zi specială.'
    ])

    <!-- GALLERY INTRO SECTION -->
    <section class="gallery-intro-section" id="gallery-intro">
        <span class="section-label">GALERIE FOTO</span>
        <h2>Privește atmosfera La Monu</h2>
        <p>Imaginile surprind lumina, eleganța și detaliile care dau tonul evenimentului. Alege categoria dorită și descoperă cadrele care pot inspira ziua ta specială.</p>

        <!-- FILTER BUTTONS -->
        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="all">TOATE</button>
            @foreach($galleryCategories as $category)
                <button class="filter-btn" data-filter="{{ $category->slug }}">{{ strtoupper($category->name) }}</button>
            @endforeach
        </div>

        <!-- GALLERY GRID -->
        <div class="gallery-grid">
            @forelse($galleries as $galleryItem)
                <div class="gallery-item" data-category="{{ $galleryItem->category->slug ?? 'other' }}" data-image="{{ asset($galleryItem->image) }}">
                    <img src="{{ asset($galleryItem->image) }}" alt="{{ $galleryItem->title }}" class="gallery-image" loading="lazy" decoding="async">
                </div>
            @empty
                <p style="grid-column: 1 / -1; color: #7A624B; text-align: center;">Galeria nu conține imagini în acest moment.</p>
            @endforelse
        </div>
    </section>

    <!-- LIGHTBOX -->
    <div class="lightbox" id="lightbox">
        <span class="lightbox-close" id="lightboxClose">&times;</span>
        <div class="lightbox-content">
            <span class="lightbox-prev" id="lightboxPrev">&#10094;</span>
            <img src="" alt="Gallery image" class="lightbox-image" id="lightboxImage">
            <span class="lightbox-next" id="lightboxNext">&#10095;</span>
        </div>
    </div>

    <!-- CTA SECTION -->
    <section class="gallery-cta">
        <div class="gallery-cta-content">
            <h2>Vrei să vezi locația în realitate?</h2>
            <p>Programează o vizită și descoperă atmosfera La Monu înainte de eveniment.</p>
            <a href="{{ route('site.reservations') }}" class="gallery-cta-btn">PROGRAMEAZĂ O VIZITĂ</a>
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
    <script>
        // Gallery Filter Functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');
        let currentFilteredItems = [];

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                // Filter items
                galleryItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Update filtered items for lightbox
                updateFilteredItems();
            });
        });

        // Lightbox Functionality
        const lightbox = document.getElementById('lightbox');
        const lightboxImage = document.getElementById('lightboxImage');
        const lightboxClose = document.getElementById('lightboxClose');
        const lightboxPrev = document.getElementById('lightboxPrev');
        const lightboxNext = document.getElementById('lightboxNext');
        let currentImageIndex = 0;

        function updateFilteredItems() {
            currentFilteredItems = Array.from(galleryItems).filter(item => {
                return item.style.display !== 'none';
            });
        }

        updateFilteredItems();

        galleryItems.forEach((item, index) => {
            item.addEventListener('click', () => {
                currentImageIndex = currentFilteredItems.indexOf(item);
                showLightbox();
            });
        });

        function showLightbox() {
            const item = currentFilteredItems[currentImageIndex];
            const imageSrc = item.getAttribute('data-image');
            lightboxImage.src = imageSrc;
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        lightboxClose.addEventListener('click', () => {
            lightbox.classList.remove('active');
            document.body.style.overflow = 'auto';
        });

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                lightbox.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });

        lightboxPrev.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex - 1 + currentFilteredItems.length) % currentFilteredItems.length;
            showLightbox();
        });

        lightboxNext.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex + 1) % currentFilteredItems.length;
            showLightbox();
        });

        // Keyboard navigation for lightbox
        document.addEventListener('keydown', (e) => {
            if (!lightbox.classList.contains('active')) return;
            if (e.key === 'Escape') {
                lightbox.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
            if (e.key === 'ArrowLeft') {
                lightboxPrev.click();
            }
            if (e.key === 'ArrowRight') {
                lightboxNext.click();
            }
        });
    </script>
</body>
</html>
