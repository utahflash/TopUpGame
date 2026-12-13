
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>Login Admin — TopUpZone</title>

    <style>
        :root {
            --bg: #080f1e;
            --panel: #111e32;
            --blue: #3984ff;
            --text: #f5f8ff;
            --muted: #96a8c4;
            --border: rgba(160,188,232,.14);
            --danger: #ff929f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: grid;
            place-items: center;
            color: var(--text);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(42,105,211,.17), transparent 35%),
                radial-gradient(ellipse at 95% 90%, rgba(89,74,205,.12), transparent 33%),
                var(--bg);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        input,
        button {
            font: inherit;
        }

        .login-shell {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: min(1120px, 100%);
            min-height: 650px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: #0d182a;
            box-shadow: 0 35px 100px rgba(0,0,0,.38);
        }

        .visual-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-width: 0;
            padding: 36px;
            overflow: hidden;
            border-right: 1px solid var(--border);
            background:
                radial-gradient(ellipse at 75% 25%, rgba(58,130,255,.25), transparent 37%),
                linear-gradient(145deg,#172b49,#101c30 72%);
        }

        .visual-panel::before {
            position: absolute;
            top: 120px;
            right: -135px;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(127,177,255,.14);
            border-radius: 50%;
            box-shadow:
                0 0 0 42px rgba(127,177,255,.025),
                0 0 0 84px rgba(127,177,255,.025);
            content: "";
        }

        .visual-panel::after {
            position: absolute;
            right: 40px;
            bottom: 105px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(48,114,236,.22);
            filter: blur(65px);
            content: "";
        }

        .brand {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 11px;
            width: fit-content;
            font-size: 22px;
            font-weight: 850;
            letter-spacing: -.8px;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 13px;
            color: white;
            background: linear-gradient(145deg,#68b2ff,#2764ed);
            box-shadow: 0 8px 25px rgba(57,132,255,.25);
        }

        .brand-mark svg {
            width: 23px;
            height: 23px;
        }

        .brand-name span {
            color: #70b0ff;
        }

        .visual-content {
            position: relative;
            z-index: 1;
            margin: 45px 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid rgba(103,170,255,.2);
            border-radius: 999px;
            color: #a9ceff;
            background: rgba(54,119,227,.12);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #65adff;
            box-shadow: 0 0 12px rgba(101,173,255,.8);
        }

        .visual-content h1 {
            max-width: 440px;
            margin: 24px 0 17px;
            font-size: clamp(36px,4vw,51px);
            line-height: 1.1;
            letter-spacing: -2.2px;
        }

        .visual-content h1 span {
            color: #78b6ff;
        }

        .visual-content p {
            max-width: 380px;
            margin: 0;
            color: #a7b8d1;
            font-size: 13px;
            line-height: 1.9;
        }

        .game-visual {
            position: relative;
            display: grid;
            place-items: center;
            width: 185px;
            height: 145px;
            margin: 34px 0 0 12px;
            border: 1px solid rgba(154,192,255,.22);
            border-radius: 28px;
            background: linear-gradient(145deg,rgba(255,255,255,.10),rgba(255,255,255,.025));
            box-shadow: 0 25px 60px rgba(0,0,0,.20);
            transform: rotate(-5deg);
        }

        .game-visual::before,
        .game-visual::after {
            position: absolute;
            border: 1px solid rgba(123,177,255,.13);
            border-radius: 23px;
            content: "";
        }

        .game-visual::before {
            inset: 11px;
        }

        .game-visual::after {
            inset: -12px 17px;
            transform: rotate(9deg);
        }

        .controller {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            width: 105px;
            height: 75px;
            border: 1px solid rgba(188,215,255,.42);
            border-radius: 23px;
            color: #a9ceff;
            background: linear-gradient(145deg,#315b96,#172e52);
            box-shadow: 0 15px 35px rgba(0,0,0,.25);
        }

        .controller svg {
            width: 58px;
            height: 58px;
        }

        .feature-list {
            display: grid;
            gap: 13px;
            margin-top: 29px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #c4d4e9;
            font-size: 11px;
        }

        .feature-check {
            display: grid;
            place-items: center;
            width: 23px;
            height: 23px;
            flex-shrink: 0;
            border: 1px solid rgba(105,169,255,.15);
            border-radius: 8px;
            color: #83bcff;
            background: rgba(57,132,255,.12);
            font-size: 12px;
        }

        .visual-footer {
            position: relative;
            z-index: 1;
            color: #8298b8;
            font-size: 10px;
            line-height: 1.8;
        }

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            padding: 45px;
            background: linear-gradient(145deg,#101c2f,#0c1626);
        }

        .form-content {
            width: 100%;
            max-width: 370px;
        }

        .mobile-brand {
            display: none;
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .mini-label {
            display: block;
            margin-bottom: 12px;
            color: #76b3ff;
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .form-heading h2 {
            margin: 0 0 12px;
            font-size: 32px;
            letter-spacing: -1.2px;
        }

        .form-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .alert {
            margin-bottom: 21px;
            padding: 13px 15px;
            border: 1px solid rgba(255,146,159,.22);
            border-radius: 12px;
            color: var(--danger);
            background: rgba(255,100,122,.07);
            font-size: 11px;
            line-height: 1.8;
        }

        .alert ul {
            margin: 0;
            padding-left: 17px;
        }

        .alert p {
            margin: 0;
        }

        .field {
            margin-bottom: 20px;
        }

        .field-label {
            display: block;
            margin-bottom: 9px;
            color: #e4edfc;
            font-size: 11px;
            font-weight: 750;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap > svg {
            position: absolute;
            top: 50%;
            left: 14px;
            width: 18px;
            height: 18px;
            color: #8196b7;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .control {
            width: 100%;
            height: 49px;
            padding: 0 44px;
            border: 1px solid rgba(148,176,219,.16);
            border-radius: 13px;
            outline: 0;
            color: white;
            background: #0b1525;
            font-size: 12px;
            transition: border-color .2s, box-shadow .2s;
        }

        .control::placeholder {
            color: #637895;
        }

        .control:focus {
            border-color: rgba(75,147,255,.78);
            box-shadow: 0 0 0 3px rgba(57,132,255,.1);
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 11px;
            display: grid;
            place-items: center;
            width: 29px;
            height: 29px;
            padding: 0;
            border: 0;
            border-radius: 8px;
            color: #8196b7;
            background: transparent;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .toggle-password:hover {
            color: white;
            background: rgba(255,255,255,.05);
        }

        .toggle-password svg {
            width: 17px;
            height: 17px;
        }

        .submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 49px;
            margin-top: 8px;
            border: 0;
            border-radius: 13px;
            color: white;
            background: linear-gradient(100deg,#2868e1,#438fff);
            box-shadow: 0 10px 28px rgba(45,112,233,.2);
            font-size: 12px;
            font-weight: 850;
            cursor: pointer;
            transition: .2s ease;
        }

        .submit-button:hover {
            background: #5596ff;
            box-shadow: 0 12px 30px rgba(45,112,233,.32);
            transform: translateY(-2px);
        }

        .submit-button svg {
            width: 17px;
            height: 17px;
        }

        .security-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 22px;
            padding: 13px;
            border: 1px solid rgba(148,176,219,.10);
            border-radius: 12px;
            color: #8fa5c3;
            background: rgba(255,255,255,.02);
            font-size: 10px;
            line-height: 1.8;
        }

        .security-note svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            margin-top: 1px;
            color: #7db6ff;
        }

        .form-divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 25px 0;
            color: #7589a6;
            font-size: 10px;
        }

        .form-divider::before,
        .form-divider::after {
            flex: 1;
            height: 1px;
            background: var(--border);
            content: "";
        }

        .back-links {
            display: grid;
            gap: 13px;
            text-align: center;
        }

        .back-links a {
            color: #80baff;
            font-size: 11px;
            font-weight: 750;
        }

        .back-links a:hover {
            color: white;
        }

        .back-links .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #7e92b1;
            font-size: 10px;
            font-weight: 500;
        }

        .back-home svg {
            width: 14px;
            height: 14px;
        }

        @media (max-width: 800px) {
            body {
                padding: 15px;
            }

            .login-shell {
                width: min(500px,100%);
                min-height: 0;
                grid-template-columns: 1fr;
                border-radius: 25px;
            }

            .visual-panel {
                display: none;
            }

            .form-panel {
                padding: 34px 27px;
            }

            .mobile-brand {
                display: inline-flex;
                margin-bottom: 35px;
            }

            .form-heading h2 {
                font-size: 29px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 8px;
            }

            .login-shell {
                border-radius: 19px;
            }

            .form-panel {
                padding: 25px 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>
<body class="admin-auth">
    <main class="login-shell">
        <section class="visual-panel">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 7h12l2 11H4L6 7Z"></path>
                        <path d="M9 7a3 3 0 0 1 6 0"></path>
                        <path d="M8 12h4m-2-2v4m6-2h.01"></path>
                    </svg>
                </span>
                <span class="brand-name">TopUp <span>Game Zone</span></span>
            </a>

            <div class="visual-content">
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Admin Control Center
                </div>

                <h1>Manage the<br><span>Game Zone.</span></h1>

                <p>
                    Selamat datang di panel administrasi TopUpZone.
                    Kelola pesanan pelanggan dan paket game melalui
                    satu tempat yang praktis.
                </p>

                <div class="game-visual">
                    <div class="admin-dashboard-art" aria-hidden="true">
                        <div class="admin-art-topbar">
                            <span class="admin-art-dots"><i></i><i></i><i></i></span>
                            <span>TOPUPZONE / CONTROL</span>
                            <span class="admin-art-live">LIVE</span>
                        </div>
                        <div class="admin-art-layout">
                            <div class="admin-art-sidebar">
                                <span class="admin-art-brand">TZ</span>
                                <i class="selected"></i>
                                <i></i>
                                <i></i>
                                <i></i>
                            </div>
                            <div class="admin-art-main">
                                <span class="admin-art-eyebrow">OVERVIEW</span>
                                <strong class="admin-art-title">Dashboard</strong>
                                <div class="admin-art-stats">
                                    <div><span>TOTAL PESANAN</span><strong>128</strong></div>
                                    <div><span>PRODUK AKTIF</span><strong>24</strong></div>
                                </div>
                                <div class="admin-art-chart">
                                    <div class="admin-art-chart-heading"><span>Aktivitas pesanan</span><span>7 hari</span></div>
                                    <div class="admin-art-bars">
                                        <i></i><i></i><i></i><i></i><i></i><i></i><i></i>
                                    </div>
                                </div>
                                <div class="admin-art-order">
                                    <span class="admin-art-order-dot"></span>
                                    <span>Pesanan terbaru</span>
                                    <strong>Diproses</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="feature-list">
                    <div class="feature">
                        <span class="feature-check">✓</span>
                        Kelola transaksi pelanggan
                    </div>
                    <div class="feature">
                        <span class="feature-check">✓</span>
                        Atur harga dan paket top up
                    </div>
                    <div class="feature">
                        <span class="feature-check">✓</span>
                        Kontrol ketersediaan produk
                    </div>
                </div>
            </div>

            <div class="visual-footer">
                TopUpZone Admin<br>
                Your game, your next level.
            </div>
        </section>

        <section class="form-panel">
            <div class="form-content">
                <a href="{{ route('home') }}" class="brand mobile-brand">
                    <span class="brand-mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 7h12l2 11H4L6 7Z"></path>
                            <path d="M9 7a3 3 0 0 1 6 0"></path>
                            <path d="M8 12h4m-2-2v4m6-2h.01"></path>
                        </svg>
                    </span>
                    <span class="brand-name">TopUp <span>Game Zone</span></span>
                </a>

                <div class="form-heading">
                    <span class="mini-label">Administrator Access</span>
                    <h2>Login Admin</h2>
                    <p>Masukkan akun administrator untuk membuka dashboard TopUpZone.</p>
                </div>

                @if ($errors->any())
                    <div class="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert" style="color:#8fc2ff;border-color:rgba(103,170,255,.22);background:rgba(57,132,255,.07)">
                        <p>{{ session('status') }}</p>
                    </div>
                @endif

                <form action="{{ route('admin.login.store') }}" method="POST">
                    @csrf

                    <div class="field">
                        <label for="email" class="field-label">Email Administrator</label>

                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <path d="m3 7 9 6 9-6"></path>
                            </svg>

                            <input
                                id="email"
                                class="control"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="admin@example.com"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>

                        @error('email')
                            <div class="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password" class="field-label">Password</label>

                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            </svg>

                            <input
                                id="password"
                                class="control"
                                type="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <div class="alert">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="submit-button">
                        Masuk ke Dashboard
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </button>
                </form>

                <div class="security-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 4.5 6v5.5c0 4.4 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5.1 7.5-9.5V6L12 3Z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <span>Halaman ini khusus administrator. Jaga kerahasiaan informasi login dan gunakan akun admin dengan bijak.</span>
                </div>

                <div class="form-divider">TopUpZone Administrator</div>

                <div class="back-links">
                    <a href="{{ route('home') }}" class="back-home">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"></path>
                        </svg>
                        Kembali ke beranda
                    </a>
                </div>
            </div>
        </section>
    </main>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const showing = passwordInput.type === 'password';

            passwordInput.type = showing ? 'text' : 'password';
            togglePassword.setAttribute(
                'aria-label',
                showing ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    </script>
</body>
</html>