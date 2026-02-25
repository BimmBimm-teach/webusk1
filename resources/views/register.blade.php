<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register — AutoDrive Showroom</title>

    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --fire: #FF4500;
            --amber: #FF8C00;
            --gold: #FFC107;
            --dark: #080808;
            --dark2: #111111;
            --dark3: #1a1a1a;
            --border: rgba(255, 69, 0, 0.15);
            --text: #f0f0f0;
            --muted: #888;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--dark);
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark2);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--fire);
            border-radius: 2px;
        }

        /* Grid bg */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 69, 0, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 69, 0, 0.04) 1px, transparent 1px);
            background-size: 70px 70px;
            pointer-events: none;
            z-index: 0;
        }

        /* Glow */
        body::after {
            content: '';
            position: fixed;
            top: -20%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 69, 0, 0.07) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── HEADER ─── */
        header {
            position: relative;
            z-index: 10;
            background: rgba(8, 8, 8, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            height: 68px;
            display: flex;
            align-items: center;
            padding: 0 5%;
        }

        .brand {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.4rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-hex {
            width: 34px;
            height: 34px;
            background: var(--fire);
            clip-path: polygon(25% 5%, 75% 5%, 100% 50%, 75% 95%, 25% 95%, 0% 50%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #fff;
        }

        .brand-fire {
            color: var(--fire);
        }

        /* ── MAIN WRAP ─── */
        .page-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            position: relative;
            z-index: 1;
        }

        /* ── REGISTER CARD ─── */
        .register-card {
            width: 100%;
            max-width: 480px;
            background: var(--dark3);
            border: 1px solid var(--border);
            position: relative;
            animation: cardIn 0.5s ease forwards;
        }

        @keyframes cardIn {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* accent bar top */
        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--fire), var(--amber));
        }

        .card-header-custom {
            padding: 32px 32px 24px;
            border-bottom: 1px solid var(--border);
            background: var(--dark2);
        }

        .card-eyebrow {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.7rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--fire);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-eyebrow::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--fire);
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.2
            }
        }

        .card-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1;
        }

        .card-body-custom {
            padding: 28px 32px 32px;
        }

        /* Alert */
        .alert-success-custom {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #5cb85c;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form groups */
        .form-group-custom {
            margin-bottom: 20px;
        }

        .form-label-custom {
            font-size: 0.7rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .label-icon {
            width: 20px;
            height: 20px;
            background: rgba(255, 69, 0, 0.1);
            border: 1px solid rgba(255, 69, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: var(--fire);
        }

        .form-control-custom {
            width: 100%;
            background: var(--dark2);
            border: 1px solid rgba(255, 255, 255, 0.07);
            color: var(--text);
            padding: 13px 16px;
            font-family: 'Barlow', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.3s, box-shadow 0.3s;
            outline: none;
            border-radius: 0;
        }

        .form-control-custom::placeholder {
            color: #444;
        }

        .form-control-custom:focus {
            border-color: var(--fire);
            box-shadow: 0 0 0 3px rgba(255, 69, 0, 0.12);
        }

        .form-control-custom[readonly] {
            background: rgba(255, 69, 0, 0.05);
            border-color: rgba(255, 69, 0, 0.2);
            color: var(--fire);
            cursor: not-allowed;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            padding: 15px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            background: linear-gradient(90deg, var(--fire), var(--amber));
            color: #fff;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
            margin-top: 8px;
        }

        .btn-submit:hover {
            filter: brightness(1.1);
            box-shadow: 0 8px 30px rgba(255, 69, 0, 0.45);
            transform: translateY(-2px);
        }

        /* Divider */
        .card-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 24px 0 20px;
        }

        /* Login link */
        .login-link-text {
            text-align: center;
            font-size: 0.82rem;
            color: var(--muted);
        }

        .login-link-text a {
            color: var(--fire);
            text-decoration: none;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 0.88rem;
            transition: color 0.3s;
        }

        .login-link-text a:hover {
            color: var(--amber);
        }

        /* ── FOOTER ─── */
        footer {
            position: relative;
            z-index: 1;
            background: var(--dark2);
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 18px;
        }

        footer p {
            font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: 2px;
            font-size: 0.78rem;
            color: var(--muted);
            margin: 0;
        }

        footer p span {
            color: var(--fire);
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <a href="/" class="brand">
            <div class="brand-hex">⬡</div>
            Auto<span class="brand-fire">Drive</span>
        </a>
    </header>

    <!-- MAIN -->
    <div class="page-wrap">
        <div class="register-card">

            <div class="card-header-custom">
                <div class="card-eyebrow">Buat Akun Baru</div>
                <div class="card-title">Form Register</div>
            </div>

            <div class="card-body-custom">

                @if (session('message'))
                    <div class="alert-success-custom">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ session('message') }}
                    </div>
                @endif

                <form action="{{ route('actionregister') }}" method="post">
                    @csrf

                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <div class="label-icon"><i class="bi bi-envelope-fill"></i></div>
                            Email
                        </label>
                        <input type="email" name="email" class="form-control-custom" placeholder="contoh@email.com"
                            required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <div class="label-icon"><i class="bi bi-person-fill"></i></div>
                            Username
                        </label>
                        <input type="text" name="username" class="form-control-custom" placeholder="Username Anda"
                            required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <div class="label-icon"><i class="bi bi-key-fill"></i></div>
                            Password
                        </label>
                        <input type="password" name="password" class="form-control-custom" placeholder="••••••••"
                            required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">
                            <div class="label-icon"><i class="bi bi-shield-fill"></i></div>
                            Role
                        </label>
                        <input type="text" name="role" class="form-control-custom" value="Guest" readonly>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="bi bi-person-plus-fill"></i>
                        DAFTAR SEKARANG
                    </button>

                    <hr class="card-divider">

                    <p class="login-link-text">
                        Sudah punya akun? &nbsp;
                        <a href="/admin">Login Disini</a>
                    </p>

                </form>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 Auto<span>Drive</span> Showroom — All Rights Reserved</p>
    </footer>

    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
