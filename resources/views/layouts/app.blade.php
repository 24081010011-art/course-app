<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CourseHub')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #0b110e;
            --surface: #121b16;
            --surface-hover: #19251d;
            --emerald: #36c879;
            --emerald-light: #8de4aa;
            --text: #edf3ee;
            --muted: #89968d;
            --border: #26372c;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            height: 76px;
            background: rgba(11, 17, 14, .94);
            border-bottom: 1px solid rgba(69, 103, 77, .25);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            transition: background .3s, box-shadow .3s;
        }

        .navbar.scrolled {
            background: rgba(11, 17, 14, .98);
            box-shadow: 0 8px 30px rgba(0, 0, 0, .25);
        }

        .nav-container {
            max-width: 1400px;
            height: 100%;
            padding: 0 5%;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* BRAND */

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            border-radius: 11px;
            background: linear-gradient(135deg, #38d985, #168b4b);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(54, 200, 121, .2);
            transition: transform .35s, box-shadow .35s;
        }

        .brand:hover .brand-icon {
            transform: rotate(-8deg) scale(1.08);
            box-shadow: 0 5px 22px rgba(54, 200, 121, .4);
        }

        .brand-icon svg {
            width: 23px;
            height: 23px;
            stroke: #07140b;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #f1f6f2;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: var(--emerald-light);
        }

        .brand-tagline {
            color: #75847a;
            font-size: 9px;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        /* NAV LINKS */

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 7px;
            height: 100%;
        }

        .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 9px;
            height: 42px;
            padding: 0 16px;
            border-radius: 6px;
            color: #a0ada4;
            font-size: 12px;
            font-weight: 600;
            transition: color .25s, background .25s, transform .25s;
        }

        .nav-link svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
            stroke-width: 1.8;
            transition: transform .25s;
        }

        .nav-link:hover {
            color: #a6edbc;
            background: rgba(54, 200, 121, .08);
            transform: translateY(-2px);
        }

        .nav-link:hover svg {
            transform: scale(1.12);
        }

        .nav-link.active {
            color: #9aeab2;
            background: rgba(54, 200, 121, .11);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -17px;
            left: 17px;
            right: 17px;
            height: 2px;
            border-radius: 10px;
            background: linear-gradient(90deg, #28b968, #9aeab2);
            animation: indicator .3s ease;
        }

        @keyframes indicator {
            from {
                transform: scaleX(.3);
                opacity: 0;
            }

            to {
                transform: scaleX(1);
                opacity: 1;
            }
        }

        /* RIGHT SIDE */

        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-divider {
            width: 1px;
            height: 29px;
            background: #2b3b30;
        }

        /* PROFILE */

        .profile-wrapper {
            position: relative;
        }

        .profile-button {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px 6px 6px;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 7px;
            cursor: pointer;
            transition: .25s;
        }

        .profile-button:hover,
        .profile-button.open {
            background: #17251b;
            border-color: #304a36;
        }

        .profile-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3acb7b, #176e3e);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #07140b;
            font-size: 13px;
            font-weight: 800;
            overflow: hidden;
            flex-shrink: 0;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-info {
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .profile-name {
            color: #e9f0eb;
            font-size: 11px;
            font-weight: 700;
            max-width: 110px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .profile-role {
            color: #829087;
            font-size: 9px;
            text-transform: capitalize;
        }

        .profile-arrow {
            width: 14px;
            height: 14px;
            stroke: #87968b;
            transition: transform .25s;
        }

        .profile-button.open .profile-arrow {
            transform: rotate(180deg);
        }

        /* PROFILE DROPDOWN */

        .profile-dropdown {
            position: absolute;
            top: calc(100% + 14px);
            right: 0;
            width: 220px;
            padding: 8px;
            background: #141e17;
            border: 1px solid #304337;
            border-radius: 8px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .4);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px) scale(.97);
            transform-origin: top right;
            transition: opacity .2s, transform .2s, visibility .2s;
        }

        .profile-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        .dropdown-header {
            padding: 12px;
            border-bottom: 1px solid #293a2e;
            margin-bottom: 6px;
        }

        .dropdown-header strong {
            display: block;
            color: #edf3ee;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .dropdown-header span {
            color: #829087;
            font-size: 10px;
        }

        .dropdown-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            border: none;
            border-radius: 5px;
            background: transparent;
            color: #aebbb2;
            font-size: 11px;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            transition: .2s;
        }

        .dropdown-item svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
        }

        .dropdown-item:hover {
            background: #203327;
            color: #9aeab2;
            padding-left: 16px;
        }

        .dropdown-item.logout {
            color: #e38b8b;
        }

        .dropdown-item.logout:hover {
            background: rgba(190, 65, 65, .1);
            color: #ffaaaa;
        }

        .dropdown-divider {
            height: 1px;
            background: #293a2e;
            margin: 6px 3px;
        }

        /* MOBILE BUTTON */

        .mobile-toggle {
            display: none;
            width: 39px;
            height: 39px;
            align-items: center;
            justify-content: center;
            border: 1px solid #304337;
            border-radius: 6px;
            background: #142019;
            color: #9aeab2;
            cursor: pointer;
        }

        .mobile-toggle svg {
            width: 21px;
            height: 21px;
            stroke: currentColor;
        }

        /* MAIN CONTENT */

        .main-content {
            min-height: calc(100vh - 76px);
        }

        /* ALERT */

        .alert-container {
            max-width: 1300px;
            padding: 15px 5% 0;
            margin: auto;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 5px;
            font-size: 12px;
            margin-bottom: 10px;
            animation: alertIn .35s ease;
        }

        .alert-success {
            color: #9aeab2;
            background: #173321;
            border: 1px solid #315c3d;
        }

        .alert-error {
            color: #f2a0a0;
            background: #321b1b;
            border: 1px solid #603535;
        }

        @keyframes alertIn {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* FOOTER */

        .footer {
            border-top: 1px solid #26372c;
            padding: 22px 5%;
            background: #0d1510;
        }

        .footer-inner {
            max-width: 1300px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .footer-brand {
            color: #8de4aa;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 800;
        }

        .footer-text {
            color: #647369;
            font-size: 10px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .nav-container {
                padding: 0 4%;
            }

            .nav-menu {
                gap: 0;
            }

            .nav-link {
                padding: 0 11px;
                font-size: 11px;
            }

            .profile-info,
            .profile-arrow {
                display: none;
            }

            .nav-right {
                gap: 10px;
            }
        }

        @media (max-width: 650px) {

            .navbar {
                height: 68px;
            }

            .nav-container {
                padding: 0 18px;
            }

            .brand-name {
                font-size: 16px;
            }

            .brand-icon {
                width: 36px;
                height: 36px;
            }

            .mobile-toggle {
                display: flex;
            }

            .nav-right {
                gap: 9px;
            }

            .nav-divider {
                display: none;
            }

            .profile-button {
                padding: 3px;
            }

            .profile-avatar {
                width: 34px;
                height: 34px;
            }

            .nav-menu {
                position: absolute;
                top: 68px;
                left: 0;
                right: 0;
                height: auto;
                padding: 12px 18px 17px;
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 5px;
                background: #101a13;
                border-bottom: 1px solid #304337;
                opacity: 0;
                visibility: hidden;
                transform: translateY(-10px);
                transition: .25s;
            }

            .nav-menu.show {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            .nav-link {
                height: 45px;
                padding: 0 13px;
                font-size: 12px;
            }

            .nav-link.active::after {
                left: auto;
                right: 12px;
                top: 12px;
                bottom: 12px;
                width: 2px;
                height: auto;
            }

            .profile-dropdown {
                right: -4px;
                top: calc(100% + 12px);
            }

            .main-content {
                min-height: calc(100vh - 68px);
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    @yield('styles')
</head>


<body>

    {{-- =========================
         NAVBAR
    ========================== --}}

    <header class="navbar" id="navbar">

        <div class="nav-container">

            {{-- BRAND --}}
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="brand">

                <div class="brand-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M3 7.5 12 3l9 4.5-9 4.5L3 7.5Z"/>
                        <path d="M6.5 10.5v5L12 18l5.5-2.5v-5"/>
                        <path d="M21 8v7"/>
                    </svg>
                </div>

                <div class="brand-text">
                    <div class="brand-name">Course<span>Hub.</span></div>
                    <div class="brand-tagline">Learn. Grow. Achieve.</div>
                </div>

            </a>


            @auth

                {{-- NAVIGATION --}}
                <nav class="nav-menu" id="navMenu">

                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                            <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                            <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                            <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                        </svg>

                        Dashboard
                    </a>


                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('courses.index') }}"
                           class="nav-link {{ request()->routeIs('courses.index', 'courses.create', 'courses.edit') ? 'active' : '' }}">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/>
                                <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                                <path d="M8 7h8M8 10h6"/>
                            </svg>

                            Kelola Course
                        </a>

                    @else

                        <a href="{{ route('catalog.index') }}"
                        class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}">

                            <svg viewBox="0 0 24 24" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m16 16 4 4"/>
                                <path d="M8.5 11h5M11 8.5v5"/>
                            </svg>

                            Katalog Course
                        </a>

                        <a href="{{ route('student.my-courses') }}"
                        class="nav-link {{ request()->routeIs('student.my-courses') ? 'active' : '' }}">

                            <svg viewBox="0 0 24 24" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                                <path d="M8 7h8M8 11h6"/>
                            </svg>

                            Course Saya
                        </a>

                    @endif

                </nav>


                {{-- RIGHT NAV --}}
                <div class="nav-right">

                    <div class="nav-divider"></div>


                    {{-- PROFILE DROPDOWN --}}
                    <div class="profile-wrapper">

                        <button type="button"
                                class="profile-button"
                                id="profileButton">

                            <div class="profile-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <div class="profile-info">

                                <span class="profile-name">
                                    {{ auth()->user()->name }}
                                </span>

                                <span class="profile-role">
                                    {{ auth()->user()->role }}
                                </span>

                            </div>

                            <svg class="profile-arrow"
                                 id="profileArrow"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>

                        </button>


                        {{-- DROPDOWN --}}
                        <div class="profile-dropdown" id="profileDropdown">

                            <div class="dropdown-header">

                                <strong>{{ auth()->user()->name }}</strong>

                                <span>
                                    {{ auth()->user()->email }}
                                </span>

                            </div>


                            <a href="{{ route('dashboard') }}"
                               class="dropdown-item">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                </svg>

                                Profil Saya
                            </a>


                            <div class="dropdown-divider"></div>


                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="dropdown-item logout">

                                    <svg viewBox="0 0 24 24" fill="none"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M10 17l5-5-5-5"/>
                                        <path d="M15 12H3"/>
                                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                                    </svg>

                                    Keluar
                                </button>

                            </form>

                        </div>

                    </div>


                    {{-- MOBILE MENU BUTTON --}}
                    <button type="button"
                            class="mobile-toggle"
                            id="mobileToggle"
                            aria-label="Buka menu">

                        <svg id="menuIcon"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke-width="2"
                             stroke-linecap="round">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>

                    </button>

                </div>

            @endauth

        </div>

    </header>


    {{-- =========================
         ALERT NOTIFICATION
    ========================== --}}

    <div class="alert-container">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

    </div>


    {{-- =========================
         MAIN CONTENT
    ========================== --}}

    <main class="main-content">

        @yield('content')

    </main>


    {{-- =========================
         FOOTER
    ========================== --}}

    <footer class="footer">

        <div class="footer-inner">

            <div class="footer-brand">
                CourseHub.
            </div>

            <div class="footer-text">
                © {{ date('Y') }} CourseHub. All rights reserved.
            </div>

            <div class="footer-text">
                Learn something new every day.
            </div>

        </div>

    </footer>


    {{-- =========================
         JAVASCRIPT
    ========================== --}}

    <script>

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', function () {
            if (window.scrollY > 15) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });


        // Profile dropdown
        const profileButton = document.getElementById('profileButton');
        const profileDropdown = document.getElementById('profileDropdown');

        if (profileButton && profileDropdown) {

            profileButton.addEventListener('click', function (event) {

                event.stopPropagation();

                profileDropdown.classList.toggle('show');
                profileButton.classList.toggle('open');

            });

            document.addEventListener('click', function (event) {

                if (!profileDropdown.contains(event.target)) {

                    profileDropdown.classList.remove('show');
                    profileButton.classList.remove('open');

                }

            });

        }


        // Mobile navigation
        const mobileToggle = document.getElementById('mobileToggle');
        const navMenu = document.getElementById('navMenu');
        const menuIcon = document.getElementById('menuIcon');

        if (mobileToggle && navMenu) {

            mobileToggle.addEventListener('click', function () {

                navMenu.classList.toggle('show');

                if (navMenu.classList.contains('show')) {

                    menuIcon.innerHTML = `
                        <path d="m6 6 12 12M18 6 6 18"/>
                    `;

                } else {

                    menuIcon.innerHTML = `
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    `;

                }

            });

        }


        // Close mobile menu after clicking a link
        document.querySelectorAll('.nav-link').forEach(function (link) {

            link.addEventListener('click', function () {

                if (navMenu) {
                    navMenu.classList.remove('show');
                }

            });

        });

    </script>

    @yield('scripts')

</body>

</html>