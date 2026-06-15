<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panou Admin') - La Monu</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/admin-responsive.css') }}">
    @stack('head')
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
            <aside class="admin-sidebar">
            <div class="admin-logo">
                <div class="logo-text">LA MONU</div>
                <div class="logo-subtitle">Sala de Evenimente</div>
            </div>
                <button type="button" class="admin-sidebar-close" aria-label="Închide meniu" title="Închide">
                    <i class="fas fa-times"></i>
                </button>

            <ul class="admin-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) class="active" @endif role="button">
                        <i class="fas fa-chart-line"></i>
                        <span class="menu-label">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.gallery.index') }}" @if(request()->routeIs('admin.gallery*')) class="active" @endif role="button">
                        <i class="fas fa-images"></i>
                        <span class="menu-label">Galerie</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.index') }}" @if(request()->routeIs('admin.menu*')) class="active" @endif role="button">
                        <i class="fas fa-utensils"></i>
                        <span class="menu-label">Meniu</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reservations.index') }}" @if(request()->routeIs('admin.reservations*')) class="active" @endif role="button">
                        <i class="fas fa-book"></i>
                        <span class="menu-label">Rezervări</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.availability.index') }}" @if(request()->routeIs('admin.availability*')) class="active" @endif role="button">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="menu-label">Calendar</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.events.index') }}" @if(request()->routeIs('admin.events*')) class="active" @endif role="button">
                        <i class="fas fa-calendar-check"></i>
                        <span class="menu-label">Evenimente</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.services.index') }}" @if(request()->routeIs('admin.services*')) class="active" @endif role="button">
                        <i class="fas fa-concierge-bell"></i>
                        <span class="menu-label">Servicii</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.testimonials.index') }}" @if(request()->routeIs('admin.testimonials*')) class="active" @endif role="button">
                        <i class="fas fa-comments"></i>
                        <span class="menu-label">Recenzii</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.index') }}" @if(request()->routeIs('admin.settings*')) class="active" @endif role="button">
                        <i class="fas fa-sliders-h"></i>
                        <span class="menu-label">Setări</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.site-images.index') }}" @if(request()->routeIs('admin.site-images*')) class="active" @endif role="button">
                        <i class="fas fa-image"></i>
                        <span class="menu-label">Imagini site</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-bottom">
                <a href="/" target="_blank" role="button">
                    <i class="fas fa-home"></i>
                    <span class="menu-label">Site</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="admin-logout" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="menu-label">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <!-- HEADER -->
            <header class="admin-header">
                <div class="header-left">
                    <button type="button" class="admin-hamburger admin-menu-toggle" aria-label="Deschide meniu" title="Meniu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="header-right">
                    <div class="admin-user">
                        <div class="avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                        <div>
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-email">{{ auth()->user()->email }}</div>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn-logout" title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- CONTENT -->
            <div class="admin-content">
                @if ($message = session('success'))
                    <div class="alert alert-success">
                        {{ $message }}
                    </div>
                @endif

                @if ($message = session('error'))
                    <div class="alert alert-error">
                        {{ $message }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        <strong>Erori de validare:</strong>
                        <ul style="margin-top: 10px; margin-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        // Admin hamburger menu for mobile
        (function() {
            const hamburger = document.querySelector('.admin-hamburger');
            const sidebar = document.querySelector('.admin-sidebar');
            const container = document.querySelector('.admin-container');
            const closeBtn = document.querySelector('.admin-sidebar-close');
            const menuLinks = document.querySelectorAll('.admin-sidebar a, .admin-sidebar button[type="submit"]');

            if (!hamburger || !sidebar) return;

            // Create overlay (use admin-overlay to match responsive CSS)
            let overlay = document.querySelector('.admin-overlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.className = 'admin-overlay';
                (container?.parentNode?.insertBefore(overlay, container?.nextSibling)) || document.body.appendChild(overlay);
            }

            // Close button visibility is handled by CSS media queries

            // Open/close menu
            function openMenu() {
                sidebar.classList.add('mobile-open');
                sidebar.classList.add('open');
                overlay.classList.add('visible');
                document.body.classList.add('sidebar-open');
            }

            function closeMenu() {
                sidebar.classList.remove('mobile-open');
                sidebar.classList.remove('open');
                overlay.classList.remove('visible');
                document.body.classList.remove('sidebar-open');
            }

            function toggleMenu() {
                if (sidebar.classList.contains('open')) closeMenu();
                else openMenu();
            }

            // Hamburger click
            hamburger.addEventListener('click', toggleMenu);

            // Close button click
            if (closeBtn) closeBtn.addEventListener('click', closeMenu);

            // Overlay click
            overlay.addEventListener('click', closeMenu);

            // Menu links click
            menuLinks.forEach(link => {
                link.addEventListener('click', closeMenu);
            });

            // Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                    closeMenu();
                }
            });
        })();
    </script>
</body>
@stack('scripts')
</html>
