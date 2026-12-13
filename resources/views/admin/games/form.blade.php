<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f5f4">
    <title>{{ $pageTitle }} — TopUpZone Admin</title>

    <style>
        :root {
            --game-red: #e53a35;
            --game-red-dark: #c62828;
            --game-ink: #171717;
            --game-muted: #707070;
            --game-line: #e5e5e5;
            --game-accent: #ff7772;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--game-ink);
            background: #f5f5f4;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        input,
        textarea,
        button {
            font: inherit;
        }

        .page-shell {
            width: min(1380px, calc(100% - 48px));
            margin: 0 auto;
        }

        .main-column {
            padding-bottom: 45px;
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

        .brand-mark svg {
            width: 21px;
            height: 21px;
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
            background: var(--game-red);
            content: "";
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            min-height: 40px;
            padding: 0 15px;
            border: 1px solid var(--game-ink);
            border-radius: 7px;
            color: white;
            background: var(--game-ink);
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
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
            min-height: 205px;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-top: 24px;
            padding: 34px 39px;
            overflow: hidden;
            border-radius: 19px;
            background:
                radial-gradient(circle at 88% 15%, rgba(229, 58, 53, .2), transparent 34%),
                linear-gradient(115deg, #202020, #111 75%);
        }

        .page-intro::after {
            position: absolute;
            top: -115px;
            right: 35px;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 50%;
            box-shadow:
                0 0 0 38px rgba(255, 255, 255, .025),
                0 0 0 76px rgba(255, 255, 255, .025);
            content: "";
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
            border: 1px solid rgba(255, 119, 114, .28);
            border-radius: 5px;
            color: #ffc1be;
            background: rgba(229, 58, 53, .12);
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
            margin: 16px 0 9px;
            color: #fff;
            font-size: clamp(30px, 3.4vw, 42px);
            letter-spacing: -1.5px;
        }

        .page-intro h1 span {
            color: var(--game-accent);
        }

        .page-intro p {
            max-width: 550px;
            margin: 0;
            color: #b7c7df;
            font-size: 12px;
            line-height: 1.8;
        }

        .intro-icon {
            position: relative;
            z-index: 1;
            display: grid;
            width: 92px;
            height: 92px;
            flex-shrink: 0;
            place-items: center;
            margin-right: 24px;
            border: 1px solid rgba(255, 119, 114, .28);
            border-radius: 22px;
            color: #ff9a96;
            background: linear-gradient(145deg, rgba(229, 58, 53, .2), rgba(255,255,255,.06));
            box-shadow: 0 18px 45px rgba(0, 0, 0, .22);
        }

        .intro-icon svg {
            width: 44px;
            height: 44px;
            stroke: currentColor;
            stroke-width: 1.6;
        }

        .alert {
            margin-top: 17px;
            padding: 13px 16px;
            border: 1px solid #f0cccc;
            border-radius: 9px;
            color: #9c3333;
            background: #fff4f2;
            font-size: 11px;
            line-height: 1.8;
        }

        .content-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(240px, .75fr);
            align-items: start;
            gap: 17px;
            margin-top: 27px;
        }

        .form-card,
        .side-card {
            border: 1px solid var(--game-line);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 32px rgba(23, 23, 23, .035);
        }

        .form-card {
            overflow: hidden;
        }

        .form-card-header {
            padding: 20px 23px;
            border-bottom: 1px solid var(--game-line);
            background: #fafafa;
        }

        .form-kicker {
            display: block;
            margin-bottom: 6px;
            color: var(--game-red);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .form-card-header h2 {
            margin: 0;
            color: var(--game-ink);
            font-size: 21px;
            font-weight: 850;
            letter-spacing: -.6px;
        }

        .form-card-header p {
            margin: 6px 0 0;
            color: var(--game-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .form-body {
            padding: 23px;
        }

        .field {
            margin-bottom: 19px;
        }

        .field:last-child {
            margin-bottom: 0;
        }

        .field-label {
            display: block;
            margin-bottom: 8px;
            color: #424242;
            font-size: 11px;
            font-weight: 800;
        }

        .required {
            color: var(--game-red);
        }

        .field-input,
        .field-textarea {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #d7d7d7;
            border-radius: 9px;
            outline: none;
            color: var(--game-ink);
            background: white;
            font-size: 12px;
            transition: .2s ease;
        }

        .field-textarea {
            min-height: 105px;
            resize: vertical;
            line-height: 1.7;
        }

        .field-input:hover,
        .field-textarea:hover {
            border-color: #bcbcbc;
        }

        .field-input:focus,
        .field-textarea:focus {
            border-color: var(--game-red);
            box-shadow: 0 0 0 3px rgba(229, 58, 53, .1);
        }

        .field-input::placeholder,
        .field-textarea::placeholder {
            color: #999;
        }

        .field-hint {
            display: block;
            margin-top: 7px;
            color: #888;
            font-size: 10px;
            line-height: 1.6;
        }

        .field-error {
            display: block;
            margin-top: 6px;
            color: #c62828;
            font-size: 10px;
        }

        .status-field {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px;
            border: 1px solid var(--game-line);
            border-radius: 9px;
            background: #fafafa;
        }

        .status-copy strong {
            display: block;
            color: var(--game-ink);
            font-size: 11px;
        }

        .status-copy span {
            display: block;
            margin-top: 4px;
            color: var(--game-muted);
            font-size: 10px;
        }

        .switch {
            position: relative;
            display: inline-flex;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }

        .switch input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            opacity: 0;
        }

        .switch-slider {
            position: absolute;
            inset: 0;
            border-radius: 30px;
            background: #c9c9c9;
            cursor: pointer;
            transition: .2s ease;
        }

        .switch-slider::before {
            position: absolute;
            bottom: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: white;
            content: "";
            transition: .2s ease;
        }

        .switch input:checked + .switch-slider {
            background: var(--game-red);
        }

        .switch input:focus-visible + .switch-slider {
            outline: 3px solid rgba(229, 58, 53, .35);
            outline-offset: 3px;
        }

        .switch input:checked + .switch-slider::before {
            transform: translateX(20px);
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 23px;
            padding-top: 19px;
            border-top: 1px solid var(--game-line);
        }

        .button {
            display: inline-flex;
            min-height: 41px;
            align-items: center;
            justify-content: center;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }

        .button-primary {
            border-color: var(--game-red);
            color: white;
            background: var(--game-red);
        }

        .button-primary:hover {
            border-color: var(--game-red-dark);
            background: var(--game-red-dark);
            box-shadow: 0 7px 18px rgba(198, 40, 40, .18);
            transform: translateY(-1px);
        }

        .button-secondary {
            border-color: var(--game-line);
            color: #444;
            background: white;
        }

        .button-secondary:hover {
            background: #f5f5f5;
        }

        .button:focus-visible,
        .logout-button:focus-visible,
        .top-nav a:focus-visible,
        .mobile-nav a:focus-visible {
            outline: 3px solid rgba(229, 58, 53, .35);
            outline-offset: 3px;
        }

        .side-card {
            padding: 20px;
        }

        .side-card h3 {
            margin: 0 0 14px;
            color: var(--game-ink);
            font-size: 14px;
            font-weight: 850;
        }

        .side-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
        }

        .side-info:last-child {
            margin-bottom: 0;
        }

        .side-info-icon {
            display: grid;
            width: 29px;
            height: 29px;
            flex-shrink: 0;
            place-items: center;
            border: 1px solid #f0d7d6;
            border-radius: 8px;
            color: var(--game-red);
            background: #fff3f2;
            font-size: 12px;
            font-weight: 800;
        }

        .side-info strong {
            display: block;
            margin-bottom: 4px;
            color: #333;
            font-size: 10px;
        }

        .side-info p {
            margin: 0;
            color: #777;
            font-size: 10px;
            line-height: 1.6;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 38px;
            padding: 22px 2px 5px;
            border-top: 1px solid var(--game-line);
            color: #777;
            font-size: 10px;
        }

        .footer strong {
            color: var(--game-ink);
        }

        @media (max-width: 800px) {
            .content-layout {
                grid-template-columns: 1fr;
            }

            .side-card {
                order: 2;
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
                min-height: 165px;
                margin-top: 15px;
                padding: 22px 18px;
                border-radius: 12px;
            }

            .page-intro h1 {
                font-size: 29px;
            }

            .page-intro p {
                font-size: 11px;
            }

            .intro-icon {
                width: 53px;
                height: 53px;
                margin: 0;
                border-radius: 13px;
                font-size: 25px;
            }

            .content-layout {
                margin-top: 17px;
            }

            .form-card-header {
                padding: 17px;
            }

            .form-body {
                padding: 17px;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .form-actions .button {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>
<body>
    <div class="page-shell admin-panel">
        <main class="main-column">
            <header class="topbar">
                <a href="{{ route('admin.orders.index') }}" class="brand" aria-label="TopUpZone Admin">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.2 2.8 5.8 13h5.1l-.5 8.2L18.2 11h-5.1l.1-8.2Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="brand-name">TopUp <span>Game Zone</span></span>
                </a>

                <nav class="top-nav" aria-label="Navigasi admin">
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

            <nav class="mobile-nav" aria-label="Navigasi admin mobile">
                <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                <a href="{{ route('admin.packages.index') }}">Paket</a>
                <a href="{{ route('admin.games.index') }}" class="active">Game</a>
                <a href="{{ route('home') }}">Website</a>
            </nav>

            <section class="page-intro">
                <div class="intro-copy">
                    <div class="eyebrow"><span></span> Kelola katalog game</div>
                    <h1>{{ $game ? 'Edit' : 'Tambah' }} <span>Game</span></h1>
                    <p>{{ $pageDescription }}</p>
                </div>

                <div class="intro-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.5 8h11a4 4 0 0 1 3.8 5.3l-1.1 3.5a2 2 0 0 1-3.3.8L14.7 15H9.3l-2.2 2.6a2 2 0 0 1-3.3-.8l-1.1-3.5A4 4 0 0 1 6.5 8Z" stroke="currentColor" stroke-linejoin="round"/>
                        <path d="M7.5 10.5v4m-2-2h4m7-1h.01M18 13h.01" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/>
                    </svg>
                </div>
            </section>

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="content-layout">
                <section class="form-card">
                    <div class="form-card-header">
                        <span class="form-kicker">Informasi katalog</span>
                        <h2>{{ $pageTitle }}</h2>
                        <p>Lengkapi informasi game di bawah ini.</p>
                    </div>

                    <form
                        action="{{ $formAction }}"
                        method="POST"
                        class="form-body"
                        data-slug-manually-changed="{{ old('slug', $game?->slug) ? 'true' : 'false' }}"
                    >
                        @csrf

                        @if ($formMethod !== 'POST')
                            @method($formMethod)
                        @endif

                        <div class="field">
                            <label for="name" class="field-label">
                                Nama Game <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="field-input"
                                value="{{ old('name', $game?->name) }}"
                                placeholder="Contoh: Mobile Legends"
                                maxlength="255"
                                required
                            >

                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="slug" class="field-label">
                                Slug Game <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="slug"
                                name="slug"
                                class="field-input"
                                value="{{ old('slug', $game?->slug) }}"
                                placeholder="Contoh: mobile-legends"
                                maxlength="255"
                                pattern="[A-Za-z0-9_-]+"
                                required
                            >

                            <span class="field-hint">
                                Slug digunakan pada alamat halaman top up game. Contoh: /topup/mobile-legends.
                            </span>

                            @error('slug')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="description" class="field-label">Deskripsi Game</label>

                            <textarea
                                id="description"
                                name="description"
                                class="field-textarea"
                                maxlength="1000"
                                placeholder="Tuliskan deskripsi singkat tentang game..."
                            >{{ old('description', $game?->description) }}</textarea>

                            <span class="field-hint">
                                Deskripsi ini dapat digunakan sebagai informasi game pada katalog.
                            </span>

                            @error('description')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="icon" class="field-label">Icon Game</label>

                            <input
                                type="text"
                                id="icon"
                                name="icon"
                                class="field-input"
                                value="{{ old('icon', $game?->icon) }}"
                                placeholder="Contoh: 🎮 atau alamat file icon"
                                maxlength="255"
                            >

                            <span class="field-hint">
                                Isi menggunakan format icon yang saat ini digunakan oleh katalog game TopUpZone.
                            </span>

                            @error('icon')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="theme" class="field-label">Tema Game</label>

                            <input
                                type="text"
                                id="theme"
                                name="theme"
                                class="field-input"
                                value="{{ old('theme', $game?->theme) }}"
                                placeholder="Masukkan nilai tema game"
                                maxlength="255"
                            >

                            <span class="field-hint">
                                Gunakan format tema yang sesuai dengan implementasi tampilan game di website.
                            </span>

                            @error('theme')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <div class="status-field">
                                <div class="status-copy">
                                    <strong>Status Game</strong>
                                    <span>Aktifkan agar game tersedia di katalog website.</span>
                                </div>

                                <label class="switch">
                                    <input
                                        type="hidden"
                                        name="is_active"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        aria-label="Aktifkan game"
                                        @checked((bool) old('is_active', $game?->is_active ?? true))
                                    >

                                    <span class="switch-slider"></span>
                                </label>
                            </div>

                            @error('is_active')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('admin.games.index') }}" class="button button-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="button button-primary">
                                {{ $game ? 'Simpan Perubahan' : 'Simpan Game' }}
                            </button>
                        </div>
                    </form>
                </section>

                <aside class="side-card">
                    <h3>Informasi Pengisian</h3>

                    <div class="side-info">
                        <div class="side-info-icon">1</div>
                        <div>
                            <strong>Nama Game</strong>
                            <p>Gunakan nama game yang mudah dikenali oleh pelanggan.</p>
                        </div>
                    </div>

                    <div class="side-info">
                        <div class="side-info-icon">2</div>
                        <div>
                            <strong>Slug Game</strong>
                            <p>Slug harus unik karena digunakan sebagai alamat halaman top up.</p>
                        </div>
                    </div>

                    <div class="side-info">
                        <div class="side-info-icon">3</div>
                        <div>
                            <strong>Icon dan Tema</strong>
                            <p>Sesuaikan dengan format icon dan tema yang sudah digunakan pada katalog.</p>
                        </div>
                    </div>

                    <div class="side-info">
                        <div class="side-info-icon">4</div>
                        <div>
                            <strong>Status Game</strong>
                            <p>Game nonaktif tidak seharusnya ditampilkan sebagai pilihan top up baru.</p>
                        </div>
                    </div>
                </aside>
            </div>

            <footer class="footer">
                <div>
                    <strong>TopUpZone Admin</strong><br>
                    Panel pengelolaan game, pesanan, dan paket top up.
                </div>

                <div>
                    <a href="{{ route('admin.games.index') }}">Kembali ke Daftar Game</a>
                </div>
            </footer>
        </main>
    </div>

    <script>
        const gameForm = document.querySelector('.form-body');
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        let slugManuallyChanged = gameForm.dataset.slugManuallyChanged === 'true';

        slugInput.addEventListener('input', function () {
            slugManuallyChanged = true;
        });

        nameInput.addEventListener('input', function () {
            if (slugManuallyChanged) {
                return;
            }

            slugInput.value = this.value
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        });
    </script>
</body>
</html>