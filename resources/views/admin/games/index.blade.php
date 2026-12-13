<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f5f4">
    <title>Kelola Game — TopUpZone Admin</title>

    <style>
        :root {
            --game-red: #e53a35;
            --game-red-dark: #c62828;
            --game-ink: #171717;
            --game-muted: #707070;
            --game-line: #e5e5e5;
            --game-paper: #f5f5f4;
            --game-blue: #79b8ff;
            --game-navy: #14233c;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--game-ink);
            background: var(--game-paper);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .page-shell {
            width: min(1380px, calc(100% - 48px));
            margin: 0 auto;
        }

        .main-column {
            padding-bottom: 40px;
        }

        .topbar {
            display: flex;
            min-height: 78px;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid var(--game-line);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 19px;
            font-weight: 850;
            letter-spacing: -.8px;
        }

        .brand-mark {
            display: grid;
            width: 37px;
            height: 37px;
            place-items: center;
            border-radius: 9px;
            color: white;
            background: var(--game-red);
            font-size: 17px;
            font-weight: 900;
        }

        .brand-name span {
            color: var(--game-red);
        }

        .top-nav {
            display: flex;
            align-items: center;
            gap: clamp(16px, 2.5vw, 32px);
            margin-left: auto;
        }

        .top-nav a {
            position: relative;
            padding: 11px 0;
            color: #626262;
            font-size: 12px;
            font-weight: 700;
        }

        .top-nav a:hover,
        .top-nav a.active {
            color: var(--game-ink);
        }

        .top-nav a.active::after {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 2px;
            border-radius: 4px;
            background: var(--game-red);
            content: "";
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
            border: 1px solid var(--game-ink);
            border-radius: 7px;
            color: white;
            background: var(--game-ink);
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout-button:hover {
            border-color: var(--game-red);
            background: var(--game-red);
        }

        .mobile-nav {
            display: none;
        }

        .page-intro {
            position: relative;
            display: flex;
            min-height: 220px;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-top: 24px;
            padding: 35px 40px;
            overflow: hidden;
            border-radius: 20px;
            background:
                radial-gradient(circle at 88% 15%, rgba(75, 130, 220, .23), transparent 34%),
                linear-gradient(115deg, #192f50, #111e33 75%);
        }

        .page-intro::after {
            position: absolute;
            top: -125px;
            right: 35px;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(145, 184, 245, .13);
            border-radius: 50%;
            box-shadow:
                0 0 0 38px rgba(145, 184, 245, .025),
                0 0 0 76px rgba(145, 184, 245, .025);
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
            border: 1px solid rgba(121, 184, 255, .25);
            border-radius: 5px;
            color: #b8d7ff;
            background: rgba(57, 132, 255, .1);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--game-red);
        }

        .page-intro h1 {
            margin: 17px 0 10px;
            color: #fff;
            font-size: clamp(30px, 3.4vw, 43px);
            letter-spacing: -1.7px;
        }

        .page-intro h1 span {
            color: var(--game-blue);
        }

        .page-intro p {
            max-width: 560px;
            margin: 0;
            color: #b7c7df;
            font-size: 12px;
            line-height: 1.9;
        }

        .intro-icon {
            position: relative;
            z-index: 1;
            display: grid;
            width: 116px;
            height: 116px;
            flex-shrink: 0;
            place-items: center;
            margin-right: 35px;
            border: 1px solid rgba(158, 194, 250, .22);
            border-radius: 27px;
            color: #9bc6ff;
            background: linear-gradient(145deg, rgba(255,255,255,.12), rgba(255,255,255,.025));
            font-size: 52px;
            transform: rotate(-5deg);
        }

        .alert {
            margin-top: 17px;
            padding: 13px 16px;
            border: 1px solid #c9e2cd;
            border-radius: 9px;
            color: #28643c;
            background: #f0f8ef;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-error {
            border-color: #f0cccc;
            color: #9c3333;
            background: #fff4f2;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
            margin-top: 18px;
        }

        .stat-card {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 14px;
            padding: 19px;
            border: 1px solid var(--game-line);
            border-radius: 14px;
            background: #fff;
        }

        .stat-icon {
            display: grid;
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            place-items: center;
            border: 1px solid #f0d7d6;
            border-radius: 10px;
            color: var(--game-red);
            background: #fff3f2;
            font-size: 21px;
        }

        .stat-label {
            display: block;
            margin-bottom: 5px;
            color: var(--game-muted);
            font-size: 10px;
        }

        .stat-value {
            display: block;
            color: var(--game-ink);
            font-size: 24px;
            font-weight: 850;
        }

        .section {
            margin-top: 39px;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 19px;
        }

        .section-kicker {
            display: block;
            margin-bottom: 8px;
            color: var(--game-red);
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            margin: 0;
            color: var(--game-ink);
            font-size: 27px;
            font-weight: 850;
            letter-spacing: -1px;
        }

        .section-heading p {
            margin: 8px 0 0;
            color: var(--game-muted);
            font-size: 11px;
        }

        .add-button {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border: 1px solid var(--game-red);
            border-radius: 7px;
            color: white;
            background: var(--game-red);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
            transition: .2s ease;
        }

        .add-button:hover {
            border-color: var(--game-red-dark);
            color: white;
            background: var(--game-red-dark);
            transform: translateY(-2px);
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
            padding: 12px;
            border-radius: 12px;
            background: #3d4655;
        }

        .toolbar-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #fff;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .toolbar-label span {
            color: #8ec2ff;
            font-size: 18px;
        }

        .toolbar-form {
            display: flex;
            width: min(100%, 510px);
            align-items: center;
            gap: 9px;
        }

        .search-input {
            width: 100%;
            min-width: 0;
            height: 42px;
            padding: 0 13px;
            border: 1px solid #dedede;
            border-radius: 7px;
            outline: none;
            color: var(--game-ink);
            background: #fff;
            font-size: 11px;
        }

        .filter-select {
            width: 135px;
            height: 42px;
            padding: 0 10px;
            border: 1px solid #dedede;
            border-radius: 7px;
            outline: none;
            color: var(--game-ink);
            background: #fff;
            font-size: 10px;
        }

        .filter-button {
            height: 42px;
            padding: 0 15px;
            border: 1px solid var(--game-red);
            border-radius: 7px;
            color: white;
            background: var(--game-red);
            font-size: 10px;
            font-weight: 750;
            cursor: pointer;
        }

        .table-shell {
            overflow: hidden;
            border: 1px solid var(--game-line);
            border-radius: 13px;
            background: #fff;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .games-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
        }

        .games-table thead {
            background: #f5f5f5;
        }

        .games-table th {
            padding: 15px 17px;
            border-bottom: 1px solid var(--game-line);
            color: #626262;
            font-size: 9px;
            font-weight: 850;
            letter-spacing: .7px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .games-table td {
            padding: 15px 17px;
            border-bottom: 1px solid #ededed;
            color: #454545;
            font-size: 11px;
            vertical-align: middle;
        }

        .games-table tbody tr:hover {
            background: #fafafa;
        }

        .games-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .game-cell {
            display: flex;
            min-width: 190px;
            align-items: center;
            gap: 11px;
        }

        .game-icon {
            display: grid;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            place-items: center;
            overflow: hidden;
            border: 1px solid #f0d7d6;
            border-radius: 10px;
            color: var(--game-red);
            background: #fff3f2;
            font-size: 22px;
            font-weight: 800;
        }

        .game-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .game-title {
            display: block;
            color: var(--game-ink);
            font-size: 12px;
            font-weight: 800;
        }

        .game-slug {
            display: block;
            margin-top: 4px;
            color: #888;
            font-size: 9px;
        }

        .game-description {
            display: block;
            max-width: 230px;
            color: #777;
            line-height: 1.6;
        }

        .game-theme {
            display: inline-flex;
            padding: 6px 9px;
            border: 1px solid var(--game-line);
            border-radius: 5px;
            color: #555;
            background: #fafafa;
            font-size: 9px;
            font-weight: 700;
        }

        .package-count {
            color: var(--game-ink);
            font-weight: 800;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 9px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status-active {
            border-color: #ccebdc;
            color: #23804d;
            background: #effaf4;
        }

        .status-inactive {
            border-color: #f2dfc9;
            color: #a5682d;
            background: #fff8ee;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .action-button {
            display: inline-flex;
            min-height: 33px;
            align-items: center;
            justify-content: center;
            padding: 0 10px;
            border: 1px solid var(--game-line);
            border-radius: 6px;
            color: #444;
            background: white;
            font-size: 10px;
            font-weight: 750;
            cursor: pointer;
            transition: .2s ease;
        }

        .action-button:hover {
            border-color: #aaa;
            background: #f7f7f7;
        }

        .action-toggle {
            border-color: #f0d7d6;
            color: var(--game-red-dark);
            background: #fff6f5;
        }

        .action-delete {
            border-color: #f0cccc;
            color: #b53030;
            background: #fff4f2;
        }

        .action-form {
            margin: 0;
        }

        .empty-state {
            padding: 48px 20px;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 58px;
            height: 58px;
            place-items: center;
            margin: 0 auto 14px;
            border: 1px solid #f0d7d6;
            border-radius: 14px;
            color: var(--game-red);
            background: #fff3f2;
            font-size: 26px;
        }

        .empty-state h3 {
            margin: 0 0 7px;
            color: var(--game-ink);
            font-size: 16px;
        }

        .empty-state p {
            margin: 0 0 17px;
            color: var(--game-muted);
            font-size: 11px;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 17px;
            border-top: 1px solid var(--game-line);
            color: #777;
            font-size: 10px;
        }

        .pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .pagination nav > div:first-child {
            display: none;
        }

        .pagination nav > div:last-child > span,
        .pagination nav > div:last-child > a {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination nav span span,
        .pagination nav span a,
        .pagination nav a {
            display: inline-flex;
            min-width: 29px;
            min-height: 29px;
            align-items: center;
            justify-content: center;
            padding: 4px 8px;
            border: 1px solid var(--game-line);
            border-radius: 6px;
            color: #555;
            background: #fff;
            font-size: 10px;
        }

        .pagination nav span[aria-current] span {
            border-color: var(--game-red);
            color: white;
            background: var(--game-red);
        }

        .footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 38px;
            padding: 22px 2px 5px;
            border-top: 1px solid var(--game-line);
        }

        .footer-brand {
            color: #777;
            font-size: 10px;
            line-height: 1.8;
        }

        .footer-brand strong {
            color: var(--game-ink);
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 17px;
        }

        .footer-links a {
            color: #777;
            font-size: 10px;
        }

        .footer-links a:hover {
            color: var(--game-red);
        }

        @media (max-width: 850px) {
            .page-shell {
                width: min(100% - 30px, 760px);
            }

            .top-nav {
                gap: 13px;
            }

            .intro-icon {
                margin-right: 5px;
            }
        }

        @media (max-width: 640px) {
            .page-shell {
                width: calc(100% - 24px);
            }

            .topbar {
                min-height: 65px;
            }

            .brand {
                font-size: 16px;
            }

            .brand-mark {
                width: 33px;
                height: 33px;
            }

            .top-nav {
                display: none;
            }

            .logout-button {
                min-height: 35px;
                padding: 0 10px;
            }

            .mobile-nav {
                display: flex;
                gap: 7px;
                padding: 9px 0 2px;
                overflow-x: auto;
            }

            .mobile-nav a {
                padding: 8px 10px;
                border: 1px solid var(--game-line);
                border-radius: 6px;
                color: #555;
                background: #fff;
                font-size: 10px;
                font-weight: 700;
                white-space: nowrap;
            }

            .mobile-nav a.active {
                border-color: #f0d7d6;
                color: var(--game-red);
                background: #fff3f2;
            }

            .page-intro {
                min-height: 175px;
                margin-top: 15px;
                padding: 23px 19px;
                border-radius: 13px;
            }

            .page-intro h1 {
                font-size: 30px;
            }

            .page-intro p {
                font-size: 11px;
            }

            .intro-icon {
                width: 58px;
                height: 58px;
                margin: 0;
                border-radius: 14px;
                font-size: 27px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .stat-card {
                gap: 9px;
                padding: 12px;
            }

            .stat-icon {
                width: 36px;
                height: 36px;
                font-size: 17px;
            }

            .stat-value {
                font-size: 20px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .section-heading h2 {
                font-size: 23px;
            }

            .add-button {
                width: 100%;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .toolbar-form {
                display: grid;
                grid-template-columns: 1fr 1fr;
                width: 100%;
            }

            .search-input {
                grid-column: 1 / -1;
            }

            .filter-select,
            .filter-button {
                width: 100%;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .pagination {
                max-width: 100%;
                overflow-x: auto;
            }

            .footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>
<body>
    <div class="page-shell admin-panel">
        <main class="main-column">
            <header class="topbar">
                <a href="{{ route('admin.orders.index') }}" class="brand">
                    <span class="brand-mark">♟</span>
                    <span class="brand-name">TopUp <span>Game Zone</span></span>
                </a>

                <nav class="top-nav">
                    <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                    <a href="{{ route('admin.packages.index') }}">Paket Top Up</a>
                    <a href="{{ route('admin.games.index') }}" class="active">Game</a>
                    <a href="{{ route('home') }}">Lihat Website</a>
                </nav>

                <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-button">Keluar</button>
                </form>
            </header>

            <nav class="mobile-nav">
                <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                <a href="{{ route('admin.packages.index') }}">Paket</a>
                <a href="{{ route('admin.games.index') }}" class="active">Game</a>
                <a href="{{ route('home') }}">Website</a>
            </nav>

            <section class="page-intro">
                <div class="intro-copy">
                    <div class="eyebrow"><span></span> Game management</div>
                    <h1>Kelola <span>Game.</span></h1>
                    <p>Atur katalog game, informasi, tema, dan ketersediaan game yang ditampilkan pada website TopUpZone.</p>
                </div>

                <div class="intro-icon">🎮</div>
            </section>

            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">🎮</div>
                    <div>
                        <span class="stat-label">Total Game</span>
                        <strong class="stat-value">{{ $totalGames }}</strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">✓</div>
                    <div>
                        <span class="stat-label">Game Aktif</span>
                        <strong class="stat-value">{{ $activeGames }}</strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">−</div>
                    <div>
                        <span class="stat-label">Game Nonaktif</span>
                        <strong class="stat-value">{{ $inactiveGames }}</strong>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section-heading">
                    <div>
                        <span class="section-kicker">Game catalog</span>
                        <h2>Daftar Game</h2>
                        <p>Kelola game yang tersedia di katalog TopUpZone.</p>
                    </div>

                    <a href="{{ route('admin.games.create') }}" class="add-button">
                        + Tambah Game
                    </a>
                </div>

                <div class="toolbar">
                    <div class="toolbar-label">
                        <span>▦</span>
                        Data Game
                    </div>

                    <form action="{{ route('admin.games.index') }}" method="GET" class="toolbar-form">
                        <input
                            type="search"
                            name="search"
                            class="search-input"
                            value="{{ request('search') }}"
                            placeholder="Cari nama atau slug game..."
                        >

                        <select name="status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(request('status') === 'active')>Aktif</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                        </select>

                        <button type="submit" class="filter-button">Cari</button>
                    </form>
                </div>

                <div class="table-shell">
                    <div class="table-scroll">
                        <table class="games-table">
                            <thead>
                                <tr>
                                    <th>Game</th>
                                    <th>Deskripsi</th>
                                    <th>Tema</th>
                                    <th>Jumlah Paket</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($games as $game)
                                    <tr>
                                        <td>
                                            <div class="game-cell">
                                                <div class="game-icon">
                                                    @if (
                                                        $game->icon &&
                                                        (
                                                            \Illuminate\Support\Str::startsWith($game->icon, 'http://') ||
                                                            \Illuminate\Support\Str::startsWith($game->icon, 'https://') ||
                                                            \Illuminate\Support\Str::startsWith($game->icon, '/') ||
                                                            \Illuminate\Support\Str::startsWith($game->icon, 'storage/')
                                                        )
                                                    )
                                                        <img
                                                            src="{{ \Illuminate\Support\Str::startsWith($game->icon, ['http://', 'https://']) ? $game->icon : asset(ltrim($game->icon, '/')) }}"
                                                            alt="{{ $game->name }}"
                                                        >
                                                    @else
                                                        {{ $game->icon ?: '🎮' }}
                                                    @endif
                                                </div>

                                                <div>
                                                    <span class="game-title">{{ $game->name }}</span>
                                                    <span class="game-slug">{{ $game->slug }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="game-description">
                                                {{ $game->description ?: 'Belum ada deskripsi.' }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="game-theme">
                                                {{ $game->theme ?: 'Default' }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="package-count">
                                                {{ $game->topup_packages_count }}
                                            </span>
                                            paket
                                        </td>

                                        <td>
                                            <span class="status {{ $game->is_active ? 'status-active' : 'status-inactive' }}">
                                                {{ $game->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="action-group">
                                                <a
                                                    href="{{ route('admin.games.edit', $game) }}"
                                                    class="action-button"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('admin.games.toggle', $game) }}"
                                                    method="POST"
                                                    class="action-form"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="action-button action-toggle">
                                                        {{ $game->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                                <form
                                                    action="{{ route('admin.games.destroy', $game) }}"
                                                    method="POST"
                                                    class="action-form"
                                                    onsubmit="return confirm('Yakin ingin menghapus game {{ addslashes($game->name) }}?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="action-button action-delete">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <div class="empty-icon">🎮</div>
                                                <h3>Belum ada data game</h3>
                                                <p>Tambahkan game pertama agar bisa ditampilkan di katalog TopUpZone.</p>
                                                <a href="{{ route('admin.games.create') }}" class="add-button">
                                                    + Tambah Game
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        <span>
                            Menampilkan {{ $games->count() }} dari {{ $games->total() }} game
                        </span>

                        <div class="pagination">
                            {{ $games->links() }}
                        </div>
                    </div>
                </div>
            </section>

            <footer class="footer">
                <div class="footer-brand">
                    <strong>TopUpZone Admin</strong><br>
                    Panel pengelolaan game, pesanan, dan paket top up.
                </div>

                <div class="footer-links">
                    <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                    <a href="{{ route('admin.packages.index') }}">Paket Top Up</a>
                    <a href="{{ route('admin.games.index') }}">Game</a>
                    <a href="{{ route('home') }}">Lihat Website</a>
                </div>
            </footer>
        </main>
    </div>
</body>
</html>