




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aaha Decor Events – Premium Event Planning & Decoration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ============================================
           RESET & BASE
           ============================================ */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue: #079BE5;
            --purple: #C34BE8;
            --orange-red: #F0441D;
            --golden-yellow: #FFD21F;
            --green: #00A875;
            --charcoal: #292929;
            --white: #FFFFFF;
            --light-bg: #F8F9FC;
            --shadow: 0 2px 20px rgba(41, 41, 41, 0.06);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light-bg);
            color: var(--charcoal);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        /* ============================================
           TOP CONTACT BAR
           ============================================ */
        .top-bar {
            background: var(--charcoal);
            padding: 0 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            font-weight: 400;
            letter-spacing: 0.3px;
            position: relative;
            z-index: 1001;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .top-bar a,
        .top-bar span {
            color: rgba(255, 255, 255, 0.85);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .top-bar a:hover {
            color: var(--golden-yellow);
        }

        .top-bar .icon {
            font-size: 13px;
            display: inline-flex;
            align-items: center;
        }

        .top-bar-social {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: 8px;
            padding-left: 20px;
            border-left: 1px solid rgba(255, 255, 255, 0.15);
        }

        .top-bar-social a {
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            transition: var(--transition);
            width: 26px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .top-bar-social a:hover {
            color: var(--golden-yellow);
            background: rgba(255, 210, 31, 0.1);
        }

        /* ============================================
           MULTICOLOR GRADIENT LINE
           ============================================ */
        .gradient-line {
            height: 4px;
            background: linear-gradient(
                90deg,
                var(--purple) 0%,
                var(--blue) 25%,
                var(--green) 50%,
                var(--golden-yellow) 75%,
                var(--orange-red) 100%
            );
            position: relative;
            z-index: 1001;
        }

        /* ============================================
           MAIN HEADER
           ============================================ */
        .main-header {
            background: var(--white);
            padding: 0 40px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        .main-header.scrolled {
            height: 68px;
            box-shadow: 0 4px 30px rgba(41, 41, 41, 0.1);
        }

        /* ============================================
           LOGO SECTION
           ============================================ */
        .logo-section {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .logo-icon {
            width: 52px;
            height: 52px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .main-header.scrolled .logo-icon {
            width: 44px;
            height: 44px;
        }

        .logo-icon svg {
            width: 100%;
            height: 100%;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .logo-text .brand-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, var(--purple), var(--blue), var(--green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .main-header.scrolled .logo-text .brand-name {
            font-size: 19px;
        }

        .logo-text .brand-name span {
            background: linear-gradient(135deg, var(--orange-red), var(--golden-yellow));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo-text .tagline {
            font-size: 10px;
            font-weight: 500;
            color: #888;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .main-header.scrolled .logo-text .tagline {
            font-size: 9px;
        }

        /* ============================================
           NAVIGATION
           ============================================ */
        .main-nav {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            color: var(--charcoal);
            border-radius: 8px;
            transition: var(--transition);
            position: relative;
            white-space: nowrap;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 16px;
            right: 16px;
            height: 2px;
            background: var(--blue);
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover {
            color: var(--blue);
        }

        .nav-link:hover::after {
            transform: scaleX(1);
        }

        .nav-link.active {
            color: var(--blue);
        }

        .nav-link.active::after {
            transform: scaleX(1);
        }

        .nav-link .arrow {
            font-size: 10px;
            transition: transform 0.3s ease;
            margin-top: 1px;
        }

        .nav-item:hover .nav-link .arrow {
            transform: rotate(180deg);
        }

        /* ============================================
           DROPDOWN MENUS
           ============================================ */
        .dropdown {
            position: absolute;
            top: calc(100% + 12px);
            left: 50%;
            transform: translateX(-50%) translateY(8px);
            background: var(--white);
            min-width: 260px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(41, 41, 41, 0.12), 0 0 0 1px rgba(41, 41, 41, 0.04);
            padding: 10px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            z-index: 100;
        }

        .dropdown::before {
            content: '';
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 16px;
            height: 16px;
            background: var(--white);
            border-radius: 3px;
            transform: translateX(-50%) rotate(45deg);
            box-shadow: -2px -2px 6px rgba(41, 41, 41, 0.04);
        }

        /* Invisible bridge to prevent gap hover loss */
        .nav-item::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 16px;
            background: transparent;
        }

        .nav-item:hover .dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            font-size: 13.5px;
            font-weight: 450;
            color: #555;
            border-radius: 10px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .dropdown-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: var(--blue);
            border-radius: 0 3px 3px 0;
            transition: height 0.25s ease;
        }

        .dropdown-item:hover {
            background: var(--light-bg);
            color: var(--blue);
            padding-left: 18px;
        }

        .dropdown-item:hover::before {
            height: 60%;
        }

        .dropdown-item .dd-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .dropdown-item:hover .dd-icon {
            transform: scale(1.1);
        }

        .dd-icon.purple { background: rgba(195, 75, 232, 0.1); }
        .dd-icon.blue { background: rgba(7, 155, 229, 0.1); }
        .dd-icon.green { background: rgba(0, 168, 117, 0.1); }
        .dd-icon.yellow { background: rgba(255, 210, 31, 0.15); }
        .dd-icon.orange { background: rgba(240, 68, 29, 0.1); }

        .dropdown-divider {
            height: 1px;
            background: #f0f0f0;
            margin: 6px 14px;
        }

        /* Services dropdown wider */
        .dropdown.services-dropdown {
            min-width: 280px;
        }

        /* ============================================
           CTA BUTTON
           ============================================ */
        .header-cta {
            flex-shrink: 0;
            margin-left: 12px;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: linear-gradient(135deg, var(--orange-red), #ff6340);
            color: var(--white);
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 15px rgba(240, 68, 29, 0.3);
        }

        .cta-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
            transition: left 0.5s ease;
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(240, 68, 29, 0.4);
        }

        .cta-btn:hover::before {
            left: 100%;
        }

        .cta-btn .arrow-icon {
            transition: transform 0.3s ease;
            font-size: 15px;
        }

        .cta-btn:hover .arrow-icon {
            transform: translateX(3px);
        }

        /* ============================================
           MOBILE HAMBURGER
           ============================================ */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            border: none;
            background: none;
            z-index: 1100;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2.5px;
            background: var(--charcoal);
            border-radius: 3px;
            transition: var(--transition);
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* ============================================
           MOBILE OVERLAY
           ============================================ */
        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(41, 41, 41, 0.5);
            backdrop-filter: blur(4px);
            z-index: 1050;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-overlay.active {
            opacity: 1;
        }

        /* ============================================
           HERO PLACEHOLDER (for demo context)
           ============================================ */
        .hero-placeholder {
            height: 85vh;
            background: linear-gradient(135deg, var(--light-bg) 0%, #eef2ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 16px;
            color: #aaa;
            font-size: 18px;
            font-weight: 500;
        }

        .hero-placeholder span {
            font-size: 14px;
            color: #ccc;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 1200px) {
            .nav-link {
                padding: 8px 12px;
                font-size: 13px;
            }
        }

        @media (max-width: 1024px) {
            .top-bar {
                padding: 0 20px;
            }

            .main-header {
                padding: 0 20px;
            }

            .hamburger {
                display: flex;
            }

            .main-nav {
                position: fixed;
                top: 0;
                right: -320px;
                width: 300px;
                height: 100vh;
                background: var(--white);
                flex-direction: column;
                align-items: stretch;
                padding: 90px 20px 30px;
                gap: 0;
                box-shadow: -10px 0 40px rgba(0, 0, 0, 0.1);
                transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 1060;
                overflow-y: auto;
            }

            .main-nav.open {
                right: 0;
            }

            .mobile-overlay {
                display: block;
            }

            .nav-link {
                padding: 14px 16px;
                font-size: 15px;
                border-radius: 10px;
            }

            .nav-link::after {
                display: none;
            }

            .nav-link:hover {
                background: var(--light-bg);
            }

            .dropdown {
                position: static;
                transform: none;
                box-shadow: none;
                border-radius: 10px;
                background: var(--light-bg);
                padding: 6px;
                max-height: 0;
                overflow: hidden;
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transition: max-height 0.4s ease, padding 0.3s ease;
                margin: 0 0 4px 0;
            }

            .dropdown::before {
                display: none;
            }

            .nav-item.mobile-open .dropdown {
                max-height: 600px;
                padding: 8px;
            }

            .nav-item::after {
                display: none;
            }

            .header-cta {
                margin-left: 0;
                margin-top: 16px;
                padding: 0 16px;
            }

            .cta-btn {
                width: 100%;
                justify-content: center;
                padding: 14px 28px;
            }
        }

        @media (max-width: 600px) {
            .top-bar {
                height: auto;
                padding: 8px 16px;
                flex-direction: column;
                gap: 4px;
            }

            .top-bar-left {
                gap: 16px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .top-bar-right {
                display: none;
            }

            .top-bar-left span:last-child {
                display: none;
            }

            .main-header {
                height: 68px;
                padding: 0 16px;
            }

            .logo-text .brand-name {
                font-size: 18px;
            }

            .logo-text .tagline {
                font-size: 8px;
                letter-spacing: 1.2px;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>
<body>

    <!-- ========== TOP CONTACT BAR ========== -->
    <div class="top-bar">
        <div class="top-bar-left">
            <a href="#">
                <span class="icon">📍</span> Chennai, Tamil Nadu
            </a>
            <a href="tel:+919876543210">
                <span class="icon">📞</span> +91 98765 43210
            </a>
            <a href="mailto:info@aahadecorevents.com">
                <span class="icon">✉️</span> info@aahadecorevents.com
            </a>
        </div>
        <div class="top-bar-right">
            <span style="color: rgba(255,255,255,0.5); font-size: 12px;">Mon – Sun: 9AM – 9PM</span>
            <div class="top-bar-social">
                <a href="#" aria-label="Facebook">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="#" aria-label="Instagram">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a href="#" aria-label="YouTube">
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- ========== GRADIENT LINE ========== -->
    <div class="gradient-line"></div>

    <!-- ========== MAIN HEADER ========== -->
    <header class="main-header" id="mainHeader">

        <!-- Logo -->
        <a href="#" class="logo-section">
            <div class="logo-icon">
                <svg viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="30" cy="30" r="28" fill="url(#logoGrad)" opacity="0.1"/>
                    <path d="M30 8L36 22H50L38.5 31L42.5 46L30 37L17.5 46L21.5 31L10 22H24L30 8Z" fill="url(#logoGrad2)"/>
                    <circle cx="30" cy="30" r="8" fill="url(#logoGrad3)" opacity="0.9"/>
                    <path d="M26 30L29 33L35 27" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <defs>
                        <linearGradient id="logoGrad" x1="0" y1="0" x2="60" y2="60">
                            <stop stop-color="#C34BE8"/>
                            <stop offset="1" stop-color="#079BE5"/>
                        </linearGradient>
                        <linearGradient id="logoGrad2" x1="10" y1="8" x2="50" y2="46">
                            <stop stop-color="#C34BE8"/>
                            <stop offset="0.35" stop-color="#079BE5"/>
                            <stop offset="0.65" stop-color="#00A875"/>
                            <stop offset="1" stop-color="#FFD21F"/>
                        </linearGradient>
                        <linearGradient id="logoGrad3" x1="22" y1="22" x2="38" y2="38">
                            <stop stop-color="#F0441D"/>
                            <stop offset="1" stop-color="#FFD21F"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <div class="logo-text">
                <div class="brand-name">Aaha <span>Decor</span> Events</div>
                <div class="tagline">Your Vision, Our Expertise</div>
            </div>
        </a>

        <!-- Navigation -->
        <nav class="main-nav" id="mainNav">
            <div class="nav-item">
                <a href="#" class="nav-link active">Home</a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">About Us</a>
            </div>

            <!-- Events Dropdown -->
            <div class="nav-item" data-dropdown>
                <a href="#" class="nav-link">
                    Events
                    <span class="arrow">▾</span>
                </a>
                <div class="dropdown">
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon purple">💍</span>
                        Wedding & Reception
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon blue">💎</span>
                        Engagement
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon green">🏢</span>
                        Corporate Events
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon yellow">🎂</span>
                        Birthday Party
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon orange">🥂</span>
                        Anniversary / Private Parties
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon green">🏠</span>
                        House Warming Ceremony
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon purple">🛕</span>
                        Temple / Social Events
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon blue">🎓</span>
                        Annual / School Day Function
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon yellow">🌸</span>
                        Puberty Ceremony
                    </a>
                </div>
            </div>

            <!-- Services Dropdown -->
            <div class="nav-item" data-dropdown>
                <a href="#" class="nav-link">
                    Our Services
                    <span class="arrow">▾</span>
                </a>
                <div class="dropdown services-dropdown">
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon purple">🌺</span>
                        Flower Decoration
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon blue">🎭</span>
                        Stage Decoration
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon green">🎧</span>
                        DJ Parties
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon yellow">💡</span>
                        Light & Sounds
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon orange">🎪</span>
                        Entertainment
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon purple">💇</span>
                        Hair Style & Makeup
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon blue">📸</span>
                        Photography & Videography
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon green">🪑</span>
                        Infrastructure & Furniture
                    </a>
                    <a href="#" class="dropdown-item">
                        <span class="dd-icon orange">🍽️</span>
                        Catering
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a href="#" class="nav-link">Gallery</a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">Blog</a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">Contact Us</a>
            </div>

            <!-- Mobile CTA -->
            <div class="header-cta mobile-only-cta" style="display:none;">
                <button class="cta-btn">
                    Get a Quote
                    <span class="arrow-icon">→</span>
                </button>
            </div>
        </nav>

        <!-- CTA Button (Desktop) -->
        <div class="header-cta desktop-cta">
            <button class="cta-btn">
                Get a Quote
                <span class="arrow-icon">→</span>
            </button>
        </div>

        <!-- Hamburger -->
        <button class="hamburger" id="hamburger" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </header>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Hero Placeholder -->
    <section class="hero-placeholder">
        <div style="font-size: 48px;">🎉</div>
        Hero Section Placeholder
        <span>Scroll down to see sticky header effect</span>
        <div style="height: 200vh;"></div>
    </section>

    <script>
        // ========== STICKY HEADER SHRINK ==========
        const header = document.getElementById('mainHeader');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // ========== MOBILE MENU ==========
        const hamburger = document.getElementById('hamburger');
        const mainNav = document.getElementById('mainNav');
        const overlay = document.getElementById('mobileOverlay');

        function toggleMenu() {
            hamburger.classList.toggle('active');
            mainNav.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.style.overflow = mainNav.classList.contains('open') ? 'hidden' : '';
        }

        hamburger.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);

        // ========== MOBILE DROPDOWN TOGGLE ==========
        const dropdownItems = document.querySelectorAll('.nav-item[data-dropdown]');
        dropdownItems.forEach(item => {
            const link = item.querySelector('.nav-link');
            link.addEventListener('click', (e) => {
                if (window.innerWidth <= 1024) {
                    e.preventDefault();
                    item.classList.toggle('mobile-open');
                    // Close other dropdowns
                    dropdownItems.forEach(other => {
                        if (other !== item) other.classList.remove('mobile-open');
                    });
                }
            });
        });

        // ========== SHOW/HIDE MOBILE CTA ==========
        function handleResize() {
            const mobileCta = document.querySelector('.mobile-only-cta');
            const desktopCta = document.querySelector('.desktop-cta');
            if (window.innerWidth <= 1024) {
                mobileCta.style.display = 'block';
                desktopCta.style.display = 'none';
            } else {
                mobileCta.style.display = 'none';
                desktopCta.style.display = 'block';
                // Reset mobile menu
                hamburger.classList.remove('active');
                mainNav.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
                dropdownItems.forEach(item => item.classList.remove('mobile-open'));
            }
        }

        window.addEventListener('resize', handleResize);
        handleResize();
    </script>

</body>
</html>
