<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meniu | LA MONU - Sala de Evenimente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset(site_image('menu_hero', 'images/hero/fon_img6.JPG')) }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-overrides.css') }}">
    <style>
        /* MENIU PAGE STYLES */
        
        /* MENU SECTION */
        .menu-page-section {
            background: #E6CFAD; /* darker warm beige for stronger section contrast */
            padding: 64px 20px 90px;
            border-radius: 8px;
            color: #3D2817; /* dark text */
        }

        .menu-page-section .section-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .menu-page-section .section-label {
            display: block;
            font-size: 12px;
            letter-spacing: 3px;
            color: #8a5a2b; /* darker warm accent */
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
            text-align: center;
        }

        .menu-page-section h2 {
            font-size: 38px;
            font-family: 'Playfair Display', serif;
            color: #3D2817;
            font-weight: 700;
            line-height: 1.05;
            margin-bottom: 8px;
            text-align: center;
        }

        .menu-page-section .section-subtitle {
            font-size: 14px;
            color: #5B4A3A;
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            max-width: 760px;
            margin: 0 auto 22px;
            text-align: center;
        }

        /* Grid for products similar to reference */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px 28px;
            justify-items: center;
            align-items: stretch;
            margin-top: 8px;
        }

        .menu-item-card {
            width: 100%;
            max-width: 260px;
            display: flex;
            justify-content: center;
            background: transparent;
        }

        .menu-card {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            border-radius: 18px;
            box-shadow: 0 18px 45px rgba(108, 76, 45, 0.22);
            background: transparent;
            transition: none;
            min-height: 100%;
        }

        .menu-card:hover {
            transform: none;
            box-shadow: 0 18px 45px rgba(108, 76, 45, 0.22);
        }

        .menu-card .menu-image {
            width: 100%;
            height: 300px;
            overflow: hidden;
            display: grid;
            place-items: center;
            background: none;
            border-radius: 18px 18px 0 0;
            padding: 0;
        }

        .menu-card .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            border-radius: 18px 18px 0 0;
            background: none;
        }

        .menu-card-info {
            width: 100%;
            margin-top: 0;
            padding: 18px 16px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 120px;

            background: linear-gradient(
                135deg,
                rgba(255, 239, 210, 0.58),
                rgba(214, 160, 115, 0.32)
            );
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);

            border-top: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 0 0 18px 18px;
            box-shadow: 0 18px 45px rgba(108, 76, 45, 0.18);
        }

        .menu-card-info h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 21px;
            margin: 0 0 8px;
            color: #3B2415;
            line-height: 1.2;
            word-break: break-word;
        }

        .menu-card-info p {
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            margin: 0;
            color: #4A2F1E;
            line-height: 1.6;
        }

        @media (max-width: 480px) {
            .menu-card-info h3 {
                font-size: 20px;
            }
        }

        .menu-item-card .menu-desc {
            display: none;
        }

        .menu-item-card .menu-price {
            display: none;
        }

        @media (max-width: 1024px) {
            .menu-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
        }

        @media (max-width: 480px) {
            .menu-grid { grid-template-columns: 1fr; gap: 16px; }
            .menu-item-card .menu-image { height: 220px; }
        }

        .menu-container {
            max-width: 1220px;
            margin: 0 auto;
        }

        /* Desktop-only layout overrides (>=1024px) */
        @media (min-width: 1024px) {
            /* Responsive compact grid: up to 4 columns, cards equal size */
            .menu-category-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 20px;
                margin-bottom: 28px;
                justify-items: center;
                align-items: start;
            }

            .menu-row {
                background: #FBF7F2;
                border: 1px solid #E8DCC8;
                border-radius: 16px;
                overflow: hidden;
                transition: none;
                display: flex;
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                max-width: 280px; /* keeps cards small and consistent */
                box-shadow: 0 8px 20px rgba(61, 40, 23, 0.06);
            }

            .menu-row:hover {
                transform: none;
                box-shadow: 0 8px 20px rgba(61, 40, 23, 0.06);
            }

            /* image block: near-square and not excessively tall */
            .menu-image {
                width: 100%;
                height: 260px; /* unified image height */
                overflow: hidden;
                border-radius: 12px 12px 0 0;
                background: transparent;
                display: grid;
                place-items: center;
                padding: 8px;
            }

            .menu-image img {
                width: 100%;
                height: 100%;
                object-fit: contain; /* show full product without extreme cropping */
                object-position: center;
                display: block;
                border-radius: 10px;
                background: #fff;
            }

            /* compact footer area: only name + price, minimal padding */
            .menu-card-body {
                padding: 10px 12px;
                display: flex;
                flex-direction: column;
                gap: 6px;
                align-items: center;
                justify-content: center;
                min-height: 72px;
            }

            .menu-content {
                text-align: center;
            }

            .menu-content h3 {
                font-size: 20px;
                font-family: 'Cormorant Garamond', serif;
                color: #3D2817;
                margin: 0;
                font-weight: 700;
                line-height: 1.1;
            }

            .menu-content p {
                font-size: 13px;
                line-height: 1.6;
                color: #7A624B;
                font-family: 'Poppins', sans-serif;
                margin: 0 auto;
                max-width: 220px;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .menu-card-footer {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
                padding-top: 6px;
            }

            .menu-price {
                font-family: 'Poppins', sans-serif;
                font-size: 14px;
                font-weight: 700;
                color: #4F3723;
                background: #F7E8D4;
                border: 1px solid rgba(212, 180, 131, 0.4);
                padding: 8px 16px;
                border-radius: 999px;
                box-shadow: 0 10px 20px rgba(212, 180, 131, 0.14);
                margin: 0;
            }
        }

        /* MENU CATEGORY ROW */
        .menu-category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
            justify-items: center;
        }

        .menu-content {
            text-align: center;
        }

        .menu-price {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: #4F3723;
            background: #F7E8D4;
            border: 1px solid rgba(212, 180, 131, 0.4);
            padding: 6px 14px;
            border-radius: 999px;
            margin: 0 auto;
            display: inline-block;
        }

        .menu-category-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            color: #3D2817;
            text-align: center;
            margin: 0 0 24px;
            letter-spacing: 0.3px;
        }

        .menu-row {
            background: #FBF7F2;
            border: 1px solid #E8DCC8;
            border-radius: 16px;
            overflow: hidden;
            transition: none;
            display: flex;
            flex-direction: column;
            min-height: auto;
            box-shadow: 0 8px 20px rgba(61, 40, 23, 0.06);
        }

        .menu-row:hover {
            box-shadow: 0 8px 20px rgba(61, 40, 23, 0.06);
            transform: none;
        }

        /* larger image area, smaller bottom area */
        .menu-image {
            width: 100%;
            height: 260px;
            overflow: hidden;
            border-radius: 12px 12px 0 0;
            background: transparent;
            display: grid;
            place-items: center;
            padding: 8px;
        }

        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            display: block;
            border-radius: 10px;
            background: #fff;
        }

        .menu-card-body {
            padding: 16px 16px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-height: auto;
            flex: 1 1 auto;
        }

        .menu-content {
            text-align: center;
        }

        .menu-card-top {
            display: grid;
            gap: 10px;
        }

        .menu-content h3 {
            font-size: 20px;
            font-family: 'Cormorant Garamond', serif;
            color: #1B1814;
            margin: 0;
            font-weight: 600;
            line-height: 1.25;
        }

        .menu-content p {
            font-size: 13px;
            line-height: 1.6;
            color: #5B4A3A;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 3.6em;
        }

        .menu-card-footer {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0;
            margin-top: 0;
            padding-top: 8px;
            width: 100%;
        }

        .menu-price {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #4F3723;
            background: rgba(212, 180, 131, 0.16);
            padding: 8px 14px;
            border-radius: 16px;
            white-space: nowrap;
            margin: 0;
        }

        /* CTA MENU SECTION */
        .menu-cta-section {
            margin-top: 40px;
            background: linear-gradient(180deg, rgba(247, 239, 227, 0.94) 0%, rgba(255, 255, 255, 0.98) 100%);
            padding: 55px 0;
            border-radius: 30px;
            border: 1px solid rgba(212, 180, 131, 0.22);
            box-shadow: 0 18px 36px rgba(61, 40, 23, 0.07);
            overflow: hidden;
        }

        .menu-cta-container {
            max-width: 1380px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 70px;
            align-items: start;
            justify-content: space-between;
            position: relative;
            padding: 0 70px;
        }

        .menu-cta-content {
            padding-right: 0;
            max-width: 620px;
        }

        .menu-cta-top {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 18px;
        }

        .menu-cta-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(61, 40, 23, 0.08);
            color: #3D2817;
            font-size: 24px;
            box-shadow: inset 0 0 0 1px rgba(61, 40, 23, 0.08);
            flex-shrink: 0;
        }

        .menu-cta-deco {
            width: 72px;
            height: 1px;
            background: linear-gradient(90deg, rgba(61, 40, 23, 0.65), rgba(212, 180, 131, 0.45));
            border-radius: 2px;
            opacity: 0.8;
        }

        .menu-cta-content h3 {
            font-size: 34px;
            font-family: 'Cormorant Garamond', serif;
            color: #5B3B2E; /* simplu cafeniu */
            margin: 0 0 16px 0;
            font-weight: 700;
            line-height: 1.14;
            letter-spacing: -0.02em;
            max-width: 620px;
        }

        .menu-cta-content p {
            font-size: 15px;
            color: #5B4A3A;
            font-family: 'Poppins', sans-serif;
            line-height: 1.75;
            margin: 0 0 18px 0;
            max-width: 600px;
        }

        .menu-cta-note {
            font-size: 14px;
            color: #7A624B;
            font-family: 'Poppins', sans-serif;
            line-height: 1.75;
            max-width: 600px;
            margin: 0;
        }

        .menu-cta-visual {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: flex-end;
            justify-content: flex-start;
        }

        @media (min-width: 901px) {
            .menu-cta-visual {
                position: static;
                width: auto;
                align-items: flex-start;
            }

            /* make sure the left content doesn't run under the absolute visual */
            .menu-cta-content {
                margin-right: 0;
            }
        }

        .menu-cta-card {
            position: relative;
            width: 100%;
            max-width: 470px;
            align-self: start;
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 20px 48px rgba(61, 40, 23, 0.10);
            background: #fff;
        }

        .menu-cta-image {
            display: block;
            width: 100%;
            height: 240px;
            object-fit: cover;
            object-position: center top;
            transition: none;
            background: #fff;
            border-radius: 0;
        }

        .menu-cta-card:hover .menu-cta-image {
            transform: none;
        }

        .menu-cta-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 22px 22px 24px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(42, 25, 12, 0.8) 100%);
            color: #fff;
            display: flex;
            align-items: flex-end;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            line-height: 1.5;
            text-shadow: 0 8px 18px rgba(0,0,0,0.3);
        }

        .menu-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 30px;
            background: #3D2817;
            color: #fff;
            border: none;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
            font-family: 'Poppins', sans-serif;
            border-radius: 28px;
            box-shadow: 0 14px 26px rgba(61, 40, 23, 0.16);
            width: 100%;
            max-width: 470px;
            align-self: flex-end;
            margin-top: 18px;
        }

        .menu-cta-btn:hover {
            background: #2E2217;
            transform: none;
        }

        .menu-cta-link {
            display: none;
        }

        .menu-cta-link:hover {
            color: #3D2817;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .menu-category-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 22px;
            }
        }

        @media (max-width: 900px) {
            .menu-category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 18px;
            }

            .menu-image {
                aspect-ratio: 16 / 9;
            }

            .menu-cta-container {
                grid-template-columns: 1fr;
                gap: 28px;
                padding: 0 22px;
            }

            .menu-cta-visual {
                position: static;
                align-items: center;
                width: 100%;
            }

            .menu-cta-card {
                max-width: 100%;
            }

            .menu-cta-btn {
                max-width: 100%;
                align-self: center;
            }
        }

        @media (max-width: 768px) {
            .menu-page-section {
                padding: 60px 15px;
            }

            .menu-row {
                min-height: auto;
            }

            .menu-row {
                gap: 20px;
                padding: 20px;
                margin-bottom: 30px;
            }

            .menu-image {
                height: 260px;
            }

            .menu-content h3 {
                font-size: 22px;
                margin-bottom: 12px;
            }

            .menu-content p {
                font-size: 14px;
                margin-bottom: 15px;
            }

            .menu-page-section h2 {
                font-size: 28px;
            }

            .menu-cta-section {
                padding: 34px 0;
            }

            .menu-cta-container {
                grid-template-columns: 1fr;
                padding: 34px 22px;
                gap: 28px;
            }

            .menu-cta-content,
            .menu-cta-content h3,
            .menu-cta-content p,
            .menu-cta-note {
                max-width: 100%;
            }

            .menu-cta-content h3 {
                font-size: 24px;
                margin-bottom: 12px;
            }

            .menu-cta-card,
            .menu-cta-image,
            .menu-cta-btn {
                max-width: 100%;
            }

            .menu-cta-icon {
                font-size: 34px;
            }
        }

        @media (max-width: 480px) {
            .menu-page-section {
                padding: 40px 15px;
            }

            .menu-row {
                min-height: auto;
            }

            .menu-row {
                gap: 15px;
                padding: 15px;
                margin-bottom: 20px;
            }

            .menu-image {
                height: 180px;
            }

            .menu-content h3 {
                font-size: 18px;
            }

            .menu-content p {
                font-size: 13px;
                line-height: 1.5;
            }

            .menu-price p {
                font-size: 12px;
            }

            .menu-btn {
                padding: 8px 16px;
                font-size: 10px;
            }

            .menu-page-section h2 {
                font-size: 24px;
            }

            .menu-cta-container {
                gap: 15px;
            }

            .menu-cta-content h3 {
                font-size: 18px;
            }

            .menu-cta-icon {
                font-size: 32px;
            }

            .menu-cta-btn {
                padding: 12px 25px;
                font-size: 11px;
            }
        }
        /* small background to avoid white flash before CSS loads */
        body {
            background: #f7efe3;
        }

        /* Preloader overlay */
        .site-preloader {
            position: fixed;
            inset: 0;
            background: #f7efe3;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.45s ease, visibility 0.45s ease;
        }

        .site-preloader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .site-preloader .spinner {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: 6px solid rgba(61,40,23,0.12);
            border-top-color: rgba(61,40,23,0.9);
            animation: spin 1s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }
    </style>

    <!-- Preload hero image to reduce visual shift -->
    <link rel="preload" as="image" href="{{ asset('images/menu/hero_meniu.JPG') }}">
</head>
<body>
    <div id="sitePreloader" class="site-preloader" aria-hidden="true">
        <div class="spinner" aria-hidden="true"></div>
    </div>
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
        'id' => 'menu-hero',
        'image' => site_image('menu_hero', 'images/hero/fon_img6.JPG'),
        'label' => 'MENIU',
        'title' => 'Gust, rafinament<br>și grijă pentru<br>detalii.',
        'subtitle' => 'Meniurile La Monu sunt create pentru a completa eleganța evenimentului tău și pentru a oferi invitaților o experiență culinară memorabilă.',
        'buttonText' => 'DESCOPERĂ MENIURILE',
        'buttonLink' => '#menu-list',
        'note' => 'Fiecare meniu este personalizabil după preferințele dumneavoastră.'
    ])

    <!-- MENU SECTION -->
    <section class="menu-page-section">
        <div class="section-header">
            <span class="section-label">MENIU PENTRU TINE</span>
            <h2>Meniul Nostru</h2>
            <p class="section-subtitle">Selectie de preparate rafinate pentru evenimente și ocazii speciale.</p>
        </div>

        <div class="menu-container" id="menu-list">
            @php
                $allItems = collect();
                if(!empty($categories)){
                    foreach($categories as $category){
                        if(!empty($category->items)){
                            foreach($category->items as $it){ $allItems->push($it); }
                        }
                    }
                }
                if(!empty($uncategorizedItems)){
                    foreach($uncategorizedItems as $it){ $allItems->push($it); }
                }

                $displayItems = $allItems;

                if($displayItems->isEmpty()){
                    $displayItems = collect([
                        (object)[ 'name' => 'Greek Salad', 'description' => 'Fresh greens, cherry tomatoes, feta cheese, olives.', 'price' => 39, 'image' => asset('images/gallery/g1.JPG') ],
                        (object)[ 'name' => 'Tokusen Wagyu', 'description' => 'Premium wagyu slices, glaze, herbs.', 'price' => 65, 'image' => asset('images/gallery/g2.JPG') ],
                        (object)[ 'name' => 'Butternut Pumpkin', 'description' => 'Roasted pumpkin, sage, cream.', 'price' => 35, 'image' => asset('images/gallery/g3.JPG') ],
                        (object)[ 'name' => 'Opus Fish', 'description' => 'Pan-seared fillet, citrus butter.', 'price' => 52, 'image' => asset('images/gallery/g4.JPG') ],
                        (object)[ 'name' => 'Grilled Chicken', 'description' => 'Herb marinated chicken breast.', 'price' => 29, 'image' => asset('images/gallery/g5.JPG') ],
                        (object)[ 'name' => 'Seafood Risotto', 'description' => 'Creamy risotto with mixed seafood.', 'price' => 48, 'image' => asset('images/gallery/g6.JPG') ],
                        (object)[ 'name' => 'Beef Bourguignon', 'description' => 'Slow-cooked beef in red wine.', 'price' => 58, 'image' => asset('images/gallery/g7.JPG') ],
                        (object)[ 'name' => 'Chocolate Tart', 'description' => 'Dark chocolate tart with caramel.', 'price' => 22, 'image' => asset('images/gallery/g8.JPG') ],
                    ]);
                }
            @endphp

            <div class="menu-grid" role="list">
                @foreach($displayItems as $item)
                    <article class="menu-item-card" role="listitem">
                        <div class="menu-card">
                            <div class="menu-image">
                                <img src="{{ $item->image ? asset($item->image) : asset('images/gallery/g1.JPG') }}" alt="{{ $item->name }}" loading="lazy" decoding="async">
                            </div>
                            <div class="menu-card-info">
                                <h3>{{ $item->name }}</h3>
                                @if(!empty($item->price) && $item->price > 0)
                                    <p>{{ number_format($item->price, 2, ',', ' ') }} MDL</p>
                                @else
                                    <p>Preț la cerere</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <!-- CTA SECTION -->
        <div class="menu-cta-section">
            <div class="menu-cta-container">
                <div class="menu-cta-content">
                    <div class="menu-cta-top">
                        <div class="menu-cta-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="menu-cta-deco"></div>
                    </div>
                    <h3>Gusturi rafinate pentru momente de neuitat</h3>
                    <p>Preparatele sunt personalizate în funcție de preferințele voastre, numărul de invitați și stilul evenimentului.</p>
                    <p class="menu-cta-note">Spune-ne ce îți dorești, iar noi revenim cu detalii.</p>
                </div>
                <div class="menu-cta-visual">
                    <div class="menu-cta-card">
                        <img src="{{ asset('images/menu/hero_meniu.JPG') }}" alt="Meniu premium" class="menu-cta-image" decoding="async">
                        <div class="menu-cta-overlay">Experiență culinară premium pentru evenimente elegante.</div>
                    </div>
                    <a href="{{ route('site.reservations') }}" class="menu-cta-btn">CERE DETALII DESPRE MENIU</a>
                </div>
            </div>
        </div>
    </section>

    <!--
        <div class="menu-modal-backdrop" id="menuModalBackdrop"></div>
        <div class="menu-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="menuModalTitle">
            <button type="button" class="menu-modal-close" id="menuModalClose" aria-label="Închide">&times;</button>
            <div class="menu-modal-body">
                <img src="" alt="Imagine produs" id="menuModalImage" class="menu-modal-image">
                <div class="menu-modal-info">
                    <h3 id="menuModalTitle"></h3>
                    <p class="menu-modal-category" id="menuModalCategory"></p>
                    <p id="menuModalDescription"></p>
                    <p class="menu-modal-price" id="menuModalPrice"></p>
                    <button type="button" class="menu-modal-close-button" id="menuModalCloseButton">Închide</button>
                </div>
            </div>
        </div>
    -->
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
