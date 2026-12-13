@php
    $gameImage = null;

    foreach (['webp', 'jpg', 'jpeg', 'png'] as $extension) {
        if (file_exists(public_path('images/games/' . $game->slug . '.' . $extension))) {
            $gameImage = asset('images/games/' . $game->slug . '.' . $extension);
            break;
        }
    }

    $availablePackages = $packages->where('stock', '>', 0);
    $selectedPackage = $availablePackages->firstWhere('id', old('topup_package_id'))
        ?? $availablePackages->first();
    $selectedPackageId = $selectedPackage?->id;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>Top Up {{ $game->name }} — TopUpZone</title>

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

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .page-shell {
            width: min(1450px, calc(100% - 36px));
            margin: 20px auto;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 30px;
            background: linear-gradient(145deg, rgba(17, 30, 51, .97), rgba(10, 19, 34, .98));
            box-shadow: 0 35px 100px rgba(0, 0, 0, .30);
        }

        .main-column {
            min-width: 0;
            padding: 10px 24px 25px;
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
            gap: clamp(16px, 2.5vw, 36px);
        }

        .top-nav a {
            color: #93a5c1;
            font-size: 12px;
            font-weight: 650;
            transition: color .2s ease;
        }

        .top-nav a:hover {
            color: white;
        }

        .nav-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 41px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #dbe7fa;
            background: rgba(255, 255, 255, .02);
            font-size: 11px;
            font-weight: 750;
            transition: .2s ease;
        }

        .nav-button:hover {
            background: var(--panel-light);
        }

        .nav-button svg {
            width: 15px;
            height: 15px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin: 24px 0 0;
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
            margin-top: 20px;
            padding: 34px 38px;
            overflow: hidden;
            border: 1px solid rgba(137, 176, 235, .17);
            border-radius: 25px;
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
            box-shadow: 0 0 0 38px rgba(113, 167, 255, .025), 0 0 0 76px rgba(113, 167, 255, .025);
            content: "";
            pointer-events: none;
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            min-width: 0;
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
            box-shadow: 0 0 10px rgba(101, 173, 255, .7);
        }

        .hero h1 {
            margin: 17px 0 11px;
            font-size: clamp(30px, 4vw, 43px);
            letter-spacing: -1.7px;
            line-height: 1.15;
        }

        .hero h1 span {
            color: #79b8ff;
        }

        .hero p {
            max-width: 560px;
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
            width: 115px;
            height: 115px;
            margin-right: 37px;
            overflow: hidden;
            border: 1px solid rgba(158, 194, 250, .22);
            border-radius: 30px;
            color: #9bc6ff;
            background: linear-gradient(145deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .025));
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
            transform: rotate(-5deg);
        }

        .hero-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: rotate(5deg) scale(1.05);
        }

        .hero-icon svg {
            width: 53px;
            height: 53px;
            stroke: currentColor;
        }

        .content-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(300px, .8fr);
            align-items: start;
            gap: 20px;
            margin-top: 23px;
        }

        .left-column,
        .right-column {
            display: grid;
            gap: 18px;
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
            font-size: 17px;
            letter-spacing: -.45px;
        }

        .card-heading p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .card-body {
            padding: 23px;
        }

        .step-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 21px;
        }

        .step-number {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 37px;
            height: 37px;
            border: 1px solid rgba(103, 170, 255, .2);
            border-radius: 12px;
            color: #8fc0ff;
            background: rgba(54, 119, 227, .12);
            font-size: 12px;
            font-weight: 850;
        }

        .step-heading h3 {
            margin: 0;
            font-size: 14px;
            letter-spacing: -.2px;
        }

        .step-heading p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .field-group + .field-group {
            margin-top: 19px;
        }

        .field-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 9px;
            color: #e4edfc;
            font-size: 11px;
            font-weight: 800;
        }

        .required-mark {
            color: var(--red);
        }

        .optional-label {
            color: #8196b5;
            font-size: 9px;
            font-weight: 600;
        }

        .field-input {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 0 14px;
            outline: none;
            border: 1px solid rgba(160, 188, 232, .16);
            border-radius: 12px;
            color: #f5f8ff;
            background: #0b1525;
            font-size: 12px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .field-input::placeholder {
            color: #657b9c;
        }

        .field-input:focus {
            border-color: #4b94ff;
            box-shadow: 0 0 0 3px rgba(57, 132, 255, .12);
        }

        .field-help {
            margin: 8px 0 0;
            color: #8298b8;
            font-size: 10px;
            line-height: 1.8;
        }

        .field-error {
            margin-top: 7px;
            color: #ff929f;
            font-size: 10px;
            line-height: 1.7;
        }

        .validation-alert {
            display: flex;
            gap: 11px;
            padding: 14px 16px;
            border: 1px solid rgba(255, 146, 159, .2);
            border-radius: 14px;
            color: #ffc2cb;
            background: rgba(255, 100, 122, .07);
            font-size: 11px;
            line-height: 1.8;
        }

        .validation-alert strong {
            display: block;
            margin-bottom: 3px;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .package-option {
            position: relative;
            display: block;
            min-width: 0;
            padding: 16px;
            overflow: hidden;
            border: 1px solid rgba(160, 188, 232, .13);
            border-radius: 16px;
            background: rgba(8, 17, 31, .72);
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .package-option:hover {
            border-color: rgba(103, 170, 255, .48);
            background: rgba(24, 43, 70, .78);
            transform: translateY(-2px);
        }

        .package-option.selected {
            border-color: #3984ff;
            background: linear-gradient(145deg, rgba(57, 132, 255, .16), rgba(12, 25, 45, .9));
            box-shadow: inset 0 0 0 1px rgba(57, 132, 255, .12);
        }

        .package-option.sold-out {
            cursor: not-allowed;
            opacity: .62;
        }

        .package-option.sold-out:hover {
            border-color: rgba(160, 188, 232, .13);
            background: rgba(8, 17, 31, .72);
            transform: none;
        }

        .package-option input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .package-option:has(input:focus-visible) {
            outline: 2px solid #79b8ff;
            outline-offset: 3px;
        }

        .package-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .package-icon {
            display: grid;
            place-items: center;
            width: 35px;
            height: 35px;
            border: 1px solid rgba(103, 170, 255, .14);
            border-radius: 11px;
            color: #a5ceff;
            background: rgba(57, 132, 255, .11);
        }

        .package-icon svg {
            width: 19px;
            height: 19px;
        }

        .package-check {
            display: grid;
            place-items: center;
            width: 19px;
            height: 19px;
            border: 1px solid rgba(160, 188, 232, .24);
            border-radius: 50%;
            color: transparent;
            font-size: 11px;
        }

        .package-option.selected .package-check {
            border-color: #3984ff;
            color: white;
            background: #3984ff;
        }

        .package-name {
            display: block;
            margin-top: 13px;
            color: #f1f6ff;
            font-size: 12px;
            font-weight: 850;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .package-quantity {
            display: block;
            margin-top: 4px;
            color: #91a6c4;
            font-size: 10px;
        }

        .package-price {
            display: block;
            margin-top: 12px;
            color: #9bc6ff;
            font-size: 14px;
            font-weight: 900;
            letter-spacing: -.3px;
            overflow-wrap: anywhere;
        }

        .package-note {
            display: flex;
            gap: 9px;
            margin-top: 16px;
            padding: 12px 13px;
            border: 1px solid rgba(103, 170, 255, .12);
            border-radius: 12px;
            color: #8fa6c6;
            background: rgba(57, 132, 255, .055);
            font-size: 10px;
            line-height: 1.8;
        }

        .package-note span {
            color: #8fc0ff;
            font-weight: 900;
        }

        .empty-packages {
            padding: 27px 20px;
            border: 1px dashed rgba(160, 188, 232, .2);
            border-radius: 15px;
            text-align: center;
        }

        .empty-packages svg {
            width: 34px;
            height: 34px;
            color: #80b8ff;
        }

        .empty-packages h3 {
            margin: 10px 0 5px;
            font-size: 13px;
        }

        .empty-packages p {
            margin: 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .summary-card {
            padding: 22px;
            background:
                radial-gradient(ellipse at 100% 0%, rgba(57, 132, 255, .11), transparent 48%),
                rgba(17, 30, 51, .84);
        }

        .summary-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 19px;
        }

        .summary-heading h2 {
            margin: 0;
            font-size: 16px;
        }

        .summary-heading p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .summary-symbol {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 37px;
            height: 37px;
            border: 1px solid rgba(103, 170, 255, .15);
            border-radius: 12px;
            color: #8fc0ff;
            background: rgba(57, 132, 255, .12);
        }

        .summary-symbol svg {
            width: 18px;
            height: 18px;
        }

        .summary-game {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid rgba(160, 188, 232, .10);
            border-radius: 14px;
            background: rgba(8, 17, 31, .58);
        }

        .summary-game-image {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            overflow: hidden;
            border: 1px solid rgba(115, 174, 255, .18);
            border-radius: 12px;
            color: #8bc0ff;
            background: linear-gradient(145deg, #243d64, #101d34);
        }

        .summary-game-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .summary-game-image svg {
            width: 25px;
            height: 25px;
        }

        .summary-game-info {
            min-width: 0;
        }

        .summary-game-info strong {
            display: block;
            color: #eef4ff;
            font-size: 12px;
            font-weight: 850;
            overflow-wrap: anywhere;
        }

        .summary-game-info span {
            display: block;
            margin-top: 4px;
            color: #91a6c4;
            font-size: 10px;
        }

        .summary-lines {
            display: grid;
            gap: 15px;
            margin-top: 21px;
        }

        .summary-line {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            font-size: 10px;
        }

        .summary-line > span:first-child {
            flex-shrink: 0;
            color: #91a6c4;
        }

        .summary-line strong {
            max-width: 65%;
            color: #e4edfc;
            font-size: 10px;
            font-weight: 750;
            line-height: 1.7;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .summary-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 22px;
            padding: 17px 0 0;
            border-top: 1px dashed rgba(160, 188, 232, .18);
        }

        .summary-total span {
            color: #b7c9e1;
            font-size: 11px;
            font-weight: 750;
        }

        .summary-total strong {
            color: #9cc8ff;
            font-size: clamp(18px, 2.1vw, 24px);
            font-weight: 900;
            letter-spacing: -.7px;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .submit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 47px;
            margin-top: 20px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 12px;
            color: white;
            background: linear-gradient(100deg, #2868e1, #438fff);
            box-shadow: 0 8px 22px rgba(45, 112, 233, .17);
            font-size: 11px;
            font-weight: 850;
            transition: .2s ease;
        }

        .submit-button:hover:not(:disabled) {
            background: #5596ff;
            transform: translateY(-2px);
        }

        .submit-button:disabled {
            opacity: .45;
            cursor: not-allowed;
            box-shadow: none;
        }

        .submit-button svg {
            width: 16px;
            height: 16px;
        }

        .secure-note {
            display: flex;
            justify-content: center;
            gap: 7px;
            margin-top: 12px;
            color: #8298b8;
            font-size: 9px;
            line-height: 1.8;
            text-align: center;
        }

        .secure-note svg {
            flex-shrink: 0;
            width: 14px;
            height: 14px;
            color: #70e0ae;
        }

        .summary-warning {
            margin-top: 16px;
            padding: 12px;
            border: 1px solid rgba(160, 188, 232, .09);
            border-radius: 12px;
            color: #899dbb;
            background: rgba(8, 17, 31, .44);
            font-size: 9px;
            line-height: 1.9;
        }

        .summary-warning strong {
            color: #d7e4f7;
        }

        .benefit-card {
            padding: 20px;
        }

        .benefit-heading {
            margin: 0 0 17px;
            font-size: 13px;
            font-weight: 850;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .benefit-item + .benefit-item {
            margin-top: 16px;
        }

        .benefit-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            border: 1px solid rgba(105, 169, 255, .13);
            border-radius: 10px;
            color: #83bcff;
            background: rgba(57, 132, 255, .11);
        }

        .benefit-icon svg {
            width: 16px;
            height: 16px;
        }

        .benefit-item strong {
            display: block;
            color: #dce7f7;
            font-size: 10px;
            font-weight: 800;
        }

        .benefit-item p {
            margin: 5px 0 0;
            color: #879dbb;
            font-size: 10px;
            line-height: 1.8;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        @media (max-width: 1000px) {
            .content-layout {
                grid-template-columns: minmax(0, 1fr) minmax(270px, .8fr);
                gap: 14px;
            }

            .hero-icon {
                margin-right: 8px;
            }

            .main-column {
                padding-right: 15px;
                padding-left: 15px;
            }

            .top-nav {
                gap: 15px;
            }

            .card-body,
            .summary-card {
                padding: 18px;
            }

            .package-grid {
                gap: 9px;
            }

            .package-option {
                padding: 13px;
            }
        }

        @media (max-width: 800px) {
            .page-shell {
                width: calc(100% - 18px);
                margin: 9px auto;
                padding: 8px;
                border-radius: 23px;
            }

            .main-column {
                padding: 7px 9px 18px;
            }

            .topbar {
                gap: 10px;
                min-height: 57px;
            }

            .brand {
                gap: 8px;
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
                min-height: 36px;
                padding: 0 10px;
                font-size: 10px;
            }

            .hero {
                margin-top: 14px;
                padding: 24px 20px;
                border-radius: 19px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .hero p {
                font-size: 11px;
            }

            .hero-icon {
                width: 70px;
                height: 70px;
                margin: 0;
                border-radius: 17px;
            }

            .hero-icon svg {
                width: 32px;
                height: 32px;
            }

            .content-layout {
                grid-template-columns: 1fr;
                gap: 15px;
                margin-top: 17px;
            }

            .right-column {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
            }

            .summary-card {
                grid-row: span 2;
            }

            .footer {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 30px;
            }

            .footer-links {
                gap: 13px;
            }
        }

        @media (max-width: 560px) {
            .page-shell {
                width: 100%;
                margin: 0;
                padding: 7px;
                border: 0;
                border-radius: 0;
            }

            .main-column {
                padding: 5px 7px 17px;
            }

            .brand {
                font-size: 16px;
            }

            .brand-mark {
                width: 32px;
                height: 32px;
            }

            .hero {
                gap: 12px;
                padding: 21px 15px;
            }

            .hero h1 {
                font-size: 25px;
                letter-spacing: -.9px;
            }

            .hero p {
                font-size: 10px;
            }

            .hero-icon {
                width: 48px;
                height: 48px;
                border-radius: 13px;
            }

            .hero-icon svg {
                width: 24px;
                height: 24px;
            }

            .eyebrow {
                font-size: 8px;
            }

            .right-column {
                grid-template-columns: 1fr;
            }

            .summary-card {
                grid-row: auto;
            }

            .card-body,
            .summary-card,
            .benefit-card {
                padding: 17px;
            }

            .card-heading {
                padding: 17px;
            }

            .package-grid {
                gap: 8px;
            }

            .package-option {
                padding: 12px 10px;
            }

            .package-name {
                font-size: 11px;
            }

            .package-price {
                font-size: 12px;
            }

            .summary-total strong {
                font-size: 20px;
            }
        }

        @media (max-width: 360px) {
            .package-grid {
                grid-template-columns: 1fr;
            }

            .hero-icon {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>
<body>
    <div class="page-shell">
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
                    <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
                </nav>

                <a href="{{ route('home') }}" class="nav-button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>
                    Kembali
                </a>
            </header>

            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <a href="{{ route('home') }}#games">Katalog Game</a>
                <span>/</span>
                <strong>Top Up {{ $game->name }}</strong>
            </div>

            <section class="hero">
                <div class="hero-copy">
                    <div class="eyebrow">
                        <span></span>
                        Game top up center
                    </div>

                    <h1>Top Up <span>{{ $game->name }}.</span></h1>

                    <p>
                        Pilih paket yang kamu inginkan dan masukkan informasi akun game dengan benar.
                        Periksa ringkasan pesanan sebelum melanjutkan.
                    </p>
                </div>

                <div class="hero-icon">
                    @if ($gameImage)
                        <img src="{{ $gameImage }}" alt="{{ $game->name }}">
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 11h4m-2-2v4"></path>
                            <path d="M15 10h.01M18 13h.01"></path>
                            <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                        </svg>
                    @endif
                </div>
            </section>

            <form action="{{ route('topup.store', ['game' => $game->slug]) }}" method="POST" id="topupForm">
                @csrf

                <div class="content-layout">
                    <div class="left-column">
                        @if ($errors->any())
                            <div class="validation-alert">
                                <span>⚠</span>
                                <div>
                                    <strong>Periksa kembali data yang kamu masukkan.</strong>
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <section class="card">
                            <div class="card-heading">
                                <span class="section-kicker">Step 01 · Account details</span>
                                <h2>Masukkan Data Akun</h2>
                                <p>Pastikan informasi akun sesuai dengan game tujuan top up.</p>
                            </div>

                            <div class="card-body">
                                <div class="field-group">
                                    <label for="game_user_id" class="field-label">
                                        <span>ID Pengguna Game <span class="required-mark">*</span></span>
                                        <span class="optional-label">Wajib diisi</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="game_user_id"
                                        id="game_user_id"
                                        class="field-input"
                                        value="{{ old('game_user_id') }}"
                                        placeholder="Masukkan ID pengguna game"
                                        maxlength="100"
                                        autocomplete="off"
                                        required
                                    >

                                    <p class="field-help">Periksa kembali ID pengguna sebelum membuat pesanan agar tidak salah tujuan.</p>

                                    @error('game_user_id')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field-group">
                                    <label for="game_server_id" class="field-label">
                                        <span>ID Server / Zone</span>
                                        <span class="optional-label">Opsional</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="game_server_id"
                                        id="game_server_id"
                                        class="field-input"
                                        value="{{ old('game_server_id') }}"
                                        placeholder="Masukkan ID server jika diperlukan"
                                        maxlength="100"
                                        autocomplete="off"
                                    >

                                    <p class="field-help">Isi jika game menggunakan ID server atau zone. Jika tidak diperlukan, biarkan kosong.</p>

                                    @error('game_server_id')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        <section class="card">
                            <div class="card-heading">
                                <span class="section-kicker">Step 02 · Select package</span>
                                <h2>Pilih Paket Top Up</h2>
                                <p>Pilih nominal yang sesuai dengan kebutuhanmu.</p>
                            </div>

                            <div class="card-body">
                                @error('topup_package_id')
                                    <div class="field-error" style="margin: 0 0 14px;">{{ $message }}</div>
                                @enderror

                                @if ($packages->isNotEmpty())
                                    <div class="package-grid">
                                        @foreach ($packages as $package)
                                            @php($isOutOfStock = $package->stock < 1)
                                            <label class="package-option {{ $isOutOfStock ? 'sold-out' : '' }} {{ (string) $selectedPackageId === (string) $package->id ? 'selected' : '' }}">
                                                <input
                                                    type="radio"
                                                    name="topup_package_id"
                                                    value="{{ $package->id }}"
                                                    data-name="{{ $package->name }}"
                                                    data-quantity="{{ $package->quantity }}"
                                                    data-price="{{ $package->price }}"
                                                    {{ (string) $selectedPackageId === (string) $package->id ? 'checked' : '' }}
                                                    {{ $isOutOfStock ? 'disabled' : '' }}
                                                    required
                                                >

                                                <div class="package-top">
                                                    <span class="package-icon">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"></path>
                                                            <path d="m4.5 7.8 7.5 4.4 7.5-4.4M12 21v-8.8"></path>
                                                        </svg>
                                                    </span>
                                                    <span class="package-check">✓</span>
                                                </div>

                                                <span class="package-name">{{ $package->name }}</span>
                                                <span class="package-quantity">Nominal: {{ number_format((float) $package->quantity, 0, ',', '.') }} unit</span>
                                                <span class="package-quantity">Jumlah pembelian: 1 unit</span>
                                                <span class="package-quantity">{{ $isOutOfStock ? 'Stok habis' : 'Stok tersedia: ' . number_format((float) $package->stock, 0, ',', '.') . ' unit' }}</span>
                                                <span class="package-price">Rp{{ number_format((float) $package->price, 0, ',', '.') }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="package-note">
                                        <span>ⓘ</span>
                                        <div>Setiap pesanan memakai 1 unit stok. Stok berkurang saat pesanan dibuat dan dikembalikan jika pembayaran gagal atau kedaluwarsa.</div>
                                    </div>
                                @else
                                    <div class="empty-packages">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"></path>
                                            <path d="m4.5 7.8 7.5 4.4 7.5-4.4M12 21v-8.8"></path>
                                        </svg>
                                        <h3>Paket Belum Tersedia</h3>
                                        <p>Belum ada paket aktif untuk game ini. Silakan cek kembali nanti.</p>
                                    </div>
                                @endif
                            </div>
                        </section>
                    </div>

                    <aside class="right-column">
                        <section class="card summary-card">
                            <div class="summary-heading">
                                <div>
                                    <span class="section-kicker">Order summary</span>
                                    <h2>Ringkasan Pesanan</h2>
                                    <p>Periksa detail pesanan sebelum dibuat.</p>
                                </div>
                                <span class="summary-symbol">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 3h12a2 2 0 0 1 2 2v16l-8-4-8 4V5a2 2 0 0 1 2-2Z"></path>
                                    </svg>
                                </span>
                            </div>

                            <div class="summary-game">
                                <div class="summary-game-image">
                                    @if ($gameImage)
                                        <img src="{{ $gameImage }}" alt="{{ $game->name }}">
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M6 11h4m-2-2v4"></path>
                                            <path d="M15 10h.01M18 13h.01"></path>
                                            <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div class="summary-game-info">
                                    <strong>{{ $game->name }}</strong>
                                    <span>Game pilihan</span>
                                </div>
                            </div>

                            <div class="summary-lines">
                                <div class="summary-line">
                                    <span>Game</span>
                                    <strong>{{ $game->name }}</strong>
                                </div>
                                <div class="summary-line">
                                    <span>ID Pengguna</span>
                                    <strong id="summaryUserId">{{ old('game_user_id') ?: 'Belum diisi' }}</strong>
                                </div>
                                <div class="summary-line">
                                    <span>ID Server</span>
                                    <strong id="summaryServerId">{{ old('game_server_id') ?: '—' }}</strong>
                                </div>
                                <div class="summary-line">
                                    <span>Paket</span>
                                    <strong id="summaryPackageName">{{ $selectedPackage?->name ?? 'Belum dipilih' }}</strong>
                                </div>
                                <div class="summary-line">
                                    <span>Jumlah pembelian</span>
                                    <strong>1 unit</strong>
                                </div>
                                <div class="summary-line">
                                    <span>Nominal</span>
                                    <strong id="summaryQuantity">{{ $selectedPackage ? number_format((float) $selectedPackage->quantity, 0, ',', '.') . ' unit' : '—' }}</strong>
                                </div>
                            </div>

                            <div class="summary-total">
                                <span>Total Harga</span>
                                <strong id="summaryPrice">Rp{{ number_format((float) ($selectedPackage?->price ?? 0), 0, ',', '.') }}</strong>
                            </div>

                            <button type="submit" class="submit-button" id="submitButton" {{ $availablePackages->isEmpty() ? 'disabled' : '' }}>
                                Buat Pesanan
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                                </svg>
                            </button>

                            <div class="secure-note">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 7 10 17l-5-5"></path>
                                </svg>
                                <span>Periksa kembali data akun dan paket sebelum melanjutkan.</span>
                            </div>

                            <div class="summary-warning">
                                <strong>Informasi:</strong> Pembayaran dilakukan melalui Midtrans setelah pesanan dibuat. Pengiriman item game tetap diproses oleh admin.
                            </div>
                        </section>

                        <section class="card benefit-card">
                            <h3 class="benefit-heading">Informasi Layanan</h3>

                            <div class="benefit-item">
                                <span class="benefit-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 3 4 6v5c0 5 3.4 8.2 8 10 4.6-1.8 8-5 8-10V6l-8-3Z"></path>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>
                                </span>
                                <div>
                                    <strong>Data Pesanan Jelas</strong>
                                    <p>Detail game, paket, dan harga ditampilkan sebelum pesanan dibuat.</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <span class="benefit-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 12h16M12 4l8 8-8 8"></path>
                                    </svg>
                                </span>
                                <div>
                                    <strong>Alur Praktis</strong>
                                    <p>Masukkan ID akun, pilih nominal, lalu buat pesanan melalui satu halaman.</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <span class="benefit-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 8v4l3 2"></path>
                                    </svg>
                                </span>
                                <div>
                                    <strong>Periksa Sebelum Memesan</strong>
                                    <p>Pastikan ID pengguna dan server sesuai dengan akun game tujuan.</p>
                                </div>
                            </div>
                        </section>
                    </aside>
                </div>
            </form>

            <footer class="footer">
                <div class="footer-brand">
                    <strong>TopUpZone</strong><br>
                    Top up game favoritmu dengan mudah.
                </div>

                <div class="footer-links">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('home') }}#games">Katalog Game</a>
                    <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
                </div>
            </footer>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const packageInputs = document.querySelectorAll('input[name="topup_package_id"]');
            const packageCards = document.querySelectorAll('.package-option');
            const userIdInput = document.getElementById('game_user_id');
            const serverIdInput = document.getElementById('game_server_id');
            const summaryUserId = document.getElementById('summaryUserId');
            const summaryServerId = document.getElementById('summaryServerId');
            const summaryPackageName = document.getElementById('summaryPackageName');
            const summaryQuantity = document.getElementById('summaryQuantity');
            const summaryPrice = document.getElementById('summaryPrice');
            const submitButton = document.getElementById('submitButton');
            const topupForm = document.getElementById('topupForm');

            const rupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            });

            function updateSummary() {
                const selected = document.querySelector('input[name="topup_package_id"]:checked');

                packageCards.forEach(function (card) {
                    const input = card.querySelector('input[name="topup_package_id"]');
                    card.classList.toggle('selected', Boolean(input && input.checked));
                });

                summaryUserId.textContent = userIdInput.value.trim() || 'Belum diisi';
                summaryServerId.textContent = serverIdInput.value.trim() || '—';

                if (selected) {
                    summaryPackageName.textContent = selected.dataset.name;
                    summaryQuantity.textContent = Number(selected.dataset.quantity).toLocaleString('id-ID') + ' unit';
                    summaryPrice.textContent = rupiah.format(Number(selected.dataset.price));
                } else {
                    summaryPackageName.textContent = 'Belum dipilih';
                    summaryQuantity.textContent = '—';
                    summaryPrice.textContent = rupiah.format(0);
                }

                submitButton.disabled = !selected;
            }

            packageInputs.forEach(function (input) {
                input.addEventListener('change', updateSummary);
            });

            userIdInput.addEventListener('input', updateSummary);
            serverIdInput.addEventListener('input', updateSummary);

            topupForm.addEventListener('submit', function (event) {
                const selected = document.querySelector('input[name="topup_package_id"]:checked');

                if (!userIdInput.value.trim()) {
                    event.preventDefault();
                    userIdInput.focus();
                    alert('Silakan masukkan ID pengguna game terlebih dahulu.');
                    return;
                }

                if (!selected) {
                    event.preventDefault();
                    alert('Silakan pilih paket top up terlebih dahulu.');
                }
            });

            updateSummary();
        });
    </script>
</body>
</html>
