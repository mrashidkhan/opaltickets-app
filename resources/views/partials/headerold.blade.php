<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Opal Tickets - Premier Bollywood Events in Texas')</title>

    <meta name="description" content="@yield('meta_description', 'Texas\'s premier Bollywood event organizer. Experience world-class entertainment with legendary artists.')" />

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    {{-- App Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

    {{-- Favicon --}}
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/favicon_io/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon_io/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon_io/favicon-16x16.png') }}" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />

    {{-- Open Graph Meta Tags --}}
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:title" content="@yield('og_title', 'Opal Tickets - Premier Bollywood Events in Texas')" />
    <meta property="og:description" content="@yield('og_description', 'Experience world-class Bollywood entertainment in Texas. Get tickets for legendary artists and live concerts.')" />
    <meta property="og:image" content="{{ asset('assets/images/logos/logo.jpg') }}" />

    {{-- Twitter Card Meta Tags --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="{{ url('/') }}" />
    <meta name="twitter:title" content="@yield('twitter_title', 'Opal Tickets - Premier Bollywood Events in Texas')" />
    <meta name="twitter:description" content="@yield('twitter_description', 'Experience world-class Bollywood entertainment in Texas. Get tickets for legendary artists and live concerts.')" />
    <meta name="twitter:image" content="{{ asset('assets/images/logos/logo.jpg') }}" />

    {{-- Extra head content from child views --}}
    @stack('styles')
</head>
<body>

    {{-- Top Bar --}}
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <span>
                        <i class="fas fa-envelope"></i>
                        <span class="top-bar-text">
                            <a href="mailto:info@opaltickets.com">info@opaltickets.com</a>
                        </span>
                    </span>
                    <span>
                        <i class="fas fa-phone"></i>
                        <span class="top-bar-text">(855) OPAL-TIX</span>
                    </span>
                </div>
                <div class="top-bar-right">
                    <a href="https://www.facebook.com/profile.php?id=61587301180302"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/opaltickets/"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile Action Buttons (Visible only on mobile) --}}
    {{--
    <div class="mobile-action-buttons">
        <div class="container">
            <div class="mobile-buttons-wrapper">
                <a href="#events" class="mobile-btn">Events</a>
                <a href="#contact" class="mobile-btn">Contact Us</a>
            </div>
        </div>
    </div>
    --}}

    {{-- Header --}}
    <header class="header" id="header">
        <div class="container">
            <div class="header-content">

                <a href="{{ url('/') }}">
                    <div class="logo">
                        <img src="{{ asset('assets/images/logos/logo.jpg') }}" alt="Opal Tickets" />
                    </div>
                </a>

                <nav class="nav" id="nav">
                    <ul>
                        <li><a href="#home" class="nav-link">Home</a></li>
                        <li><a href="#about" class="nav-link">About</a></li>
                        <li><a href="#events" class="nav-link">Events</a></li>
                        <li><a href="#artists" class="nav-link">Artists</a></li>
                        <li><a href="#faq" class="nav-link">FAQ</a></li>
                        <li><a href="#contact" class="nav-link">Contact</a></li>
                    </ul>
                </nav>

                <a href="#contact" class="btn-header">Register</a>

                <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle menu">
                    <i class="fas fa-bars"></i>
                </button>

            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    {{-- @yield('content') --}}

    {{-- Extra scripts from child views --}}
    {{-- @stack('scripts') --}}

</body>
</html>
