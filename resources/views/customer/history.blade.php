<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>Riwayat Pesanan — TopUpZone</title>

    <style>
        :root {
            --bg: #080f1e;
            --panel: #111e32;
            --panel-light: #172740;
            --blue: #3984ff;
            --blue-light: #80b9ff;
            --text: #f5f8ff;
            --muted: #96a8c4;
            --border: rgba(160, 188, 232, .14);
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
                radial-gradient(ellipse at 95% 20%, rgba(89, 74, 205, .10), transparent 32%),
                var(--bg);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        input,
        button,
        select {
            font: inherit;
        }

        .page-shell {
            width: min(1600px, calc(100% - 36px));
            margin: 20px auto;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: linear-gradient(145deg, rgba(17, 30, 51, .97), rgba(10, 19, 34, .98));
            box-shadow: 0 35px 100px rgba(0, 0, 0, .28);
        }

        .app-layout {
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr);
            min-height: calc(100vh - 64px);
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
            place-items: center;
            width: 46px;
            height: 46px;
            margin-bottom: 26px;
            border-radius: 15px;
            color: white;
            background: linear-gradient(145deg, #68b2ff, #2764ed);
            font-size: 15px;
            font-weight: 900;
            box-shadow: 0 8px 25px rgba(57, 132, 255, .25);
        }

        .side-link {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border: 1px solid transparent;
            border-radius: 14px;
            color: #8497b5;
            transition: .2s ease;
        }

        .side-link:hover,
        .side-link.active {
            color: white;
            background: rgba(57, 132, 255, .15);
            border-color: rgba(84, 153, 255, .19);
        }

        .side-link svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .main-column {
            min-width: 0;
            padding: 10px 24px 24px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 65px;
            padding-bottom: 17px;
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
            width: 38px;
            height: 38px;
            border-radius: 12px;
            color: white;
            background: linear-gradient(145deg, #68b2ff, #2764ed);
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
            gap: clamp(16px, 2.5vw, 38px);
        }

        .top-nav a {
            position: relative;
            padding: 12px 0;
            color: #93a5c1;
            font-size: 12px;
            font-weight: 650;
            transition: color .2s ease;
        }

        .top-nav a:hover,
        .top-nav a.active {
            color: white;
        }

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

        .top-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .top-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #dbe7fa;
            font-size: 11px;
            font-weight: 750;
            transition: .2s ease;
        }

        .top-button:hover {
            background: var(--panel-light);
        }

        .mobile-nav {
            display: none;
        }

        .page-intro {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            min-height: 220px;
            margin-top: 25px;
            padding: 35px 38px;
            overflow: hidden;
            border: 1px solid rgba(137, 176, 235, .16);
            border-radius: 25px;
            background:
                radial-gradient(ellipse at 87% 15%, rgba(57, 132, 255, .24), transparent 35%),
                linear-gradient(120deg, #172b49, #111e34 70%);
        }

        .page-intro::after {
            position: absolute;
            top: -120px;
            right: 40px;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(113, 167, 255, .12);
            border-radius: 50%;
            box-shadow:
                0 0 0 35px rgba(113, 167, 255, .025),
                0 0 0 70px rgba(113, 167, 255, .025);
            content: "";
            pointer-events: none;
        }

        .intro-copy {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 11px;
            border: 1px solid rgba(103, 170, 255, .20);
            border-radius: 999px;
            color: #a9ceff;
            background: rgba(54, 119, 227, .12);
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

        .page-intro h1 {
            margin: 17px 0 10px;
            font-size: clamp(30px, 4vw, 43px);
            letter-spacing: -1.7px;
        }

        .page-intro h1 span {
            color: #79b8ff;
        }

        .page-intro p {
            max-width: 520px;
            margin: 0;
            color: #a5b6d0;
            font-size: 12px;
            line-height: 1.9;
        }

        .intro-icon {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 125px;
            height: 125px;
            margin-right: 35px;
            border: 1px solid rgba(158, 194, 250, .22);
            border-radius: 30px;
            color: #9bc6ff;
            background: linear-gradient(145deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .025));
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
            transform: rotate(-5deg);
        }

        .intro-icon svg {
            width: 58px;
            height: 58px;
            stroke: currentColor;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-top: 19px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: rgba(18, 31, 51, .77);
        }

        .stat-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            border: 1px solid rgba(100, 164, 255, .14);
            border-radius: 14px;
            color: #78b5ff;
            background: rgba(57, 132, 255, .12);
        }

        .stat-icon svg {
            width: 21px;
            height: 21px;
            stroke: currentColor;
        }

        .stat-label {
            display: block;
            margin-bottom: 5px;
            color: #94a8c5;
            font-size: 10px;
        }

        .stat-value {
            display: block;
            font-size: 23px;
            font-weight: 850;
            letter-spacing: -.6px;
        }

        .section {
            margin-top: 37px;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .section-kicker {
            display: block;
            margin-bottom: 8px;
            color: #70adff;
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 25px;
            letter-spacing: -.8px;
        }

        .section-heading p {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .search-area {
            display: flex;
            gap: 10px;
            width: min(100%, 390px);
        }

        .search-box {
            display: flex;
            align-items: center;
            flex: 1;
            gap: 9px;
            height: 43px;
            min-width: 0;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #0c1729;
        }

        .search-box svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            color: #8298b9;
        }

        .search-box input {
            width: 100%;
            min-width: 0;
            padding: 0;
            border: 0;
            outline: 0;
            color: white;
            background: transparent;
            font-size: 11px;
        }

        .search-box input::placeholder {
            color: #7185a4;
        }

        .search-button {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border: 0;
            border-radius: 12px;
            color: white;
            background: var(--blue);
            cursor: pointer;
            transition: .2s ease;
        }

        .search-button:hover {
            background: #5596ff;
        }

        .search-button svg {
            width: 18px;
            height: 18px;
        }

        .order-list {
            display: grid;
            gap: 13px;
        }

        .order-card {
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 19px;
            background: linear-gradient(145deg, rgba(24, 40, 64, .88), rgba(15, 27, 46, .95));
            transition: border-color .2s ease, transform .2s ease;
        }

        .order-card:hover {
            border-color: rgba(92, 158, 255, .29);
            transform: translateY(-2px);
        }

        .order-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .order-code-label {
            display: block;
            margin-bottom: 7px;
            color: #8298b8;
            font-size: 9px;
            font-weight: 750;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .order-code {
            overflow-wrap: anywhere;
            color: #e9f1ff;
            font-size: 13px;
            font-weight: 850;
            letter-spacing: .1px;
        }

        .order-date {
            display: block;
            margin-top: 7px;
            color: #8398b7;
            font-size: 10px;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            padding: 8px 11px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 850;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status-pending {
            color: #ffc968;
            border-color: rgba(255, 201, 104, .17);
            background: rgba(255, 184, 66, .09);
        }

        .status-processing {
            color: #79b9ff;
            border-color: rgba(121, 185, 255, .18);
            background: rgba(57, 132, 255, .11);
        }

        .status-completed,
        .status-success {
            color: #70e0ae;
            border-color: rgba(112, 224, 174, .17);
            background: rgba(45, 190, 128, .09);
        }

        .status-cancelled,
        .status-failed,
        .status-rejected {
            color: #ff929f;
            border-color: rgba(255, 146, 159, .17);
            background: rgba(255, 100, 122, .08);
        }

        .order-content {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(140px, .8fr) auto;
            align-items: center;
            gap: 22px;
            padding-top: 18px;
        }

        .order-game {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .game-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 56px;
            height: 56px;
            border: 1px solid rgba(115, 174, 255, .18);
            border-radius: 15px;
            color: #8bc0ff;
            background: linear-gradient(145deg, #243d64, #101d34);
        }

        .game-icon svg {
            width: 27px;
            height: 27px;
            stroke: currentColor;
        }

        .game-copy {
            min-width: 0;
        }

        .game-name {
            display: block;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
            font-size: 13px;
            font-weight: 800;
        }

        .game-package {
            display: block;
            color: #93a7c4;
            font-size: 10px;
            line-height: 1.7;
        }

        .order-detail-label {
            display: block;
            margin-bottom: 7px;
            color: #8398b7;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .order-price {
            display: block;
            color: #f4f8ff;
            font-size: 15px;
            font-weight: 850;
            overflow-wrap: anywhere;
        }

        .order-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 39px;
            padding: 0 13px;
            border: 1px solid rgba(90, 153, 255, .23);
            border-radius: 11px;
            color: #a9ceff;
            background: rgba(57, 132, 255, .09);
            font-size: 10px;
            font-weight: 800;
            transition: .2s ease;
            white-space: nowrap;
        }

        .order-action:hover {
            color: white;
            background: var(--blue);
        }

        .order-action svg {
            width: 15px;
            height: 15px;
        }

        .empty-state,
        .filter-empty {
            padding: 55px 25px;
            border: 1px dashed rgba(151, 181, 224, .20);
            border-radius: 21px;
            text-align: center;
            background: rgba(255, 255, 255, .015);
        }

        .empty-icon {
            display: grid;
            place-items: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 17px;
            border: 1px solid rgba(105, 169, 255, .15);
            border-radius: 18px;
            color: #83baff;
            background: rgba(57, 132, 255, .12);
        }

        .empty-icon svg {
            width: 27px;
            height: 27px;
            stroke: currentColor;
        }

        .empty-state h3,
        .filter-empty h3 {
            margin: 0 0 9px;
            font-size: 17px;
        }

        .empty-state p,
        .filter-empty p {
            max-width: 390px;
            margin: 0 auto 20px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        .primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 0 17px;
            border-radius: 12px;
            color: white;
            background: var(--blue);
            font-size: 11px;
            font-weight: 800;
            transition: .2s ease;
        }

        .primary-button:hover {
            background: #5596ff;
            transform: translateY(-1px);
        }

        .primary-button svg {
            width: 16px;
            height: 16px;
        }

        .filter-empty[hidden] {
            display: none;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 45px;
            padding: 23px 2px 7px;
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

        @media (min-width: 1450px) {
            .order-card {
                padding: 23px;
            }

            .order-content {
                gap: 30px;
            }
        }

        @media (max-width: 1050px) {
            .main-column {
                padding-right: 15px;
                padding-left: 15px;
            }

            .top-nav {
                gap: 17px;
            }

            .order-content {
                grid-template-columns: minmax(0, 1fr) minmax(130px, .7fr);
            }

            .order-action {
                grid-column: 1 / -1;
                width: fit-content;
                margin-left: 69px;
            }

            .intro-icon {
                margin-right: 10px;
            }
        }

        @media (max-width: 760px) {
            .page-shell {
                width: calc(100% - 18px);
                margin: 9px auto;
                padding: 8px;
                border-radius: 23px;
            }

            .app-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .main-column {
                padding: 7px 9px 17px;
            }

            .topbar {
                gap: 10px;
                min-height: 56px;
            }

            .brand {
                gap: 8px;
                font-size: 18px;
            }

            .brand-mark {
                width: 34px;
                height: 34px;
            }

            .top-nav {
                display: none;
            }

            .top-actions {
                margin-left: auto;
            }

            .mobile-nav {
                display: flex;
                justify-content: space-around;
                gap: 4px;
                margin-top: 12px;
                padding: 7px;
                border: 1px solid var(--border);
                border-radius: 13px;
                background: rgba(13, 25, 43, .8);
            }

            .mobile-nav a {
                padding: 9px 10px;
                border-radius: 9px;
                color: #a5b7d1;
                font-size: 10px;
                font-weight: 650;
            }

            .mobile-nav a:hover,
            .mobile-nav a.active {
                color: white;
                background: rgba(57, 132, 255, .15);
            }

            .page-intro {
                min-height: 180px;
                margin-top: 14px;
                padding: 24px 20px;
                border-radius: 19px;
            }

            .page-intro h1 {
                font-size: 31px;
                letter-spacing: -1px;
            }

            .page-intro p {
                font-size: 11px;
            }

            .intro-icon {
                width: 72px;
                height: 72px;
                margin: 0;
                border-radius: 19px;
            }

            .intro-icon svg {
                width: 36px;
                height: 36px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 9px;
                margin-top: 12px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-icon {
                width: 39px;
                height: 39px;
            }

            .stat-value {
                font-size: 20px;
            }

            .section {
                margin-top: 31px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .section-heading h2 {
                font-size: 23px;
            }

            .search-area {
                width: 100%;
            }

            .order-card {
                padding: 15px;
                border-radius: 16px;
            }

            .order-top {
                gap: 10px;
            }

            .order-code {
                font-size: 11px;
            }

            .status {
                padding: 7px 9px;
                font-size: 8px;
            }

            .order-content {
                grid-template-columns: minmax(0, 1fr) auto;
                gap: 16px 10px;
                padding-top: 15px;
            }

            .order-game {
                gap: 10px;
            }

            .game-icon {
                width: 46px;
                height: 46px;
                border-radius: 12px;
            }

            .game-icon svg {
                width: 22px;
                height: 22px;
            }

            .game-name {
                font-size: 11px;
            }

            .game-package {
                font-size: 9px;
            }

            .order-price {
                font-size: 13px;
            }

            .order-action {
                grid-column: 1 / -1;
                width: 100%;
                margin: 0;
            }

            .footer {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 34px;
            }

            .footer-links {
                gap: 14px;
            }
        }

        @media (max-width: 390px) {
            .page-intro {
                padding: 21px 15px;
            }

            .intro-icon {
                width: 55px;
                height: 55px;
                border-radius: 15px;
            }

            .intro-icon svg {
                width: 29px;
                height: 29px;
            }

            .page-intro h1 {
                font-size: 27px;
            }

            .eyebrow {
                font-size: 8px;
            }

            .top-button {
                min-height: 36px;
                padding: 0 9px;
                font-size: 10px;
            }

            .order-top {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>

<body>
    @php
        $orderList = $orders ?? $topupOrders ?? collect();

        $totalOrders = $orderList->count();
        $pendingOrders = $orderList->filter(function ($item) {
            return strtolower((string) $item->status) === 'pending';
        })->count();

        $completedOrders = $orderList->filter(function ($item) {
            return in_array(strtolower((string) $item->status), ['completed', 'success'], true);
        })->count();
    @endphp

    <div class="page-shell">
        <div class="app-layout">
            <aside class="sidebar">
                <a href="{{ route('home') }}" class="sidebar-logo" aria-label="TopUpZone">TZ</a>

                <a href="{{ route('home') }}" class="side-link" aria-label="Beranda" title="Beranda">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 10 9-7 9 7"></path>
                        <path d="M5 9v11h5v-6h4v6h5V9"></path>
                    </svg>
                </a>

                <a href="{{ route('home') }}#games" class="side-link" aria-label="Katalog game" title="Katalog game">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 11h4m-2-2v4"></path>
                        <path d="M15 10h.01M18 13h.01"></path>
                        <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                    </svg>
                </a>

                <a href="{{ route('customer.history') }}" class="side-link active" aria-label="Riwayat pesanan" title="Riwayat pesanan">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>
                </a>

                <div class="sidebar-bottom">
                    <a href="{{ route('customer.login') }}" class="side-link" aria-label="Akun" title="Akun">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21a8 8 0 0 1 16 0"></path>
                        </svg>
                    </a>
                </div>
            </aside>

            <main class="main-column">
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
                        <a href="{{ route('home') }}#games">Semua Game</a>
                        <a href="{{ route('customer.history') }}" class="active">Riwayat Pesanan</a>
                    </nav>

                    <div class="top-actions">
                        <a href="{{ route('customer.login') }}" class="top-button">Akun Saya</a>
                    </div>
                </header>

                <nav class="mobile-nav" aria-label="Navigasi seluler">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('home') }}#games">Semua Game</a>
                    <a href="{{ route('customer.history') }}" class="active">Riwayat</a>
                </nav>

                <section class="page-intro">
                    <div class="intro-copy">
                        <div class="eyebrow"><span></span> Your order center</div>
                        <h1>Riwayat <span>Pesanan.</span></h1>
                        <p>Pantau transaksi top up game kamu dengan lebih mudah. Semua pesanan yang tersedia untuk akunmu ditampilkan di sini.</p>
                    </div>

                    <div class="intro-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                            <path d="M9 8h6M9 12h6M9 16h4"></path>
                        </svg>
                    </div>
                </section>

                <section class="stats-grid" aria-label="Ringkasan pesanan">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="3" width="16" height="18" rx="2"></rect>
                                <path d="M8 8h8M8 12h8M8 16h5"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="stat-label">Total Pesanan</span>
                            <strong class="stat-value">{{ $totalOrders }}</strong>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="stat-label">Menunggu</span>
                            <strong class="stat-value">{{ $pendingOrders }}</strong>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="m8 12 3 3 5-6"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="stat-label">Selesai</span>
                            <strong class="stat-value">{{ $completedOrders }}</strong>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <div class="section-heading">
                        <div>
                            <span class="section-kicker">Transaction history</span>
                            <h2>Semua Transaksi</h2>
                            <p>Cari pesanan berdasarkan kode, nama game, atau paket top up.</p>
                        </div>

                        <label class="search-area">
                            <span class="search-box">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m16 16 4 4"></path>
                                </svg>
                                <input type="search" id="orderSearch" placeholder="Cari pesanan..." aria-label="Cari pesanan">
                            </span>
                            <button type="button" class="search-button" id="searchButton" aria-label="Cari">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m16 16 4 4"></path>
                                </svg>
                            </button>
                        </label>
                    </div>

                    @if ($orderList->isEmpty())
                        <div class="empty-state">
                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                                    <path d="M9 8h6M9 12h6M9 16h3"></path>
                                </svg>
                            </div>
                            <h3>Belum ada pesanan</h3>
                            <p>Pesanan top up yang tersedia untuk akunmu akan muncul di halaman ini. Yuk, temukan game favoritmu terlebih dahulu.</p>
                            <a href="{{ route('home') }}#games" class="primary-button">
                                Jelajahi Game
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    @else
                        <div class="order-list" id="orderList">
                            @foreach ($orderList as $order)
                                @php
                                    $statusValue = strtolower((string) $order->status);
                                    $statusLabel = ucfirst(str_replace('_', ' ', $statusValue));
                                    $paymentStatusLabels = [
                                        'unpaid' => 'Belum dibayar',
                                        'pending' => 'Menunggu pembayaran',
                                        'paid' => 'Lunas',
                                        'failed' => 'Pembayaran gagal',
                                        'cancelled' => 'Dibatalkan',
                                        'refunded' => 'Dana dikembalikan',
                                        'partially_refunded' => 'Pengembalian sebagian',
                                        'untracked' => 'Pesanan lama',
                                    ];
                                    $paymentStatusLabel = $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status);
                                    $gameName = $order->game?->name ?? 'Game';
                                    $searchContent = strtolower(
                                        ($order->order_code ?? '') . ' ' .
                                        $gameName . ' ' .
                                        ($order->package_name ?? '') . ' ' .
                                        ($order->status ?? '')
                                        . ' ' . $paymentStatusLabel
                                    );
                                @endphp

                                <article
                                    class="order-card"
                                    data-search="{{ $searchContent }}"
                                    data-status="{{ $statusValue }}"
                                >
                                    <div class="order-top">
                                        <div>
                                            <span class="order-code-label">Kode Pesanan</span>
                                            <strong class="order-code">{{ $order->order_code }}</strong>
                                            <span class="order-date">{{ $order->created_at?->format('d M Y, H:i') ?? '-' }}</span>
                                        </div>

                                        <span class="status status-{{ $statusValue }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </div>

                                    <div class="order-content">
                                        <div class="order-game">
                                            <div class="game-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M6 11h4m-2-2v4"></path>
                                                    <path d="M15 10h.01M18 13h.01"></path>
                                                    <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                                                </svg>
                                            </div>

                                            <div class="game-copy">
                                                <strong class="game-name">{{ $gameName }}</strong>
                                                <span class="game-package">{{ $order->package_name }}</span>
                                                <span class="game-package">ID Game: {{ $order->game_user_id }}</span>
                                            </div>
                                        </div>

                                        <div>
                                            <span class="order-detail-label">Total Pembayaran</span>
                                            <strong class="order-price">Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}</strong>
                                            <span class="game-package">Pembayaran: {{ $paymentStatusLabel }}</span>
                                        </div>

                                        <a href="{{ route('topup.success', ['order' => $order->order_code]) }}" class="order-action">
                                            Detail Pesanan
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14m-7-7 7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="filter-empty" id="filterEmpty" hidden>
                            <h3>Pesanan tidak ditemukan</h3>
                            <p>Coba kata kunci lain untuk mencari transaksi yang kamu inginkan.</p>
                        </div>
                    @endif
                </section>

                <footer class="footer">
                    <div class="footer-brand">
                        <strong>TopUpZone</strong><br>
                        Satu tempat untuk kebutuhan top up game favoritmu.
                    </div>

                    <div class="footer-links">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('home') }}#games">Katalog Game</a>
                        <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
                    </div>
                </footer>
            </main>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('orderSearch');
        const searchButton = document.getElementById('searchButton');
        const orderCards = Array.from(document.querySelectorAll('.order-card'));
        const filterEmpty = document.getElementById('filterEmpty');

        function filterOrders() {
            const keyword = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            orderCards.forEach(function (card) {
                const content = card.dataset.search || '';
                const matches = content.includes(keyword);

                card.hidden = !matches;

                if (matches) {
                    visibleCount++;
                }
            });

            if (filterEmpty) {
                filterEmpty.hidden = visibleCount !== 0;
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterOrders);
        }

        if (searchButton) {
            searchButton.addEventListener('click', filterOrders);
        }
    </script>
</body>
</html>
