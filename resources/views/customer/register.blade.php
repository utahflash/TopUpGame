<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>Daftar Akun — TopUpZone</title>

    <style>
        :root {
            --bg: #080f1e;
            --panel: #111e32;
            --panel-light: #172740;
            --blue: #3984ff;
            --text: #f5f8ff;
            --muted: #96a8c4;
            --border: rgba(160, 188, 232, .14);
            --red: #ff929f;
            --green: #70e0ae;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--text);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(42, 105, 211, .18), transparent 35%),
                radial-gradient(ellipse at 95% 80%, rgba(89, 74, 205, .10), transparent 32%),
                var(--bg);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input {
            font: inherit;
        }

        .site-header {
            width: min(1240px, calc(100% - 40px));
            min-height: 79px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 21px;
            font-weight: 850;
            letter-spacing: -.8px;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 39px;
            height: 39px;
            border-radius: 13px;
            color: white;
            background: linear-gradient(145deg, #68b2ff, #2764ed);
            box-shadow: 0 7px 22px rgba(57, 132, 255, .22);
        }

        .brand-mark svg {
            width: 22px;
            height: 22px;
        }

        .brand-name span {
            color: #70b0ff;
        }

        .header-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            color: #c8d9f2;
            background: rgba(255, 255, 255, .025);
            font-size: 11px;
            font-weight: 750;
            transition: .2s;
        }

        .header-link:hover {
            border-color: rgba(91, 163, 255, .4);
            background: var(--panel-light);
            color: white;
        }

        .auth-wrapper {
            width: min(1080px, calc(100% - 40px));
            margin: 36px auto;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(350px, .85fr);
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 27px;
            background: linear-gradient(145deg, rgba(17, 30, 51, .97), rgba(10, 19, 34, .98));
            box-shadow: 0 30px 90px rgba(0, 0, 0, .28);
        }

        .auth-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 650px;
            padding: 42px;
            overflow: hidden;
            border-right: 1px solid var(--border);
            background:
                radial-gradient(ellipse at 80% 15%, rgba(57, 132, 255, .24), transparent 39%),
                linear-gradient(145deg, #162945, #0d172a);
        }

        .auth-visual::before,
        .auth-visual::after {
            position: absolute;
            right: -95px;
            bottom: 50px;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(113, 167, 255, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 38px rgba(113, 167, 255, .025);
            content: "";
            pointer-events: none;
        }

        .auth-visual::after {
            right: -55px;
            bottom: 10px;
            width: 280px;
            height: 280px;
        }

        .visual-content,
        .visual-bottom {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 11px;
            border: 1px solid rgba(103, 170, 255, .2);
            border-radius: 999px;
            color: #a9ceff;
            background: rgba(54, 119, 227, .12);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.2px;
        }

        .eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #65adff;
            box-shadow: 0 0 10px rgba(101, 173, 255, .7);
        }

        .visual-content h1 {
            max-width: 440px;
            margin: 24px 0 15px;
            font-size: clamp(31px, 4vw, 43px);
            line-height: 1.16;
            letter-spacing: -1.6px;
        }

        .visual-content h1 span {
            color: #79b8ff;
        }

        .visual-content > p {
            max-width: 390px;
            margin: 0;
            color: #a5b6d0;
            font-size: 12px;
            line-height: 2;
        }

        .feature-list {
            display: grid;
            gap: 17px;
            margin-top: 34px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feature-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 37px;
            height: 37px;
            border: 1px solid rgba(103, 170, 255, .15);
            border-radius: 12px;
            color: #83bcff;
            background: rgba(57, 132, 255, .1);
            font-size: 15px;
        }

        .feature-item strong {
            display: block;
            color: #e5efff;
            font-size: 11px;
        }

        .feature-item p {
            margin: 4px 0 0;
            color: #879bb9;
            font-size: 10px;
            line-height: 1.7;
        }

        .visual-bottom {
            margin-top: 35px;
            padding-top: 18px;
            border-top: 1px solid rgba(160, 188, 232, .13);
            color: #8297b7;
            font-size: 10px;
            line-height: 1.8;
        }

        .visual-bottom strong {
            color: #dce9ff;
        }

        .auth-form-area {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 42px 38px;
        }

        .auth-form {
            width: 100%;
            max-width: 370px;
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-kicker {
            display: block;
            margin-bottom: 9px;
            color: #70adff;
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .form-heading h2 {
            margin: 0;
            font-size: 29px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .form-heading p {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        .alert {
            margin-bottom: 18px;
            padding: 13px 14px;
            border: 1px solid rgba(255, 146, 159, .22);
            border-radius: 12px;
            color: #ffc1c9;
            background: rgba(255, 100, 122, .07);
            font-size: 11px;
            line-height: 1.8;
        }

        .alert ul {
            margin: 5px 0 0;
            padding-left: 17px;
        }

        .success-alert {
            margin-bottom: 18px;
            padding: 13px 14px;
            border: 1px solid rgba(112, 224, 174, .2);
            border-radius: 12px;
            color: #a4f0ce;
            background: rgba(45, 190, 128, .07);
            font-size: 11px;
            line-height: 1.8;
        }

        .field-group {
            margin-bottom: 17px;
        }

        .field-label {
            display: block;
            margin-bottom: 8px;
            color: #dfe9f9;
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
            width: 17px;
            height: 17px;
            color: #7891b5;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            min-height: 47px;
            padding: 0 43px 0 42px;
            border: 1px solid rgba(148, 163, 184, .19);
            border-radius: 12px;
            outline: none;
            color: var(--text);
            background: #0b1525;
            font-size: 11px;
            transition: border-color .2s, box-shadow .2s;
        }

        .field-input::placeholder {
            color: #7386a5;
        }

        .field-input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(57, 132, 255, .1);
        }

        .field-input.invalid {
            border-color: rgba(255, 107, 129, .6);
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            display: grid;
            place-items: center;
            width: 26px;
            height: 28px;
            padding: 0;
            border: 0;
            color: #8ea5c6;
            background: transparent;
            transform: translateY(-50%);
        }

        .password-toggle:hover {
            color: white;
        }

        .password-toggle svg {
            width: 17px;
            height: 17px;
        }

        .field-error {
            margin-top: 7px;
            color: var(--red);
            font-size: 10px;
        }

        .password-hint {
            margin-top: 7px;
            color: #8094b3;
            font-size: 10px;
            line-height: 1.7;
        }

        .submit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 49px;
            margin-top: 8px;
            border: 0;
            border-radius: 12px;
            color: white;
            background: linear-gradient(100deg, #2868e1, #438fff);
            box-shadow: 0 9px 23px rgba(45, 112, 233, .18);
            font-size: 11px;
            font-weight: 850;
            cursor: pointer;
            transition: .2s ease;
        }

        .submit-button:hover {
            background: #5596ff;
            box-shadow: 0 12px 28px rgba(45, 112, 233, .27);
            transform: translateY(-1px);
        }

        .submit-button svg {
            width: 16px;
            height: 16px;
        }

        .auth-switch {
            margin-top: 22px;
            color: #91a5c4;
            font-size: 11px;
            text-align: center;
            line-height: 1.9;
        }

        .auth-switch a {
            color: #80b9ff;
            font-weight: 800;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0 16px;
            color: #667b9a;
            font-size: 9px;
        }

        .divider::before,
        .divider::after {
            flex: 1;
            height: 1px;
            background: var(--border);
            content: "";
        }

        .back-home {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #9db0cc;
            font-size: 10px;
            font-weight: 700;
        }

        .back-home:hover {
            color: white;
        }

        .back-home svg {
            width: 14px;
            height: 14px;
        }

        .page-footer {
            padding: 0 20px 25px;
            color: #71819d;
            font-size: 10px;
            text-align: center;
        }

        @media (max-width: 850px) {
            .auth-wrapper {
                max-width: 500px;
                grid-template-columns: 1fr;
                margin: 26px auto;
            }

            .auth-visual {
                min-height: auto;
                padding: 27px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .visual-content h1 {
                margin-top: 18px;
                font-size: 32px;
            }

            .feature-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
                margin-top: 25px;
            }

            .visual-bottom {
                margin-top: 27px;
            }

            .auth-form-area {
                padding: 32px 27px 38px;
            }
        }

        @media (max-width: 480px) {
            .site-header {
                width: calc(100% - 28px);
                min-height: 67px;
            }

            .brand {
                gap: 8px;
                font-size: 18px;
            }

            .brand-mark {
                width: 35px;
                height: 35px;
            }

            .header-link {
                min-height: 36px;
                padding: 0 10px;
                font-size: 10px;
            }

            .auth-wrapper {
                width: calc(100% - 24px);
                margin: 17px auto 23px;
                border-radius: 20px;
            }

            .auth-visual {
                padding: 23px 20px;
            }

            .visual-content h1 {
                font-size: 29px;
            }

            .visual-content > p {
                font-size: 11px;
            }

            .feature-list {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .auth-form-area {
                padding: 28px 20px 32px;
            }

            .form-heading h2 {
                font-size: 26px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>

<body>
    <header class="site-header">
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

        <a href="{{ route('home') }}" class="header-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px">
                <path d="M19 12H5m7 7-7-7 7-7"></path>
            </svg>
            Beranda
        </a>
    </header>

    <main class="auth-wrapper">
        <section class="auth-visual">
            <div class="visual-content">
                <span class="eyebrow"><span></span> JOIN OUR COMMUNITY</span>

                <h1>Start Your <span>Adventure.</span></h1>

                <p>
                    Buat akun TopUpZone dan kelola informasi pesanan game
                    melalui satu tempat yang praktis dan mudah digunakan.
                </p>

                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon">⚡</div>
                        <div>
                            <strong>Daftar dengan Mudah</strong>
                            <p>Buat akun menggunakan nama dan email.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">◷</div>
                        <div>
                            <strong>Pantau Pesanan</strong>
                            <p>Lihat riwayat transaksi akunmu.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">◎</div>
                        <div>
                            <strong>Informasi Terpusat</strong>
                            <p>Kelola pesanan dalam satu akun.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">✦</div>
                        <div>
                            <strong>Jelajahi Game</strong>
                            <p>Temukan paket top up yang tersedia.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="visual-bottom">
                <strong>TopUpZone</strong><br>
                Your game, your adventure, your zone.
            </div>
        </section>

        <section class="auth-form-area">
            <div class="auth-form">
                <div class="form-heading">
                    <span class="form-kicker">CREATE AN ACCOUNT</span>
                    <h2>Buat Akun Baru</h2>
                    <p>Lengkapi informasi berikut untuk mulai menggunakan TopUpZone.</p>
                </div>

                @if ($errors->any())
                    <div class="alert">
                        <strong>Pendaftaran belum berhasil.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="success-alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('customer.register.store') }}" method="POST">
                    @csrf

                    <div class="field-group">
                        <label for="name" class="field-label">Nama Lengkap</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
                            </svg>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="field-input {{ $errors->has('name') ? 'invalid' : '' }}"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                maxlength="255"
                                autocomplete="name"
                                required
                                autofocus
                            >
                        </div>

                        @error('name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="email" class="field-label">Alamat Email</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <path d="m3 7 9 6 9-6"></path>
                            </svg>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="field-input {{ $errors->has('email') ? 'invalid' : '' }}"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                autocomplete="email"
                                required
                            >
                        </div>

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password" class="field-label">Password</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            </svg>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="field-input {{ $errors->has('password') ? 'invalid' : '' }}"
                                placeholder="Buat password"
                                autocomplete="new-password"
                                required
                            >

                            <button type="button" class="password-toggle" data-target="password" aria-label="Tampilkan password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>

                        <p class="password-hint">Gunakan password yang kuat dan jangan membagikannya kepada orang lain.</p>

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password_confirmation" class="field-label">Konfirmasi Password</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                <path d="m9 15 2 2 4-4"></path>
                            </svg>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="field-input"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >

                            <button type="button" class="password-toggle" data-target="password_confirmation" aria-label="Tampilkan konfirmasi password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="submit-button">
                        Buat Akun Sekarang
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                        </svg>
                    </button>
                </form>

                <div class="auth-switch">
                    Sudah memiliki akun?
                    <a href="{{ route('customer.login') }}">Masuk di sini</a>
                </div>

                <div class="divider">ATAU</div>

                <a href="{{ route('home') }}" class="back-home">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 10 9-7 9 7"></path>
                        <path d="M5 9v12h14V9M9 21v-7h6v7"></path>
                    </svg>
                    Kembali ke halaman utama
                </a>
            </div>
        </section>
    </main>

    <footer class="page-footer">
        © {{ date('Y') }} TopUpZone. All rights reserved.
    </footer>

    <script>
        document.querySelectorAll('.password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                const target = document.getElementById(button.dataset.target);
                const showPassword = target.type === 'password';

                target.type = showPassword ? 'text' : 'password';
                button.setAttribute(
                    'aria-label',
                    showPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    </script>
</body>
</html>