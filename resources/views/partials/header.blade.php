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

    {{-- Open Graph --}}
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:title" content="@yield('og_title', 'Opal Tickets - Premier Bollywood Events in Texas')" />
    <meta property="og:description" content="@yield('og_description', 'Experience world-class Bollywood entertainment in Texas.')" />
    <meta property="og:image" content="{{ asset('assets/images/logos/logo.jpg') }}" />

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="{{ url('/') }}" />
    <meta name="twitter:title" content="@yield('twitter_title', 'Opal Tickets - Premier Bollywood Events in Texas')" />
    <meta name="twitter:description" content="@yield('twitter_description', 'Experience world-class Bollywood entertainment in Texas.')" />
    <meta name="twitter:image" content="{{ asset('assets/images/logos/logo.jpg') }}" />

    @stack('styles')
</head>
<body>

    {{-- ═══════════════════════
         ROW 1: Black Top Bar
         Left: email + phone
         Right: Facebook + Instagram (text links, TM-style)
         ═══════════════════════ --}}
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <span
              ><i class="fas fa-envelope"></i>
              <span class="top-bar-text">info@opaltickets.com</span></span >
                    <span>
                        <i class="fas fa-phone"></i>
                        <span class="top-bar-text">(855) OPAL-TIX</span>
                    </span>
                </div>
                <div class="top-bar-right">
                    <a href="https://www.facebook.com/profile.php?id=61587301180302"
                       target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="https://www.instagram.com/opaltickets/"
                       target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="fab fa-instagram"></i> Instagram
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════
         HEADER: Blue — 2 rows
         Row 2: Logo | Nav | Register
         Row 3: Search bar (TM-style)
         ═══════════════════════ --}}
    <header class="header" id="header">

        {{-- Row 2: Logo + Nav + Register --}}
        <div class="header-nav-row">
            <div class="container">
                <div class="header-content">

                    <a href="{{ url('/') }}" class="logo">
                        <img src="{{ asset('assets/images/logos/logo.jpg') }}" alt="Opal Tickets" />
                    </a>

                    <nav class="nav" id="nav">
                        <ul>
                            <li><a href="{{ route('index') }}" class="nav-link">Home</a></li>
                            <li><a href="{{ route('aboutus') }}" class="nav-link">Aboutus</a></li>
                            <li><a href="{{ route('events') }}"  class="nav-link">Events</a></li>
                            <li><a href="{{ route('artists') }}"  class="nav-link">Artists</a></li>
                            <li><a href="{{ route('faq') }}"  class="nav-link">FAQ</a></li>
                            <li><a href="{{ route('contactus') }}"  class="nav-link">Contactus</a></li>

                        </ul>
                    </nav>

                    <a href="#contact" class="btn-header">
                        <i class="far fa-user-circle"></i>
                        Register
                    </a>

                    <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </button>

                </div>
            </div>
        </div>

        {{-- Row 3: TM-style search bar (desktop, ≥993px) --}}
        <div class="header-search-row">
            <div class="container">
                <div class="header-search-bar">

                    {{-- LOCATION --}}
                    <div class="search-segment search-seg-location">
                        <span class="search-seg-icon"><i class="fas fa-map-marker-alt"></i></span>
                        <div class="search-seg-body">
                            <span class="search-seg-label">Location</span>
                            <input type="text" class="search-seg-input"
                                   placeholder="City or Zip Code" aria-label="Location" />
                        </div>
                    </div>

                    <div class="search-divider"></div>

                    {{-- DATES: native date picker --}}
                    <div class="search-segment search-seg-dates" onclick="this.querySelector('input[type=date]').showPicker()">
                        <span class="search-seg-icon"><i class="far fa-calendar-alt"></i></span>
                        <div class="search-seg-body">
                            <span class="search-seg-label">Dates</span>
                            <input type="date" class="search-seg-input search-seg-date-input"
                                   id="event-date" name="event_date"
                                   aria-label="Select date"
                                   placeholder="All Dates" />
                        </div>
                    </div>

                    <div class="search-divider"></div>

                    {{-- SEARCH --}}
                    <div class="search-segment search-seg-query">
                        <span class="search-seg-icon"><i class="fas fa-search"></i></span>
                        <div class="search-seg-body">
                            <span class="search-seg-label">Search</span>
                            <input type="text" class="search-seg-input"
                                   placeholder="Artist, Event or Venue"
                                   aria-label="Search" id="main-search-input" />
                        </div>
                    </div>

                    <button class="search-submit-btn" type="button" onclick="handleSearch()">
                        Search
                    </button>

                </div>
            </div>
        </div>

        {{-- Mobile search strip (≤992px) --}}
        <div class="mobile-search-strip">
            <div class="mobile-search-simple">
                <input type="text" placeholder="Search artists, events, venues..."
                       aria-label="Search" id="mobile-search-input" />
                <button type="button" onclick="handleSearch()">Search</button>
            </div>
        </div>

    </header>

    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script>
    function handleSearch() {
        const desktop = document.getElementById('main-search-input');
        const mobile  = document.getElementById('mobile-search-input');
        const q = (desktop && desktop.offsetParent ? desktop : mobile);
        if (q && q.value.trim()) {
            const sec = document.getElementById('events');
            if (sec) sec.scrollIntoView({ behavior: 'smooth' });
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        ['main-search-input', 'mobile-search-input'].f    <script>
    /* ─────────────────────────────────────────────
       SEARCH HANDLER
    ───────────────────────────────────────────── */
    function handleSearch() {
        var desktop = document.getElementById('main-search-input');
        var mobile  = document.getElementById('mobile-search-input');
        var q = (desktop && desktop.offsetParent ? desktop : mobile);
        if (q && q.value.trim()) {
            var sec = document.getElementById('events');
            if (sec) sec.scrollIntoView({ behavior: 'smooth' });
        }
    }

    </script>
