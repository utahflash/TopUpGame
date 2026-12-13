
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>Edit Paket — TopUpZone Admin</title>

    <style>
        :root {
            --bg: #080f1e;
            --panel: #111e32;
            --blue: #3984ff;
            --text: #f5f8ff;
            --muted: #96a8c4;
            --border: rgba(160,188,232,.14);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(42,105,211,.15), transparent 35%),
                radial-gradient(ellipse at 95% 20%, rgba(89,74,205,.09), transparent 32%),
                var(--bg);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a { color: inherit; text-decoration: none; }
        input, select, button { font: inherit; }
        button, select { cursor: pointer; }

        .page-shell {
            width: min(1600px, calc(100% - 32px));
            margin: 16px auto;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 28px;
            background: linear-gradient(145deg, #111e32, #0a1322);
            box-shadow: 0 30px 85px rgba(0,0,0,.27);
        }

        .app-layout {
            display: grid;
            grid-template-columns: 76px minmax(0,1fr);
            min-height: calc(100vh - 56px);
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 13px;
            padding: 18px 9px;
            border-right: 1px solid var(--border);
        }

        .sidebar-logo {
            display: grid;
            width: 46px;
            height: 46px;
            place-items: center;
            margin-bottom: 26px;
            border-radius: 15px;
            color: white;
            background: linear-gradient(145deg,#68b2ff,#2764ed);
            font-size: 15px;
            font-weight: 900;
        }

        .side-link {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 1px solid transparent;
            border-radius: 14px;
            color: #8497b5;
            transition: .2s ease;
        }

        .side-link:hover,
        .side-link.active {
            color: white;
            border-color: rgba(84,153,255,.19);
            background: rgba(57,132,255,.15);
        }

        .side-link.active { box-shadow: inset 3px 0 var(--blue); }
        .side-link svg { width: 20px; height: 20px; stroke: currentColor; }
        .sidebar-bottom { margin-top: auto; }

        .main-column {
            min-width: 0;
            padding: 9px 23px 25px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 62px;
            padding-bottom: 16px;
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
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 12px;
            color: white;
            background: linear-gradient(145deg,#68b2ff,#2764ed);
        }

        .brand-mark svg { width: 22px; height: 22px; }
        .brand-name span { color: #70b0ff; }

        .top-nav {
            display: flex;
            align-items: center;
            gap: clamp(15px,2.5vw,36px);
        }

        .top-nav a {
            position: relative;
            padding: 11px 0;
            color: #93a5c1;
            font-size: 12px;
            font-weight: 650;
        }

        .top-nav a:hover,
        .top-nav a.active { color: white; }

        .top-nav a.active::after {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 3px;
            border-radius: 4px;
            background: var(--blue);
            content: "";
        }

        .logout-form { margin: 0; }

        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #dbe7fa;
            background: transparent;
            font-size: 11px;
            font-weight: 750;
        }

        .logout-button:hover {
            color: #ff9ca8;
            background: rgba(255,100,122,.07);
        }

        .logout-button svg { width: 15px; height: 15px; }
        .mobile-nav { display: none; }

        .hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            min-height: 205px;
            margin-top: 24px;
            padding: 32px 37px;
            overflow: hidden;
            border: 1px solid rgba(137,176,235,.16);
            border-radius: 25px;
            background:
                radial-gradient(ellipse at 88% 15%, rgba(57,132,255,.25), transparent 36%),
                linear-gradient(120deg,#172b49,#111e34 70%);
        }

        .hero::after {
            position: absolute;
            top: -120px;
            right: 35px;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(113,167,255,.12);
            border-radius: 50%;
            box-shadow: 0 0 0 38px rgba(113,167,255,.025), 0 0 0 76px rgba(113,167,255,.025);
            content: "";
            pointer-events: none;
        }

        .hero-copy { position: relative; z-index: 1; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 11px;
            border: 1px solid rgba(103,170,255,.2);
            border-radius: 999px;
            color: #a9ceff;
            background: rgba(54,119,227,.12);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #65adff;
        }

        .hero h1 {
            margin: 17px 0 10px;
            color: #fff;
            font-size: clamp(29px,3.3vw,41px);
            letter-spacing: -1.6px;
        }

        .hero h1 span { color: #79b8ff; }

        .hero p {
            max-width: 550px;
            margin: 0;
            color: #a5b6d0;
            font-size: 12px;
            line-height: 1.9;
        }

        .hero-icon {
            position: relative;
            z-index: 1;
            display: grid;
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            place-items: center;
            margin-right: 35px;
            border: 1px solid rgba(158,194,250,.22);
            border-radius: 29px;
            color: #9bc6ff;
            background: linear-gradient(145deg,rgba(255,255,255,.12),rgba(255,255,255,.025));
            transform: rotate(-5deg);
        }

        .hero-icon svg { width: 48px; height: 48px; stroke: currentColor; }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin: 22px 0 0;
            color: #8196b5;
            font-size: 10px;
        }

        .breadcrumb a:hover { color: white; }
        .breadcrumb strong { color: #c4d9f5; }

        .alert {
            margin-top: 17px;
            padding: 13px 16px;
            border: 1px solid rgba(255,129,145,.2);
            border-radius: 12px;
            color: #ff9ca8;
            background: rgba(255,100,122,.07);
            font-size: 11px;
            line-height: 1.8;
        }

        .alert ul { margin: 7px 0 0; padding-left: 20px; }

        .content-layout {
            display: grid;
            grid-template-columns: minmax(0,1.45fr) minmax(270px,.8fr);
            align-items: start;
            gap: 20px;
            margin-top: 25px;
        }

        .form-card,
        .preview-card,
        .guide-card {
            min-width: 0;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: rgba(17,30,51,.83);
        }

        .form-card { overflow: hidden; }

        .card-heading {
            padding: 23px 25px 20px;
            border-bottom: 1px solid var(--border);
            background: rgba(25,43,68,.45);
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

        .card-heading h2,
        .preview-heading h2 {
            margin: 0;
            color: #f5f8ff;
            font-size: 19px;
            letter-spacing: -.5px;
        }

        .card-heading p,
        .preview-heading p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .form-body { padding: 24px 25px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 20px 16px;
        }

        .field { min-width: 0; }
        .field-full { grid-column: 1 / -1; }

        .field-label {
            display: block;
            margin-bottom: 9px;
            color: #e4edfc;
            font-size: 11px;
            font-weight: 750;
        }

        .required { color: #7bb7ff; }

        .field-hint {
            margin-top: 8px;
            color: #7e93b1;
            font-size: 10px;
            line-height: 1.7;
        }

        .input-wrap { position: relative; }

        .input-wrap > svg {
            position: absolute;
            top: 50%;
            left: 13px;
            width: 17px;
            height: 17px;
            color: #8196b7;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .control {
            display: block;
            width: 100%;
            min-width: 0;
            height: 47px;
            padding: 0 13px;
            border: 1px solid rgba(148,176,219,.16);
            border-radius: 12px;
            outline: 0;
            color: #f5f8ff;
            background: #0b1525;
            font-size: 12px;
            transition: border-color .2s, box-shadow .2s;
        }

        .input-wrap .control { padding-left: 41px; }

        .control:focus {
            border-color: rgba(75,147,255,.78);
            box-shadow: 0 0 0 3px rgba(57,132,255,.1);
        }

        .control::placeholder { color: #637895; }
        select.control { color-scheme: dark; }

        .field-error {
            margin-top: 7px;
            color: #ff929f;
            font-size: 10px;
            line-height: 1.6;
        }

        .status-options {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 10px;
        }

        .status-option {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 48px;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #bdcde3;
            background: #0b1525;
            font-size: 11px;
            cursor: pointer;
            transition: .2s ease;
        }

        .status-option:has(input:checked) {
            border-color: rgba(70,143,255,.55);
            color: #e9f2ff;
            background: rgba(57,132,255,.09);
        }

        .status-option input {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--blue);
        }

        .dot {
            width: 8px;
            height: 8px;
            flex-shrink: 0;
            border-radius: 50%;
        }

        .dot-active { background: #70e0ae; }
        .dot-inactive { background: #ffbd83; }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s ease;
        }

        .button svg { width: 16px; height: 16px; }

        .button-secondary {
            border-color: var(--border);
            color: #b5c7e1;
            background: #101d31;
        }

        .button-secondary:hover {
            color: white;
            background: #1b2d48;
        }

        .button-primary {
            color: white;
            background: linear-gradient(100deg,#2868e1,#438fff);
            box-shadow: 0 8px 22px rgba(45,112,233,.17);
        }

        .button-primary:hover {
            background: #5596ff;
            transform: translateY(-2px);
        }

        .side-column { display: grid; gap: 17px; }

        .preview-card {
            padding: 21px;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 95% 0%,rgba(57,132,255,.15),transparent 43%),
                rgba(17,30,51,.83);
        }

        .preview-heading { margin-bottom: 18px; }
        .preview-heading h2 { font-size: 16px; }

        .preview-cover {
            position: relative;
            display: grid;
            min-height: 165px;
            place-items: center;
            overflow: hidden;
            border: 1px solid rgba(113,167,255,.15);
            border-radius: 17px;
            background: radial-gradient(circle at 30% 20%,rgba(95,163,255,.24),transparent 45%),linear-gradient(145deg,#243d64,#101d34);
        }

        .preview-cover::before,
        .preview-cover::after {
            position: absolute;
            border: 1px solid rgba(134,184,255,.12);
            border-radius: 50%;
            content: "";
        }

        .preview-cover::before { width: 160px; height: 160px; }
        .preview-cover::after { width: 210px; height: 210px; }

        .preview-symbol {
            position: relative;
            z-index: 1;
            display: grid;
            width: 74px;
            height: 74px;
            place-items: center;
            border: 1px solid rgba(169,204,255,.23);
            border-radius: 23px;
            color: #a2ccff;
            background: rgba(255,255,255,.07);
            transform: rotate(-6deg);
        }

        .preview-symbol svg { width: 37px; height: 37px; }

        .preview-details { padding-top: 18px; }

        .preview-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
            padding: 6px 9px;
            border: 1px solid rgba(112,224,174,.17);
            border-radius: 999px;
            color: #70e0ae;
            background: rgba(45,190,128,.08);
            font-size: 9px;
            font-weight: 800;
        }

        .preview-tag::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .preview-name {
            margin: 0;
            overflow-wrap: anywhere;
            color: #f5f8ff;
            font-size: 17px;
            font-weight: 850;
            line-height: 1.5;
        }

        .preview-game {
            margin-top: 5px;
            color: #94a8c5;
            font-size: 11px;
        }

        .preview-price {
            margin-top: 17px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
        }

        .preview-price span {
            display: block;
            margin-bottom: 7px;
            color: #8fa5c3;
            font-size: 10px;
        }

        .preview-price strong {
            display: block;
            overflow-wrap: anywhere;
            color: #a6ceff;
            font-size: 25px;
            font-weight: 850;
            letter-spacing: -.8px;
        }

        .preview-quantity {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 13px;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: #b7cae7;
            background: rgba(255,255,255,.025);
            font-size: 10px;
        }

        .preview-quantity svg {
            width: 14px;
            height: 14px;
            color: #7db6ff;
        }

        .guide-card { padding: 20px; }

        .guide-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 15px;
            color: #f5f8ff;
            font-size: 12px;
            font-weight: 800;
        }

        .guide-title svg { width: 18px; height: 18px; color: #7db6ff; }

        .guide-list { display: grid; gap: 14px; }

        .guide-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #99adc9;
            font-size: 10px;
            line-height: 1.8;
        }

        .guide-number {
            display: grid;
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            place-items: center;
            border: 1px solid rgba(105,169,255,.16);
            border-radius: 8px;
            color: #88bdff;
            background: rgba(57,132,255,.1);
            font-size: 9px;
            font-weight: 850;
        }

        .footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 39px;
            padding: 22px 2px 7px;
            border-top: 1px solid var(--border);
        }

        .footer-brand {
            color: #8fa2c0;
            font-size: 10px;
            line-height: 1.8;
        }

        .footer-brand strong { color: #f2f6ff; }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-links a {
            color: #8fa2c0;
            font-size: 10px;
        }

        .footer-links a:hover { color: white; }

        @media (max-width: 1100px) {
            .main-column { padding-right: 14px; padding-left: 14px; }
            .top-nav { gap: 15px; }
            .content-layout {
                grid-template-columns: minmax(0,1.2fr) minmax(235px,.8fr);
                gap: 14px;
            }
            .form-body { padding: 21px; }
            .hero-icon { margin-right: 8px; }
        }

        @media (max-width: 850px) {
            .content-layout { grid-template-columns: 1fr; }
            .side-column {
                grid-template-columns: repeat(2,minmax(0,1fr));
                align-items: start;
            }
        }

        @media (max-width: 760px) {
            .page-shell {
                width: calc(100% - 16px);
                margin: 8px auto;
                padding: 7px;
                border-radius: 22px;
            }

            .app-layout {
                grid-template-columns: 1fr;
                min-height: calc(100vh - 40px);
            }

            .sidebar { display: none; }

            .main-column { padding: 6px 8px 17px; }

            .topbar {
                gap: 9px;
                min-height: 55px;
                padding-bottom: 12px;
            }

            .brand { gap: 7px; font-size: 17px; }
            .brand-mark { width: 33px; height: 33px; }
            .top-nav { display: none; }

            .logout-button {
                min-height: 35px;
                padding: 0 9px;
                font-size: 10px;
            }

            .mobile-nav {
                display: flex;
                justify-content: space-around;
                gap: 4px;
                margin-top: 11px;
                padding: 7px;
                overflow-x: auto;
                border: 1px solid var(--border);
                border-radius: 13px;
                background: rgba(13,25,43,.8);
            }

            .mobile-nav a {
                padding: 9px 10px;
                border-radius: 9px;
                color: #a5b7d1;
                font-size: 10px;
                font-weight: 650;
                white-space: nowrap;
            }

            .mobile-nav a.active,
            .mobile-nav a:hover {
                color: white;
                background: rgba(57,132,255,.15);
            }

            .hero {
                min-height: 170px;
                margin-top: 13px;
                padding: 22px 18px;
                border-radius: 19px;
            }

            .hero h1 { font-size: 28px; letter-spacing: -1px; }
            .hero p { font-size: 11px; }

            .hero-icon {
                width: 55px;
                height: 55px;
                margin: 0;
                border-radius: 15px;
            }

            .hero-icon svg { width: 27px; height: 27px; }
            .content-layout { margin-top: 20px; }
            .card-heading, .form-body { padding: 19px; }
            .side-column { grid-template-columns: 1fr; }
            .preview-cover { min-height: 145px; }

            .footer {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 30px;
            }

            .footer-links { gap: 13px; }
        }

        @media (max-width: 440px) {
            .hero { padding: 19px 14px; }
            .hero h1 { font-size: 24px; }

            .hero-icon {
                width: 44px;
                height: 44px;
                border-radius: 13px;
            }

            .hero-icon svg { width: 23px; height: 23px; }
            .eyebrow { font-size: 8px; }
            .form-grid { grid-template-columns: 1fr; gap: 17px; }
            .field-full { grid-column: auto; }
            .status-options { grid-template-columns: 1fr; }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .form-actions .button { width: 100%; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>
<body>
    <div class="page-shell admin-panel">
        <div class="app-layout">
            <aside class="sidebar">
                <a href="{{ route('admin.orders.index') }}" class="sidebar-logo">TZ</a>

                <a href="{{ route('admin.orders.index') }}" class="side-link" title="Pesanan" aria-label="Pesanan">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                        <path d="M9 8h6M9 12h6M9 16h4"></path>
                    </svg>
                </a>

                <a href="{{ route('admin.packages.index') }}" class="side-link active" title="Paket Top Up" aria-label="Paket Top Up">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                        <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                    </svg>
                </a>

                <a href="{{ route('admin.games.index') }}" class="side-link" title="Game" aria-label="Game">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                        <path d="M7 10v4m-2-2h4M16 10h.01M19 13h.01"></path>
                    </svg>
                </a>

                <div class="sidebar-bottom">
                    <a href="{{ route('home') }}" class="side-link" title="Website" aria-label="Website">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"></path>
                        </svg>
                    </a>
                </div>
            </aside>

            <main class="main-column">
                <header class="topbar">
                    <a href="{{ route('admin.orders.index') }}" class="brand">
                        <span class="brand-mark">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 7h12l2 11H4L6 7Z"></path>
                                <path d="M9 7a3 3 0 0 1 6 0"></path>
                                <path d="M8 12h4m-2-2v4m6-2h.01"></path>
                            </svg>
                        </span>
                        <span class="brand-name">TopUp <span>Game Zone</span></span>
                    </a>

                    <nav class="top-nav">
                        <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                        <a href="{{ route('admin.packages.index') }}" class="active">Paket Top Up</a>
                        <a href="{{ route('admin.games.index') }}">Game</a>
                        <a href="{{ route('home') }}">Lihat Website</a>
                    </nav>

                    <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-button">
                            Keluar
                        </button>
                    </form>
                </header>

                <nav class="mobile-nav">
                    <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                    <a href="{{ route('admin.packages.index') }}" class="active">Paket Top Up</a>
                    <a href="{{ route('admin.games.index') }}">Game</a>
                    <a href="{{ route('home') }}">Website</a>
                </nav>

                <section class="hero">
                    <div class="hero-copy">
                        <div class="eyebrow"><span></span> Product management</div>
                        <h1>Edit <span>Paket Top Up.</span></h1>
                        <p>Perbarui informasi paket, nominal, harga, dan status paket yang sudah tersedia di katalog TopUpZone.</p>
                    </div>

                    <div class="hero-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m16 4 4 4M4 20l4-.8L19.4 7.8a2 2 0 0 0-3.2-3.2L4.8 16Z"></path>
                        </svg>
                    </div>
                </section>

                <div class="breadcrumb">
                    <a href="{{ route('admin.orders.index') }}">Admin</a>
                    <span>/</span>
                    <a href="{{ route('admin.packages.index') }}">Paket Top Up</a>
                    <span>/</span>
                    <strong>Edit Paket</strong>
                </div>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <strong>Periksa kembali data yang kamu masukkan.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="content-layout">
                    <section class="form-card">
                        <div class="card-heading">
                            <span class="section-kicker">Package details</span>
                            <h2>Perbarui Informasi Paket</h2>
                            <p>Ubah data paket yang dipilih, kemudian simpan perubahan.</p>
                        </div>

                        <div class="form-body">
                            <form
                                action="{{ route('admin.packages.update', ['topupPackage' => $package]) }}"
                                method="POST"
                                id="packageForm"
                            >
                                @csrf
                                @method('PUT')

                                <div class="form-grid">
                                    <div class="field field-full">
                                        <label for="game_id" class="field-label">
                                            Game <span class="required">*</span>
                                        </label>

                                        <div class="input-wrap">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M6 11h4m-2-2v4"></path>
                                                <path d="M15 10h.01M18 13h.01"></path>
                                                <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                                            </svg>

                                            <select id="game_id" name="game_id" class="control" required>
                                                <option value="">Pilih game</option>
                                                @foreach ($games as $game)
                                                    <option
                                                        value="{{ $game->id }}"
                                                        @selected((string) old('game_id', $package->game_id) === (string) $game->id)
                                                    >
                                                        {{ $game->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="field-hint">Pilih game yang memiliki paket ini.</div>

                                        @error('game_id')
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field field-full">
                                        <label for="name" class="field-label">
                                            Nama Paket <span class="required">*</span>
                                        </label>

                                        <div class="input-wrap">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                                                <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                                            </svg>

                                            <input
                                                id="name"
                                                type="text"
                                                name="name"
                                                class="control"
                                                value="{{ old('name', $package->name) }}"
                                                placeholder="Contoh: 86 Diamonds"
                                                maxlength="100"
                                                required
                                            >
                                        </div>

                                        @error('name')
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label for="quantity" class="field-label">
                                            Nominal <span class="required">*</span>
                                        </label>

                                        <div class="input-wrap">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="9"></circle>
                                                <path d="M8 12h8M12 8v8"></path>
                                            </svg>

                                            <input
                                                id="quantity"
                                                type="number"
                                                name="quantity"
                                                class="control"
                                                value="{{ old('quantity', $package->quantity) }}"
                                                placeholder="Contoh: 86"
                                                min="1"
                                                step="1"
                                                required
                                            >
                                        </div>

                                        @error('quantity')
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label for="stock" class="field-label">
                                            Stok tersedia <span class="required">*</span>
                                        </label>

                                        <div class="input-wrap">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"></path>
                                                <path d="m4.5 7.8 7.5 4.4 7.5-4.4M12 21v-8.8"></path>
                                            </svg>

                                            <input
                                                id="stock"
                                                type="number"
                                                name="stock"
                                                class="control"
                                                value="{{ old('stock', $package->stock) }}"
                                                min="0"
                                                step="1"
                                                required
                                            >
                                        </div>

                                        <div class="field-hint">Jumlah paket yang tersedia. Stok berkurang saat pesanan dibuat.</div>

                                        @error('stock')
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label for="price" class="field-label">
                                            Harga (Rupiah) <span class="required">*</span>
                                        </label>

                                        <div class="input-wrap">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                            </svg>

                                            <input
                                                id="price"
                                                type="number"
                                                name="price"
                                                class="control"
                                                value="{{ old('price', $package->price) }}"
                                                placeholder="Contoh: 15000"
                                                min="1"
                                                step="1"
                                                required
                                            >
                                        </div>

                                        @error('price')
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="field field-full">
                                        <label class="field-label">
                                            Status Paket <span class="required">*</span>
                                        </label>

                                        <div class="status-options">
                                            <label class="status-option">
                                                <input
                                                    type="radio"
                                                    name="is_active"
                                                    value="1"
                                                    @checked((string) old('is_active', (int) $package->is_active) === '1')
                                                >
                                                <span class="dot dot-active"></span>
                                                Aktif — tampil di katalog
                                            </label>

                                            <label class="status-option">
                                                <input
                                                    type="radio"
                                                    name="is_active"
                                                    value="0"
                                                    @checked((string) old('is_active', (int) $package->is_active) === '0')
                                                >
                                                <span class="dot dot-inactive"></span>
                                                Nonaktif — disembunyikan
                                            </label>
                                        </div>

                                        @error('is_active')
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <a href="{{ route('admin.packages.index') }}" class="button button-secondary">
                                        Kembali
                                    </a>

                                    <button type="submit" class="button button-primary">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12l4 4v12a2 2 0 0 1-2 2Z"></path>
                                            <path d="M17 21v-8H7v8M7 3v5h8"></path>
                                        </svg>
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </section>

                    <aside class="side-column">
                        <section class="preview-card">
                            <div class="preview-heading">
                                <span class="section-kicker">Live preview</span>
                                <h2>Pratinjau Paket</h2>
                                <p>Perubahan pada form akan terlihat langsung di sini.</p>
                            </div>

                            <div class="preview-cover">
                                <div class="preview-symbol">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                                        <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                                    </svg>
                                </div>
                            </div>

                            <div class="preview-details">
                                <span class="preview-tag" id="previewStatus">
                                    {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>

                                <h3 class="preview-name" id="previewName">{{ $package->name }}</h3>

                                <div class="preview-game" id="previewGame">
                                    {{ $package->game?->name ?? 'Game pilihanmu' }}
                                </div>

                                <div class="preview-price">
                                    <span>Harga Paket</span>
                                    <strong id="previewPrice">Rp{{ number_format((float) $package->price, 0, ',', '.') }}</strong>
                                </div>

                                <div class="preview-quantity">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M8 12h8M12 8v8"></path>
                                    </svg>
                                    <span id="previewQuantity">
                                        {{ number_format((float) $package->quantity, 0, ',', '.') }} unit
                                    </span>
                                </div>
                            </div>
                        </section>

                        <section class="guide-card">
                            <div class="guide-title">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 11v5M12 7h.01"></path>
                                </svg>
                                Panduan Pengisian
                            </div>

                            <div class="guide-list">
                                <div class="guide-item">
                                    <span class="guide-number">01</span>
                                    Periksa kembali game yang terhubung dengan paket.
                                </div>

                                <div class="guide-item">
                                    <span class="guide-number">02</span>
                                    Sesuaikan nama paket, nominal, dan harga.
                                </div>

                                <div class="guide-item">
                                    <span class="guide-number">03</span>
                                    Pastikan status paket sudah sesuai sebelum menyimpan perubahan.
                                </div>
                            </div>
                        </section>
                    </aside>
                </div>

                <footer class="footer">
                    <div class="footer-brand">
                        <strong>TopUpZone Admin</strong><br>
                        Pengelolaan paket top up game.
                    </div>

                    <div class="footer-links">
                        <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                        <a href="{{ route('admin.packages.index') }}">Daftar Paket</a>
                        <a href="{{ route('admin.games.index') }}">Game</a>
                        <a href="{{ route('home') }}">Lihat Website</a>
                    </div>
                </footer>
            </main>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const gameInput = document.getElementById('game_id');
        const quantityInput = document.getElementById('quantity');
        const priceInput = document.getElementById('price');
        const statusInputs = document.querySelectorAll('input[name="is_active"]');

        const previewName = document.getElementById('previewName');
        const previewGame = document.getElementById('previewGame');
        const previewQuantity = document.getElementById('previewQuantity');
        const previewPrice = document.getElementById('previewPrice');
        const previewStatus = document.getElementById('previewStatus');

        const numberFormat = new Intl.NumberFormat('id-ID');

        function updatePreview() {
            const selectedOption = gameInput.options[gameInput.selectedIndex];
            const activeRadio = document.querySelector('input[name="is_active"]:checked');
            const active = activeRadio ? activeRadio.value === '1' : false;

            previewName.textContent = nameInput.value.trim() || 'Nama Paket';

            previewGame.textContent = selectedOption && selectedOption.value
                ? selectedOption.text.trim()
                : 'Game pilihanmu';

            previewQuantity.textContent = quantityInput.value !== ''
                ? numberFormat.format(Number(quantityInput.value)) + ' unit'
                : '0 unit';

            previewPrice.textContent = 'Rp' + (
                priceInput.value !== ''
                    ? numberFormat.format(Number(priceInput.value))
                    : '0'
            );

            previewStatus.textContent = active ? 'Aktif' : 'Nonaktif';
            previewStatus.style.color = active ? '#166534' : '#9a3412';
            previewStatus.style.borderColor = active ? '#86efac' : '#fdba74';
            previewStatus.style.background = active ? '#dcfce7' : '#ffedd5';
        }

        nameInput.addEventListener('input', updatePreview);
        gameInput.addEventListener('change', updatePreview);
        quantityInput.addEventListener('input', updatePreview);
        priceInput.addEventListener('input', updatePreview);

        statusInputs.forEach(function (input) {
            input.addEventListener('change', updatePreview);
        });

        updatePreview();
    </script>
</body>
</html>