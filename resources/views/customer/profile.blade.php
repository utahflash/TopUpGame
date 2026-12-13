@php
    $nameParts = preg_split('/\s+/', trim($customer->name ?? 'Pelanggan'));
    $initials = '';

    foreach (array_slice($nameParts, 0, 2) as $part) {
        $initials .= strtoupper(substr($part, 0, 1));
    }

    $joinedDate = optional($customer->created_at)->format('d M Y') ?? '-';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>Profil Pelanggan — TopUpZone</title>

    <style>
        :root {
            --bg: #080f1e;
            --panel: #111e32;
            --panel-light: #172740;
            --blue: #3984ff;
            --text: #f5f8ff;
            --muted: #96a8c4;
            --border: rgba(160, 188, 232, .14);
            --green: #70e0ae;
            --red: #ff929f;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--text);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(42, 105, 211, .16), transparent 35%),
                radial-gradient(ellipse at 95% 25%, rgba(89, 74, 205, .10), transparent 32%),
                var(--bg);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        .page-shell {
            width: min(1240px, calc(100% - 36px));
            margin: 20px auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 67px;
            padding: 0 4px 18px;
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

        .top-nav {
            display: flex;
            align-items: center;
            gap: 27px;
        }

        .top-nav a {
            color: #93a5c1;
            font-size: 11px;
            font-weight: 700;
            transition: color .2s;
        }

        .top-nav a:hover,
        .top-nav a.active {
            color: #8fc0ff;
        }

        .nav-button,
        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #dbe7fa;
            background: rgba(255, 255, 255, .025);
            font-size: 11px;
            font-weight: 800;
            transition: .2s ease;
        }

        .nav-button:hover,
        .action-button:hover {
            border-color: rgba(91, 163, 255, .35);
            background: var(--panel-light);
            color: white;
        }

        .nav-button svg,
        .action-button svg {
            width: 16px;
            height: 16px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin: 23px 0 20px;
            color: #8196b5;
            font-size: 10px;
        }

        .breadcrumb a:hover {
            color: white;
        }

        .breadcrumb strong {
            color: #c4d9f5;
        }

        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 31px 35px;
            overflow: hidden;
            border: 1px solid rgba(137, 176, 235, .17);
            border-radius: 24px;
            background:
                radial-gradient(ellipse at 88% 15%, rgba(57, 132, 255, .25), transparent 36%),
                linear-gradient(120deg, #172b49, #111e34 70%);
        }

        .hero::after {
            position: absolute;
            top: -130px;
            right: 35px;
            width: 310px;
            height: 310px;
            border: 1px solid rgba(113, 167, 255, .12);
            border-radius: 50%;
            box-shadow:
                0 0 0 38px rgba(113, 167, 255, .025),
                0 0 0 76px rgba(113, 167, 255, .025);
            content: "";
            pointer-events: none;
        }

        .hero-copy {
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
            background: var(--green);
            box-shadow: 0 0 10px rgba(112, 224, 174, .5);
        }

        .hero h1 {
            margin: 17px 0 10px;
            font-size: clamp(29px, 4vw, 41px);
            letter-spacing: -1.5px;
        }

        .hero h1 span {
            color: #79b8ff;
        }

        .hero p {
            max-width: 570px;
            margin: 0;
            color: #a5b6d0;
            font-size: 12px;
            line-height: 1.9;
        }

        .hero-icon {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 100px;
            height: 100px;
            margin-right: 25px;
            border: 1px solid rgba(158, 194, 250, .22);
            border-radius: 28px;
            color: #9bc6ff;
            background: linear-gradient(145deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .025));
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
            transform: rotate(-5deg);
        }

        .hero-icon svg {
            width: 45px;
            height: 45px;
        }

        .profile-layout {
            display: grid;
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.4fr);
            align-items: start;
            gap: 20px;
            margin-top: 22px;
        }

        .left-column,
        .right-column {
            display: grid;
            gap: 19px;
            min-width: 0;
        }

        .card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: rgba(17, 30, 51, .84);
        }

        .card-heading {
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
            background: rgba(25, 43, 68, .42);
        }

        .section-kicker {
            display: block;
            margin-bottom: 8px;
            color: #70adff;
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .card-heading h2 {
            margin: 0;
            font-size: 16px;
            letter-spacing: -.3px;
        }

        .card-heading p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .profile-identity {
            padding: 28px 22px 24px;
            text-align: center;
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 91px;
            height: 91px;
            margin: 0 auto 17px;
            border: 1px solid rgba(121, 185, 255, .35);
            border-radius: 28px;
            color: white;
            background: linear-gradient(145deg, #438fff, #2256c6 70%, #172d53);
            box-shadow: 0 14px 34px rgba(39, 105, 235, .22);
            font-size: 27px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .profile-name {
            margin: 0;
            color: #f1f6ff;
            font-size: 20px;
            font-weight: 850;
            letter-spacing: -.5px;
            overflow-wrap: anywhere;
        }

        .profile-email {
            margin: 7px 0 13px;
            color: #94a8c7;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .account-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 7px 11px;
            border: 1px solid rgba(112, 224, 174, .18);
            border-radius: 999px;
            color: #83e6b8;
            background: rgba(45, 190, 128, .08);
            font-size: 9px;
            font-weight: 850;
        }

        .account-badge span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .profile-divider {
            height: 1px;
            margin: 23px 0;
            background: rgba(160, 188, 232, .10);
        }

        .member-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            text-align: left;
        }

        .member-info span {
            color: #8fa5c3;
            font-size: 10px;
        }

        .member-info strong {
            color: #e5efff;
            font-size: 11px;
            font-weight: 750;
            text-align: right;
        }

        .card-body {
            padding: 23px;
        }

        .info-list {
            display: grid;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            padding: 17px 0;
            border-bottom: 1px solid rgba(160, 188, 232, .09);
        }

        .info-row:first-child {
            padding-top: 0;
        }

        .info-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .info-label {
            flex-shrink: 0;
            color: #8fa5c3;
            font-size: 11px;
        }

        .info-value {
            max-width: 67%;
            color: #e4edfc;
            font-size: 11px;
            font-weight: 750;
            line-height: 1.7;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .quick-links {
            display: grid;
            gap: 12px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            border: 1px solid rgba(160, 188, 232, .11);
            border-radius: 14px;
            background: rgba(8, 17, 31, .55);
            transition: .2s ease;
        }

        .quick-link:hover {
            border-color: rgba(91, 163, 255, .34);
            background: rgba(30, 53, 87, .48);
            transform: translateY(-1px);
        }

        .quick-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(105, 169, 255, .15);
            border-radius: 12px;
            color: #83bcff;
            background: rgba(57, 132, 255, .12);
        }

        .quick-icon svg {
            width: 20px;
            height: 20px;
        }

        .quick-copy {
            flex: 1;
            min-width: 0;
        }

        .quick-copy strong {
            display: block;
            color: #e7efff;
            font-size: 11px;
            font-weight: 800;
        }

        .quick-copy p {
            margin: 5px 0 0;
            color: #879bb9;
            font-size: 10px;
            line-height: 1.7;
        }

        .quick-arrow {
            color: #83bcff;
            font-size: 18px;
        }

        .logout-card {
            padding: 22px;
            border: 1px solid rgba(255, 146, 159, .15);
            border-radius: 18px;
            background: rgba(255, 100, 122, .035);
        }

        .logout-card h3 {
            margin: 0;
            font-size: 13px;
            font-weight: 850;
        }

        .logout-card p {
            margin: 7px 0 17px;
            color: #98a9c3;
            font-size: 10px;
            line-height: 1.9;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 41px;
            padding: 0 15px;
            border: 1px solid rgba(255, 146, 159, .24);
            border-radius: 11px;
            color: #ffabb5;
            background: rgba(255, 100, 122, .07);
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
        }

        .logout-button:hover {
            border-color: rgba(255, 146, 159, .48);
            background: rgba(255, 100, 122, .13);
        }

        .logout-button svg {
            width: 15px;
            height: 15px;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 35px;
            padding: 22px 2px 7px;
            border-top: 1px solid var(--border);
        }

        .footer-brand {
            color: #8fa2c0;
            font-size: 10px;
            line-height: 1.8;
        }

        .footer-brand strong {
            color: #f2f6ff;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-links a {
            color: #8fa2c0;
            font-size: 10px;
        }

        .footer-links a:hover {
            color: white;
        }

        @media (max-width: 850px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }

            .left-column {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                align-items: start;
            }

            .hero-icon {
                margin-right: 5px;
            }
        }

        @media (max-width: 650px) {
            .page-shell {
                width: calc(100% - 22px);
                margin: 11px auto;
            }

            .topbar {
                gap: 10px;
            }

            .brand {
                font-size: 18px;
            }

            .brand-mark {
                width: 35px;
                height: 35px;
            }

            .top-nav {
                display: none;
            }

            .nav-button {
                min-height: 37px;
                padding: 0 10px;
                font-size: 10px;
            }

            .hero {
                padding: 23px 19px;
                border-radius: 19px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .hero p {
                font-size: 11px;
            }

            .hero-icon {
                width: 57px;
                height: 57px;
                border-radius: 16px;
            }

            .hero-icon svg {
                width: 29px;
                height: 29px;
            }

            .left-column {
                grid-template-columns: 1fr;
            }

            .card-heading,
            .card-body {
                padding: 19px;
            }

            .footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 420px) {
            .page-shell {
                width: calc(100% - 16px);
                margin: 8px auto;
            }

            .hero {
                padding: 20px 15px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .hero-icon {
                width: 43px;
                height: 43px;
            }

            .hero-icon svg {
                width: 22px;
                height: 22px;
            }

            .profile-identity {
                padding: 24px 17px;
            }

            .info-row {
                gap: 12px;
            }

            .info-label,
            .info-value {
                font-size: 10px;
            }

            .quick-link {
                padding: 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>

<body>
    <div class="page-shell">
        <header class="topbar">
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

            <nav class="top-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('home') }}#games">Katalog Game</a>
                <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
                <a href="{{ route('customer.profile') }}" class="active">Profil</a>
            </nav>

            <a href="{{ route('home') }}" class="nav-button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5m7 7-7-7 7-7"></path>
                </svg>
                Beranda
            </a>
        </header>

        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <strong>Profil Pelanggan</strong>
        </div>

        <section class="hero">
            <div class="hero-copy">
                <div class="eyebrow"><span></span> CUSTOMER ACCOUNT</div>
                <h1>Profil <span>Pelanggan.</span></h1>
                <p>
                    Kelola informasi akunmu dan akses riwayat pesanan dengan mudah.
                    Semua informasi akun ditampilkan di satu tempat.
                </p>
            </div>

            <div class="hero-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"></path>
                </svg>
            </div>
        </section>

        <div class="profile-layout">
            <div class="left-column">
                <section class="card">
                    <div class="card-heading">
                        <span class="section-kicker">YOUR ACCOUNT</span>
                        <h2>Identitas Akun</h2>
                        <p>Informasi dasar akun yang sedang digunakan.</p>
                    </div>

                    <div class="profile-identity">
                        <div class="avatar">{{ $initials ?: 'TZ' }}</div>

                        <h2 class="profile-name">{{ $customer->name }}</h2>
                        <p class="profile-email">{{ $customer->email }}</p>

                        <span class="account-badge">
                            <span></span>
                            Akun Aktif
                        </span>

                        <div class="profile-divider"></div>

                        <div class="member-info">
                            <span>Bergabung sejak</span>
                            <strong>{{ $joinedDate }}</strong>
                        </div>
                    </div>
                </section>

                <section class="logout-card">
                    <h3>Keluar dari Akun?</h3>
                    <p>
                        Akhiri sesi akunmu di perangkat ini. Kamu dapat masuk kembali
                        menggunakan email dan password yang terdaftar.
                    </p>

                    <form action="{{ route('customer.logout') }}" method="POST" id="logoutForm">
                        @csrf
                        <button type="submit" class="logout-button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5"></path>
                                <path d="M15 12H3"></path>
                                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </section>
            </div>

            <div class="right-column">
                <section class="card">
                    <div class="card-heading">
                        <span class="section-kicker">PERSONAL INFORMATION</span>
                        <h2>Informasi Akun</h2>
                        <p>Detail identitas yang tersimpan dalam sistem TopUpZone.</p>
                    </div>

                    <div class="card-body">
                        <div class="info-list">
                            <div class="info-row">
                                <span class="info-label">Nama Lengkap</span>
                                <span class="info-value">{{ $customer->name }}</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Alamat Email</span>
                                <span class="info-value">{{ $customer->email }}</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Tanggal Bergabung</span>
                                <span class="info-value">{{ $joinedDate }}</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Status Akun</span>
                                <span class="info-value" style="color:var(--green)">Aktif</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label">Keamanan</span>
                                <span class="info-value">Password terlindungi</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <div class="card-heading">
                        <span class="section-kicker">QUICK ACCESS</span>
                        <h2>Akses Cepat</h2>
                        <p>Pilih menu yang ingin kamu buka.</p>
                    </div>

                    <div class="card-body">
                        <div class="quick-links">
                            <a href="{{ route('customer.history') }}" class="quick-link">
                                <span class="quick-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 3h10l4 4v14H3V3h4Z"></path>
                                        <path d="M7 3v5h10V3M7 13h10M7 17h6"></path>
                                    </svg>
                                </span>
                                <span class="quick-copy">
                                    <strong>Riwayat Pesanan</strong>
                                    <p>Lihat kode transaksi dan status pesananmu.</p>
                                </span>
                                <span class="quick-arrow">→</span>
                            </a>

                            <a href="{{ route('home') }}#games" class="quick-link">
                                <span class="quick-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                                        <path d="M7 10h4m-2-2v4M16 10h.01M18 12h.01"></path>
                                    </svg>
                                </span>
                                <span class="quick-copy">
                                    <strong>Katalog Game</strong>
                                    <p>Jelajahi game yang tersedia untuk top up.</p>
                                </span>
                                <span class="quick-arrow">→</span>
                            </a>

                            <a href="{{ route('home') }}" class="quick-link">
                                <span class="quick-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m3 10 9-7 9 7"></path>
                                        <path d="M5 9v12h14V9M9 21v-7h6v7"></path>
                                    </svg>
                                </span>
                                <span class="quick-copy">
                                    <strong>Beranda</strong>
                                    <p>Kembali ke halaman utama TopUpZone.</p>
                                </span>
                                <span class="quick-arrow">→</span>
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <footer class="footer">
            <div class="footer-brand">
                <strong>TopUpZone</strong><br>
                Informasi akun dan pesanan game favoritmu.
            </div>

            <div class="footer-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('home') }}#games">Katalog Game</a>
                <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
            </div>
        </footer>
    </div>
</body>
</html>