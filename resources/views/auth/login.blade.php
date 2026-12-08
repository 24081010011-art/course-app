<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b110e">

    <title>Login - CourseHub</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #0b110e;
            color: #edf4ef;
            overflow-x: hidden;
        }

        /* BACKGROUND */

        .background-glow {
            position: fixed;
            pointer-events: none;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .15;
            z-index: 0;
        }

        .glow-one {
            width: 400px;
            height: 400px;
            background: #21a45a;
            top: -180px;
            left: -100px;
        }

        .glow-two {
            width: 350px;
            height: 350px;
            background: #147b4a;
            right: -120px;
            bottom: -150px;
        }

        /* NAVBAR */

        .navbar {
            position: relative;
            z-index: 2;
            height: 76px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(143, 190, 155, .10);
            background: rgba(11, 17, 14, .75);
            backdrop-filter: blur(15px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
        }

        .brand-icon {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #102117;
            background: linear-gradient(135deg, #a0edb5, #42bd72);
            box-shadow: 0 4px 18px rgba(69, 194, 112, .18);
        }

        .brand-icon svg {
            width: 21px;
            height: 21px;
        }

        .brand-name {
            color: #edf4ef;
            font-size: 20px;
            font-weight: 750;
            letter-spacing: -.7px;
        }

        .brand-name span {
            color: #7cdb99;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #84948a;
            font-size: 12px;
        }

        .nav-link {
            color: #8de4aa;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .nav-link:hover {
            color: #b2f2c3;
        }

        /* MAIN */

        .main-container {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 76px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 440px;
            animation: fadeUp .65s ease both;
        }

        /* LOGIN CARD */

        .login-card {
            position: relative;
            overflow: hidden;
            padding: 39px 38px 33px;
            background: linear-gradient(
                145deg,
                rgba(22, 34, 27, .97),
                rgba(15, 24, 19, .98)
            );
            border: 1px solid #2b4031;
            border-radius: 13px;
            box-shadow:
                0 25px 70px rgba(0, 0, 0, .28),
                0 0 35px rgba(47, 148, 81, .045);
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(
                90deg,
                #287c45,
                #8be6a5,
                #287c45
            );
            background-size: 200% 100%;
            animation: gradientMove 5s linear infinite;
        }

        /* HEADER */

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-icon {
            width: 61px;
            height: 61px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 19px;
            border-radius: 17px;
            color: #a3edb7;
            background: linear-gradient(
                145deg,
                rgba(68, 163, 91, .24),
                rgba(31, 94, 53, .13)
            );
            border: 1px solid rgba(117, 216, 143, .22);
        }

        .login-icon svg {
            width: 29px;
            height: 29px;
        }

        .login-header h1 {
            color: #f0f6f1;
            font-size: 25px;
            font-weight: 750;
            letter-spacing: -.7px;
            margin-bottom: 9px;
        }

        .login-header p {
            color: #8d9d92;
            font-size: 12px;
            line-height: 1.7;
        }

        /* ALERT */

        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(91, 202, 128, .28);
            border-radius: 7px;
            background: rgba(41, 124, 66, .13);
            color: #9be8ae;
            font-size: 12px;
        }

        .alert-success svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(239, 91, 91, .25);
            border-radius: 7px;
            background: rgba(160, 45, 45, .12);
            color: #f2a0a0;
            font-size: 12px;
            line-height: 1.6;
        }

        /* FORM */

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 9px;
            color: #cbd8ce;
            font-size: 12px;
            font-weight: 650;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #74877a;
            pointer-events: none;
            transition: .2s;
        }

        .form-input {
            width: 100%;
            height: 48px;
            padding: 0 45px 0 43px;
            outline: none;
            border: 1px solid #304235;
            border-radius: 7px;
            background: #101a14;
            color: #edf4ef;
            font-family: inherit;
            font-size: 12px;
            transition: .25s ease;
        }

        .form-input::placeholder {
            color: #627167;
        }

        .form-input:hover {
            border-color: #45634c;
        }

        .form-input:focus {
            border-color: #66c982;
            background: #142119;
            box-shadow: 0 0 0 3px rgba(102, 201, 130, .10);
        }

        .input-wrapper:focus-within .input-icon {
            color: #8de4aa;
        }

        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 27px;
            height: 27px;
            border: none;
            background: transparent;
            color: #77897c;
            cursor: pointer;
            transition: .2s;
        }

        .password-toggle:hover {
            color: #a2e9b5;
        }

        .password-toggle svg {
            width: 18px;
            height: 18px;
        }

        /* ERROR */

        .field-error {
            margin-top: 7px;
            color: #f18c8c;
            font-size: 11px;
        }

        .form-input.is-invalid {
            border-color: #bd6262;
        }

        /* REMEMBER */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 2px 0 23px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #91a095;
            font-size: 11px;
            cursor: pointer;
        }

        .remember-label input {
            width: 14px;
            height: 14px;
            accent-color: #65d68a;
            cursor: pointer;
        }

        /* BUTTON */

        .login-button {
            width: 100%;
            height: 49px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            border-radius: 7px;
            background: linear-gradient(110deg, #3ba861, #76db94);
            background-size: 150% 100%;
            color: #102117;
            font-family: inherit;
            font-size: 13px;
            font-weight: 750;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(64, 177, 98, .13);
            transition: .3s ease;
        }

        .login-button:hover {
            background-position: 100% 0;
            transform: translateY(-2px);
            box-shadow: 0 9px 25px rgba(64, 177, 98, .23);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button svg {
            width: 17px;
            height: 17px;
        }

        /* DIVIDER */

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 25px 0;
            color: #68796d;
            font-size: 10px;
        }

        .divider::before,
        .divider::after {
            content: '';
            height: 1px;
            flex: 1;
            background: #29392e;
        }

        /* FOOTER */

        .register-text {
            text-align: center;
            color: #89978d;
            font-size: 11px;
        }

        .register-text a {
            color: #8de4aa;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .register-text a:hover {
            color: #b1f0c1;
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 25px;
            color: #64746a;
            font-size: 10px;
        }

        .security-note svg {
            width: 14px;
            height: 14px;
            color: #78bf8d;
        }

        .page-footer {
            margin-top: 22px;
            text-align: center;
            color: #536258;
            font-size: 10px;
        }

        /* ANIMATION */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes gradientMove {
            from {
                background-position: 0% 50%;
            }

            to {
                background-position: 200% 50%;
            }
        }

        /* RESPONSIVE */

        @media(max-width: 520px) {
            .navbar {
                height: 65px;
                padding: 0 20px;
            }

            .brand-name {
                font-size: 18px;
            }

            .nav-right {
                font-size: 10px;
            }

            .main-container {
                min-height: calc(100vh - 65px);
                padding: 35px 15px;
            }

            .login-card {
                padding: 32px 23px 27px;
            }

            .login-header h1 {
                font-size: 23px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="background-glow glow-one"></div>
    <div class="background-glow glow-two"></div>

    {{-- NAVBAR --}}

    <nav class="navbar">

        <a href="{{ route('login') }}" class="brand">

            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                    <path d="M4 5.5v12"/>
                    <path d="M8 7h8M8 11h8"/>
                </svg>
            </div>

            <div class="brand-name">
                Course<span>Hub.</span>
            </div>

        </a>

        <div class="nav-right">
            Belum punya akun?
            <a href="{{ route('register') }}" class="nav-link">
                Daftar
            </a>
        </div>

    </nav>


    {{-- LOGIN CONTENT --}}

    <main class="main-container">

        <div class="login-wrapper">

            <div class="login-card">

                {{-- HEADER --}}

                <div class="login-header">

                    <div class="login-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <path d="M10 17l5-5-5-5"/>
                            <path d="M15 12H3"/>
                        </svg>
                    </div>

                    <h1>Selamat Datang Kembali!</h1>

                    <p>
                        Masuk ke akunmu dan lanjutkan perjalanan
                        belajar bersama CourseHub.
                    </p>

                </div>


                {{-- SUCCESS MESSAGE --}}

                @if (session('success'))

                    <div class="alert-success">

                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>

                        {{ session('success') }}

                    </div>

                @endif


                {{-- VALIDATION ERRORS --}}

                @if ($errors->any())

                    <div class="alert-error">
                        Email atau password tidak sesuai.
                        Silakan periksa kembali data yang kamu masukkan.
                    </div>

                @endif


                {{-- LOGIN FORM --}}

                <form action="{{ route('login.process') }}" method="POST">

                    @csrf

                    {{-- EMAIL --}}

                    <div class="form-group">

                        <label for="email" class="form-label">
                            Alamat Email
                        </label>

                        <div class="input-wrapper">

                            <svg class="input-icon" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                autocomplete="email"
                                required
                                autofocus
                            >

                        </div>

                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- PASSWORD --}}

                    <div class="form-group">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <svg class="input-icon" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                <path d="M12 14v3"/>
                            </svg>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                            >

                                <svg id="eyeIcon" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                            </button>

                        </div>

                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                    </div>


                    {{-- REMEMBER ME --}}

                    <div class="form-options">

                        <label class="remember-label">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >
                            Ingat saya
                        </label>

                    </div>


                    {{-- SUBMIT BUTTON --}}

                    <button type="submit" class="login-button">

                        Masuk ke Akun

                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m13 6 6 6-6 6"/>
                        </svg>

                    </button>

                </form>


                {{-- DIVIDER --}}

                <div class="divider">
                    MULAI PERJALANAN BELAJARMU
                </div>


                {{-- REGISTER LINK --}}

                <div class="register-text">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">
                        Daftar sekarang
                    </a>
                </div>


                {{-- SECURITY NOTE --}}

                <div class="security-note">

                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>

                    Akun dan aktivitas belajarmu terlindungi.

                </div>

            </div>


            <div class="page-footer">
                © {{ date('Y') }} CourseHub. Learn, Grow, and Achieve.
            </div>

        </div>

    </main>


    {{-- PASSWORD VISIBILITY --}}

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            this.setAttribute('aria-pressed', isHidden);
            this.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            if (isHidden) {

                eyeIcon.innerHTML = `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15.8 15.8 0 0 1-3.1 3.8"/>
                    <path d="M6.2 6.2C3.5 8.1 2 12 2 12s3.5 7 10 7c1.2 0 2.3-.2 3.3-.6"/>
                `;

            } else {

                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;

            }

        });
    </script>

</body>
</html>