<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - CourseHub</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #080e0c;
            --card: #111b17;
            --input: #0b1410;
            --border: #26372e;
            --text: #f0f7f2;
            --muted: #91a398;
            --green: #25c779;
            --green-light: #75e6a9;
            --danger: #fb7185;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(ellipse at 15% 15%, rgba(24, 132, 78, .17), transparent 38%),
                radial-gradient(ellipse at 85% 85%, rgba(21, 104, 67, .15), transparent 38%),
                var(--bg);
        }

        a {
            text-decoration: none;
        }

        .navbar {
            height: 76px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255,255,255,.06);
            background: rgba(8,14,12,.65);
            backdrop-filter: blur(14px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--text);
            font-size: 21px;
            font-weight: 750;
            letter-spacing: -.7px;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            color: #062414;
            background: linear-gradient(135deg, #75e6a9, #20b96c);
            box-shadow: 0 5px 18px rgba(37,199,121,.2);
        }

        .nav-right {
            color: var(--muted);
            font-size: 14px;
        }

        .nav-right a {
            color: var(--green-light);
            font-weight: 650;
            margin-left: 5px;
        }

        .container {
            min-height: calc(100vh - 76px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 20px;
        }

        .register-card {
            width: 100%;
            max-width: 470px;
            padding: 38px;
            border: 1px solid rgba(135,185,151,.13);
            border-radius: 22px;
            background: linear-gradient(145deg, rgba(20,34,27,.97), rgba(12,22,17,.98));
            box-shadow: 0 25px 80px rgba(0,0,0,.35);
            animation: appear .6s ease both;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            margin: 0 auto 19px;
            color: var(--green-light);
            border: 1px solid rgba(37,199,121,.2);
            border-radius: 16px;
            background: rgba(37,199,121,.09);
        }

        h1 {
            margin: 0;
            text-align: center;
            font-size: 27px;
            letter-spacing: -.8px;
        }

        .subtitle {
            margin: 10px 0 30px;
            color: var(--muted);
            text-align: center;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #dce9e0;
            font-size: 13px;
            font-weight: 650;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            width: 18px;
            height: 18px;
            color: #71877a;
            transform: translateY(-50%);
            pointer-events: none;
        }

        input {
            width: 100%;
            height: 49px;
            padding: 0 46px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: none;
            background: var(--input);
            color: var(--text);
            font-size: 14px;
            transition: .2s ease;
        }

        input::placeholder {
            color: #64766b;
        }

        input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(37,199,121,.1);
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 13px;
            display: grid;
            place-items: center;
            width: 27px;
            height: 27px;
            padding: 0;
            border: none;
            background: transparent;
            color: #819589;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .toggle-password:hover {
            color: var(--green-light);
        }

        .error {
            margin-top: 7px;
            color: var(--danger);
            font-size: 12px;
        }

        .password-strength {
            margin-top: 9px;
        }

        .strength-bars {
            display: flex;
            gap: 5px;
        }

        .strength-bars span {
            height: 4px;
            flex: 1;
            border-radius: 10px;
            background: #29372f;
            transition: background .2s ease;
        }

        .strength-text {
            margin-top: 6px;
            color: #71877a;
            font-size: 11px;
        }

        .alert {
            margin-bottom: 20px;
            padding: 12px 14px;
            border: 1px solid rgba(251,113,133,.2);
            border-radius: 10px;
            background: rgba(251,113,133,.08);
            color: #fda4af;
            font-size: 13px;
            line-height: 1.5;
        }

        .btn {
            width: 100%;
            height: 49px;
            margin-top: 7px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(110deg, #1eb96b, #39d98a);
            color: #052414;
            font-size: 14px;
            font-weight: 750;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(37,199,121,.16);
            transition: .25s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 28px rgba(37,199,121,.25);
            filter: brightness(1.07);
        }

        .btn:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 25px 0 20px;
            color: #718178;
            font-size: 11px;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: rgba(255,255,255,.08);
        }

        .login-text {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .login-text a {
            color: var(--green-light);
            font-weight: 700;
        }

        .login-text a:hover,
        .nav-right a:hover {
            color: #a2f5c5;
        }

        .terms {
            margin-top: 23px;
            color: #718178;
            text-align: center;
            font-size: 11px;
            line-height: 1.6;
        }

        .terms strong {
            color: #9ab0a1;
            font-weight: 600;
        }

        @media (max-width: 520px) {
            .navbar {
                height: 66px;
                padding: 0 20px;
            }

            .brand {
                font-size: 19px;
            }

            .nav-right {
                font-size: 12px;
            }

            .container {
                min-height: calc(100vh - 66px);
                padding: 30px 15px;
            }

            .register-card {
                padding: 28px 22px;
                border-radius: 18px;
            }

            h1 {
                font-size: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('login') }}" class="brand">
        <span class="brand-icon">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z"/>
                <path d="M8 12L11 15L16 9"/>
            </svg>
        </span>
        CourseHub
    </a>

    <div class="nav-right">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </div>
</nav>

<main class="container">

    <div class="register-card">

        <div class="card-icon">
            <svg width="27" height="27" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                <path d="M16 21V19C16 16.8 14.2 15 12 15H6C3.8 15 2 16.8 2 19V21"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M19 8V14M16 11H22"/>
            </svg>
        </div>

        <h1>Buat Akun Baru</h1>

        <p class="subtitle">
            Mulai perjalanan belajarmu dan tingkatkan kemampuan bersama CourseHub.
        </p>

        @if ($errors->any())
            <div class="alert">
                Terdapat beberapa kesalahan pada formulir. Silakan periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>

                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21C4 17 7.5 14 12 14C16.5 14 20 17 20 21"/>
                    </svg>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                        autofocus
                    >
                </div>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <path d="M3 7L12 13L21 7"/>
                    </svg>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10"/>
                    </svg>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                        oninput="checkPasswordStrength()"
                    >

                    <button type="button" class="toggle-password"
                            onclick="togglePassword('password', this)"
                            aria-label="Tampilkan password">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <div class="password-strength">
                    <div class="strength-bars">
                        <span id="bar1"></span>
                        <span id="bar2"></span>
                        <span id="bar3"></span>
                        <span id="bar4"></span>
                    </div>
                    <div class="strength-text" id="strengthText">
                        Gunakan kombinasi huruf dan angka.
                    </div>
                </div>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>

                <div class="input-wrapper">
                    <svg class="input-icon" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10"/>
                    </svg>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        autocomplete="new-password"
                        required
                    >

                    <button type="button" class="toggle-password"
                            onclick="togglePassword('password_confirmation', this)"
                            aria-label="Tampilkan konfirmasi password">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn">
                Buat Akun
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <div class="divider">ATAU</div>

        <div class="login-text">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>

        <div class="terms">
            Dengan mendaftar, kamu dapat mulai mengakses berbagai materi pembelajaran di
            <strong>CourseHub</strong>.
        </div>

    </div>

</main>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const isPassword = input.type === 'password';

        input.type = isPassword ? 'text' : 'password';

        button.innerHTML = isPassword
            ? `<svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M3 3L21 21"/>
                    <path d="M10.6 10.6A2 2 0 0 0 13.4 13.4"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5C18.5 5 22 12 22 12
                             S20.7 14.5 18.5 16.3"/>
                    <path d="M6.2 6.2C3.5 8.1 2 12 2 12S5.5 19 12 19
                             C13.5 19 14.8 18.7 16 18"/>
                </svg>`
            : `<svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>`;
    }

    function checkPasswordStrength() {
        const password = document.getElementById('password').value;
        const bars = [
            document.getElementById('bar1'),
            document.getElementById('bar2'),
            document.getElementById('bar3'),
            document.getElementById('bar4')
        ];

        const text = document.getElementById('strengthText');

        let score = 0;

        if (password.length >= 8) score++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^a-zA-Z0-9]/.test(password)) score++;

        const labels = [
            'Gunakan kombinasi huruf dan angka.',
            'Password lemah',
            'Password cukup kuat',
            'Password kuat',
            'Password sangat kuat'
        ];

        const colors = ['#29372f', '#fb7185', '#fbbf24', '#84cc16', '#25c779'];

        bars.forEach((bar, index) => {
            bar.style.background = index < score ? colors[score] : '#29372f';
        });

        text.textContent = password.length === 0 ? labels[0] : labels[score];
        text.style.color = password.length === 0 ? '#71877a' : colors[score];
    }
</script>

</body>
</html>