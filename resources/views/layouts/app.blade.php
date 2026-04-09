<!DOCTYPE html>
<html lang="en-NZ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Carempire - Top Paying Car Wreckers in NZ. Get cash for your old, rusty, or broken cars today with same-day pickup.')">
    <meta name="keywords" content="Cash for cars, Car wreckers Auckland, Car removal NZ, Scrap car removal, Buy unwanted cars">
    
    <title>@yield('title', 'Carempire | Cash for Cars & Car Wreckers NZ')</title>

    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Carempire | Cash for Cars & Car Wreckers NZ')">
    <meta property="og:description" content="@yield('meta_description', 'Carempire - Top Paying Car Wreckers in NZ. Get cash for your old, rusty, or broken cars today.')">
    <meta property="og:image" content="{{ asset('assets/images/cashcar.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Carempire | Cash for Cars & Car Wreckers NZ')">
    <meta property="twitter:description" content="@yield('meta_description', 'Carempire - Top Paying Car Wreckers in NZ.')">
    <meta property="twitter:image" content="{{ asset('assets/images/cashcar.png') }}">

    <!-- SEO / JSON-LD Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "LocalBusiness",
      "name": "Carempire Car Wreckers",
      "image": "{{ asset('assets/images/cashcar.png') }}",
      "@@id": "{{ url('/') }}",
      "url": "{{ url('/') }}",
      "telephone": "0800 123 456",
      "email": "info@@webwibe.com",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Serving Auckland to Wellington",
        "addressLocality": "Auckland",
        "addressRegion": "AKL",
        "postalCode": "1010",
        "addressCountry": "NZ"
      },
      "geo": {
        "@@type": "GeoCoordinates",
        "latitude": -36.848461,
        "longitude": 174.763336
      },
      "openingHoursSpecification": {
        "@@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "07:00",
        "closes": "20:00"
      },
      "priceRange": "$$"
    }
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body id="top">
    @if(session('success'))
        <div class="flash-message success fade-in visible">
            {{ session('success') }}
        </div>
    @endif

    <div class="scroll-progress"></div>

    <!-- Top Navigation Header -->
    <header class="main-header">
        <div class="container header-container">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-accent">CAR</span>EMPIRE
            </a>
            <nav class="main-nav">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('locations') }}">Locations</a>
                <a href="{{ route('sell-your-car') }}">Sell Your Car</a>
                <!-- <a href="{{ route('features') }}">Features</a> -->
                @if(session('admin_authenticated'))
                    <a href="{{ route('admin') }}" class="nav-admin-link">Dashboard</a>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-pill">Logout</button>
                    </form>
                @else
                    <a href="{{ route('contact') }}" class="btn-primary-small">Contact Us</a>
                @endif
                <!-- Header Social Icons -->
                <div class="header-socials">
                    <a href="https://www.facebook.com/carempirenz" target="_blank" rel="noopener" aria-label="Facebook" class="header-social-icon facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/carempirenz" target="_blank" rel="noopener" aria-label="Instagram" class="header-social-icon instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://www.youtube.com/@@carempirenz" target="_blank" rel="noopener" aria-label="YouTube" class="header-social-icon youtube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </nav>
            <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
        </div>
    </header>

    <main class="main-content">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="main-footer">
        <div class="container footer-container">
            <div class="footer-col">
                <a href="{{ route('home') }}" class="logo light-logo">
                    <span class="logo-accent">CAR</span>EMPIRE
                </a>
                <p>Top paying car wreckers in NZ. We cover everything from Auckland to Wellington. Sell your old, rusty, or broken car for cash today!</p>
                <!-- Social Media Icons -->
                <div class="footer-socials">
                    <a href="https://www.facebook.com/carempirenz" target="_blank" rel="noopener" aria-label="Facebook" class="social-icon">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/carempirenz" target="_blank" rel="noopener" aria-label="Instagram" class="social-icon">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://g.page/carempire" target="_blank" rel="noopener" aria-label="Google Business" class="social-icon">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="https://www.youtube.com/@carempirenz" target="_blank" rel="noopener" aria-label="YouTube" class="social-icon">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('services') }}">Services</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('locations') }}">Locations Covered</a></li>
                    @if(session('admin_authenticated'))
                        <li><form action="{{ route('admin.logout') }}" method="POST">@csrf <button type="submit" style="background:none; border:none; color:inherit; cursor:pointer; opacity:0.5; font-size: inherit; font-family: inherit; padding: 0;">Logout</button></form></li>
                    @endif
                </ul>
            </div>
            <!-- <a href="#top" class="footer-home-btn">Back to Top</a> -->
            <div class="footer-col">
                <h3>Contact Info</h3>
                <ul>
                    <li><i class="fas fa-phone"></i> 0800 123 456</li>
                    <li><i class="fas fa-envelope"></i> info&#64;carempire.co.nz</li>
                    <li><i class="fas fa-map-marker-alt"></i> Serving Auckland to Wellington</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Carempire. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts for animations/interactions -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });

        document.addEventListener('DOMContentLoaded', () => {

            // Header Background and Progress Indicator
            const header = document.querySelector('.main-header');
            const progress = document.querySelector('.scroll-progress');
            
            window.addEventListener('scroll', () => {
                const scrolled = window.scrollY;
                const height = document.documentElement.scrollHeight - window.innerHeight;
                const percentage = (scrolled / height) * 100;
                
                if (progress) progress.style.width = percentage + '%';
                
                if (scrolled > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });

            // Mobile menu toggle
            const menuBtn = document.querySelector('.mobile-menu-btn');
            const nav = document.querySelector('.main-nav');
            if(menuBtn) {
                menuBtn.addEventListener('click', () => {
                    nav.classList.toggle('active');
                });
            }

            // Auto-hide flash messages
            setTimeout(() => {
                const flash = document.querySelector('.flash-message');
                if(flash) {
                    flash.style.opacity = '0';
                    setTimeout(() => flash.remove(), 500);
                }
            }, 5000);

            // Testimonial Slider Logic
            const slider = document.querySelector('.testimonial-grid-slider');
            const prevBtn = document.querySelector('.slider-arrow.prev');
            const nextBtn = document.querySelector('.slider-arrow.next');

            if (slider && prevBtn && nextBtn) {
                nextBtn.addEventListener('click', () => {
                    slider.scrollBy({ left: 380, behavior: 'smooth' });
                });
                prevBtn.addEventListener('click', () => {
                    slider.scrollBy({ left: -380, behavior: 'smooth' });
                });
            }
        });
    </script>
        <a href="#top" class="scroll-top-btn">↑</a>

    @stack('scripts')
</body>
</html>
