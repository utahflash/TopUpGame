<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Pesanan — TopUpZone</title>

    @if ($paymentClientKey && $canPay)
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $paymentClientKey }}"></script>
    @endif

    <style>
        :root {
            --bg: #080f1e;
            --panel: #111e32;
            --panel-light: #172740;
            --blue: #3984ff;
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
            border: 1px solid rgba(158, 194, 250, .22);
            border-radius: 30px;
            color: #9bc6ff;
            background: linear-gradient(145deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .025));
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
            transform: rotate(-5deg);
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

        .confirmation-body {
            padding: 25px 23px;
        }

        .confirmation-status {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
        }

        .confirmation-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 51px;
            height: 51px;
            border: 1px solid rgba(112, 224, 174, .19);
            border-radius: 16px;
            color: #70e0ae;
            background: rgba(45, 190, 128, .10);
        }

        .confirmation-icon svg {
            width: 26px;
            height: 26px;
        }

        .confirmation-title {
            margin: 2px 0 7px;
            font-size: 17px;
            font-weight: 850;
        }

        .confirmation-description {
            margin: 0;
            color: #96a8c4;
            font-size: 11px;
            line-height: 1.8;
        }

        .code-box {
            padding: 17px;
            border: 1px solid rgba(93, 157, 255, .24);
            border-radius: 15px;
            background:
                radial-gradient(ellipse at 100% 0%, rgba(57, 132, 255, .13), transparent 55%),
                #0b1525;
        }

        .code-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }

        .code-label {
            color: #93a9c9;
            font-size: 10px;
            font-weight: 750;
        }

        .copy-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 9px;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: #a9ceff;
            background: rgba(255, 255, 255, .025);
            font-size: 9px;
            font-weight: 800;
        }

        .copy-button:hover {
            color: white;
            background: rgba(57, 132, 255, .12);
        }

        .copy-button svg {
            width: 14px;
            height: 14px;
        }

        .order-code {
            display: block;
            overflow-wrap: anywhere;
            color: #a6ceff;
            font-size: clamp(17px, 2vw, 25px);
            font-weight: 900;
            letter-spacing: .5px;
        }

        .order-date {
            margin-top: 9px;
            color: #7f94b3;
            font-size: 10px;
        }

        .details-list {
            display: grid;
            margin-top: 24px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(160, 188, 232, .09);
        }

        .detail-row:first-child {
            padding-top: 0;
        }

        .detail-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .detail-label {
            flex-shrink: 0;
            color: #8fa5c3;
            font-size: 11px;
        }

        .detail-value {
            max-width: 65%;
            color: #e4edfc;
            font-size: 11px;
            font-weight: 750;
            line-height: 1.7;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 23px;
            padding: 20px;
            border: 1px solid rgba(93, 157, 255, .18);
            border-radius: 15px;
            background: rgba(57, 132, 255, .07);
        }

        .total-row span {
            color: #b7c9e1;
            font-size: 11px;
            font-weight: 700;
        }

        .total-row strong {
            color: #9cc8ff;
            font-size: clamp(19px, 2.4vw, 26px);
            font-weight: 900;
            letter-spacing: -.7px;
            overflow-wrap: anywhere;
            text-align: right;
        }

        .status-card {
            padding: 22px;
            background:
                radial-gradient(ellipse at 100% 0%, rgba(57, 132, 255, .11), transparent 48%),
                rgba(17, 30, 51, .84);
        }

        .payment-panel {
            margin-bottom: 22px;
            padding: 16px;
            border: 1px solid rgba(103, 170, 255, .18);
            border-radius: 14px;
            background: rgba(57, 132, 255, .07);
        }

        .payment-panel h3 {
            margin: 0;
            font-size: 13px;
        }

        .payment-panel p {
            margin: 8px 0 0;
            color: #a7bad5;
            font-size: 10px;
            line-height: 1.8;
        }

        .payment-panel .payment-error {
            color: #ffabb4;
        }

        .payment-button {
            width: 100%;
            border: 0;
            margin-top: 13px;
        }

        .status-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .status-heading h2 {
            margin: 0;
            font-size: 16px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 10px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 850;
            white-space: nowrap;
        }

        .status-badge::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status-pending {
            color: #ffc968;
            border-color: rgba(255, 201, 104, .18);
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
            border-color: rgba(112, 224, 174, .18);
            background: rgba(45, 190, 128, .09);
        }

        .status-cancelled,
        .status-failed,
        .status-rejected {
            color: #ff929f;
            border-color: rgba(255, 146, 159, .18);
            background: rgba(255, 100, 122, .08);
        }

        .status-other {
            color: #b8c8e2;
            border-color: rgba(184, 200, 226, .15);
            background: rgba(184, 200, 226, .07);
        }

        .status-message {
            color: #9aafca;
            font-size: 11px;
            line-height: 1.9;
        }

        .status-timeline {
            display: grid;
            gap: 0;
            margin-top: 22px;
        }

        .timeline-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 20px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item:not(:last-child)::after {
            position: absolute;
            top: 26px;
            bottom: 1px;
            left: 12px;
            width: 1px;
            background: rgba(147, 169, 201, .20);
            content: "";
        }

        .timeline-icon {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 25px;
            height: 25px;
            border: 1px solid rgba(120, 155, 202, .19);
            border-radius: 50%;
            color: #8fa6c9;
            background: #14233a;
        }

        .timeline-icon svg {
            width: 13px;
            height: 13px;
        }

        .timeline-item.current .timeline-icon,
        .timeline-item.done .timeline-icon {
            color: #8bc1ff;
            border-color: rgba(88, 157, 255, .32);
            background: rgba(57, 132, 255, .15);
        }

        .timeline-title {
            display: block;
            padding-top: 4px;
            color: #dce7f7;
            font-size: 11px;
            font-weight: 800;
        }

        .timeline-description {
            display: block;
            margin-top: 6px;
            color: #8298b8;
            font-size: 10px;
            line-height: 1.8;
        }

        .help-card {
            padding: 21px;
        }

        .help-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 850;
        }

        .help-icon {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border: 1px solid rgba(105, 169, 255, .15);
            border-radius: 11px;
            color: #83bcff;
            background: rgba(57, 132, 255, .12);
        }

        .help-icon svg {
            width: 18px;
            height: 18px;
        }

        .help-card p {
            margin: 0;
            color: #93a6c3;
            font-size: 10px;
            line-height: 1.9;
        }

        .actions {
            display: grid;
            gap: 10px;
            margin-top: 20px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 45px;
            padding: 0 15px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 800;
            transition: .2s ease;
        }

        .action-button svg {
            width: 16px;
            height: 16px;
        }

        .action-primary {
            color: white;
            background: linear-gradient(100deg, #2868e1, #438fff);
            box-shadow: 0 8px 22px rgba(45, 112, 233, .17);
        }

        .action-primary:hover {
            background: #5596ff;
            transform: translateY(-2px);
        }

        .action-secondary {
            border-color: var(--border);
            color: #bdd0e9;
            background: rgba(255, 255, 255, .025);
        }

        .action-secondary:hover {
            color: white;
            background: var(--panel-light);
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

        @media print {
            body {
                color: #111827;
                background: white;
            }

            .page-shell {
                width: 100%;
                margin: 0;
                padding: 0;
                border: 0;
                border-radius: 0;
                background: white;
                box-shadow: none;
            }

            .main-column {
                padding: 0;
            }

            .topbar,
            .breadcrumb,
            .hero,
            .right-column,
            .actions,
            .footer {
                display: none !important;
            }

            .content-layout {
                display: block;
                margin: 0;
            }

            .card {
                color: #111827;
                border-color: #d1d5db;
                background: white;
            }

            .card-heading,
            .code-box,
            .total-row {
                color: #111827;
                background: white;
            }

            .detail-label,
            .detail-value,
            .order-code,
            .total-row strong,
            .confirmation-title,
            .confirmation-description {
                color: #111827;
            }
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
                width: 59px;
                height: 59px;
                margin: 0;
                border-radius: 16px;
            }

            .hero-icon svg {
                width: 29px;
                height: 29px;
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

            .footer {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 30px;
            }

            .footer-links {
                gap: 13px;
            }
        }

        @media (max-width: 500px) {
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
                width: 44px;
                height: 44px;
                border-radius: 12px;
            }

            .hero-icon svg {
                width: 22px;
                height: 22px;
            }

            .eyebrow {
                font-size: 8px;
            }

            .right-column {
                grid-template-columns: 1fr;
            }

            .confirmation-body,
            .status-card,
            .help-card {
                padding: 17px;
            }

            .card-heading {
                padding: 17px;
            }

            .detail-row {
                gap: 12px;
            }

            .detail-label,
            .detail-value {
                font-size: 10px;
            }

            .total-row {
                padding: 15px;
            }

            .total-row strong {
                font-size: 20px;
            }

            .status-heading {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .code-box {
                padding: 13px;
            }

            .order-code {
                font-size: 17px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>

<body>
    @php
    $orderStatus = strtolower((string) $order->status);

    $statusLabels = [
    'pending' => 'Menunggu',
    'processing' => 'Diproses',
    'completed' => 'Selesai',
    'success' => 'Sukses',
    'cancelled' => 'Dibatalkan',
    'failed' => 'Gagal',
    'rejected' => 'Ditolak',
    ];

    $statusLabel = $statusLabels[$orderStatus] ?? ucfirst(str_replace('_', ' ', $orderStatus));

    $statusClasses = [
    'pending' => 'status-pending',
    'processing' => 'status-processing',
    'completed' => 'status-completed',
    'success' => 'status-success',
    'cancelled' => 'status-cancelled',
    'failed' => 'status-failed',
    'rejected' => 'status-rejected',
    ];

    $statusClass = $statusClasses[$orderStatus] ?? 'status-other';

    $statusMessages = [
    'pending' => 'Pesanan sudah tercatat dan saat ini menunggu proses selanjutnya.',
    'processing' => 'Pesanan sedang diproses. Periksa kembali informasi pesanan secara berkala.',
    'completed' => 'Pesanan telah ditandai selesai oleh sistem.',
    'success' => 'Pesanan telah ditandai sukses oleh sistem.',
    'cancelled' => 'Pesanan ini telah ditandai dibatalkan.',
    'failed' => 'Pesanan ini ditandai gagal. Periksa informasi lebih lanjut jika diperlukan.',
    'rejected' => 'Pesanan ini telah ditolak.',
    ];

    $statusMessage = $statusMessages[$orderStatus] ?? 'Status pesanan saat ini: ' . $statusLabel . '.';

    $paymentStatusLabels = [
    'unpaid' => 'Belum dibayar',
    'pending' => 'Menunggu pembayaran',
    'paid' => 'Berhasil dibayar',
    'failed' => 'Pembayaran gagal',
    'cancelled' => 'Pembayaran dibatalkan',
    'refunded' => 'Dana dikembalikan',
    'partially_refunded' => 'Pengembalian sebagian',
    'untracked' => 'Pembayaran tidak tersedia untuk pesanan lama',
    ];
    $paymentStatusLabel = $paymentStatusLabels[$order->payment_status] ?? ucfirst($order->payment_status);

    $gameImage = null;

    if ($order->game) {
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $extension) {
    if (file_exists(public_path('images/games/' . $order->game->slug . '.' . $extension))) {
    $gameImage = asset('images/games/' . $order->game->slug . '.' . $extension);
    break;
    }
    }
    }
    @endphp

    <div class="page-shell order-receipt-page">
        <main class="main-column">
            <div class="print-header" aria-hidden="true">
                <div class="print-brand">
                    <strong>TopUpZone</strong>
                    <span>Bukti Transaksi Top Up Game</span>
                </div>
                <div class="print-meta">
                    <span>No. Pesanan: <strong>{{ $order->order_code }}</strong></span>
                    <span>Tanggal: {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}</span>
                </div>
            </div>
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

                <button type="button" class="nav-button" id="printButton">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9V3h12v6"></path>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <path d="M6 14h12v7H6z"></path>
                    </svg>
                    Cetak
                </button>
            </header>

            <div class="breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <strong>Detail Pesanan</strong>
            </div>

            <section class="hero">
                <div class="hero-copy">
                    <div class="eyebrow">
                        <span></span>
                        Order confirmation
                    </div>

                    <h1>Detail <span>Pesanan.</span></h1>

                    <p>
                        Informasi pesanan top up kamu tersimpan di sini.
                        Simpan kode pesanan untuk memudahkan pengecekan kembali.
                    </p>
                </div>

                <div class="hero-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                        <path d="M9 8h6M9 12h6M9 16h4"></path>
                        <path d="m15 16 1.5 1.5L20 14"></path>
                    </svg>
                </div>
            </section>

            <div class="content-layout">
                <div class="left-column">
                    <section class="card receipt-card">
                        <div class="card-heading">
                            <span class="section-kicker">Order receipt</span>
                            <h2>Ringkasan Pesanan</h2>
                            <p>Periksa kembali detail game, paket, dan total harga pesananmu.</p>
                        </div>

                        <div class="confirmation-body">
                            <div class="confirmation-status">
                                <div class="confirmation-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 7 10 17l-5-5"></path>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="confirmation-title">Pesanan berhasil dibuat!</h2>
                                    <p class="confirmation-description" data-payment-confirmation-message>
                                        @if ($order->payment_status === 'untracked')
                                        Pesanan ini dibuat sebelum pembayaran online tersedia. Status pesanan tetap dapat dilihat di halaman ini.
                                        @elseif ($order->payment_status === 'paid')
                                        Pembayaran telah diterima. Admin akan melanjutkan proses top up pesananmu.
                                        @else
                                        Data pesananmu telah dicatat. Selesaikan pembayaran melalui Midtrans untuk melanjutkan proses top up.
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="code-box">
                                <div class="code-top">
                                    <span class="code-label">Kode Pesanan</span>

                                    <button type="button" class="copy-button" id="copyButton" data-code="{{ $order->order_code }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="8" y="8" width="13" height="13" rx="2"></rect>
                                            <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"></path>
                                        </svg>
                                        <span id="copyLabel">Salin Kode</span>
                                    </button>
                                </div>

                                <strong class="order-code">{{ $order->order_code }}</strong>

                                <div class="order-date">
                                    Dibuat pada {{ $order->created_at?->format('d M Y, H:i') ?? '-' }}
                                </div>
                            </div>

                            <div class="details-list">
                                <div class="detail-row">
                                    <span class="detail-label">Game</span>
                                    <span class="detail-value">{{ $order->game?->name ?? 'Game' }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="detail-label">Nama Paket</span>
                                    <span class="detail-value">{{ $order->package_name }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="detail-label">Nominal</span>
                                    <span class="detail-value">{{ number_format((float) $order->quantity, 0, ',', '.') }} unit</span>
                                </div>

                                <div class="detail-row">
                                    <span class="detail-label">ID Game</span>
                                    <span class="detail-value">{{ $order->game_user_id }}</span>
                                </div>

                                @if ($order->game_server_id)
                                <div class="detail-row">
                                    <span class="detail-label">Server</span>
                                    <span class="detail-value">{{ $order->game_server_id }}</span>
                                </div>
                                @endif

                                <div class="detail-row">
                                    <span class="detail-label">Status Pesanan</span>
                                    <span class="detail-value">
                                        <span class="status-badge {{ $statusClass }}" data-order-status-badge aria-live="polite">{{ $statusLabel }}</span>
                                    </span>
                                </div>

                                <div class="detail-row">
                                    <span class="detail-label">Status Pembayaran</span>
                                    <span class="detail-value">
                                        <span class="payment-pill payment-pill-{{ $order->payment_status }}" data-payment-status-label aria-live="polite">{{ $paymentStatusLabel }}</span>
                                    </span>
                                </div>
                            </div>

                            <div class="total-row">
                                <span>Total Harga</span>
                                <strong>Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </section>

                    <section class="card selected-game-card">
                        <div class="card-heading">
                            <span class="section-kicker">Game information</span>
                            <h2>Game yang Dipilih</h2>
                        </div>

                        <div class="confirmation-body">
                            <div class="selected-game-row">
                                <div class="selected-game-info">
                                    <div class="selected-game-thumb">
                                        @if ($gameImage)
                                        <img src="{{ $gameImage }}" alt="{{ $order->game?->name ?? 'Game' }}">
                                        @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M6 11h4m-2-2v4"></path>
                                            <path d="M15 10h.01M18 13h.01"></path>
                                            <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                                        </svg>
                                        @endif
                                    </div>

                                    <div class="selected-game-copy">
                                        <span class="section-kicker">Selected game</span>
                                        <h3>{{ $order->game?->name ?? 'Game' }}</h3>
                                        <p class="selected-game-meta">
                                            {{ $order->package_name }} · {{ number_format((float) $order->quantity, 0, ',', '.') }} unit
                                        </p>
                                    </div>
                                </div>

                                @if ($order->game)
                                <div class="actions selected-game-actions">
                                    <a href="{{ route('topup.show', ['game' => $order->game->slug]) }}" class="action-button action-secondary">
                                        Pesan Paket Lain
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14m-7-7 7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </section>
                </div>

                <aside class="right-column">
                    <section class="card status-card">
                        <div class="payment-panel">
                            <h3>Pembayaran Midtrans</h3>
                            <p>Status: <strong data-payment-status-label aria-live="polite">{{ $paymentStatusLabel }}</strong></p>

                            @if (session('payment_error'))
                            <p class="payment-error" role="alert">{{ session('payment_error') }}</p>
                            @endif

                            @if ($canPay && $midtransConfigured)
                            <div id="paymentActions">
                                @if ($order->midtrans_snap_token)
                                <button
                                    type="button"
                                    class="action-button action-primary payment-button"
                                    id="payNowButton"
                                    data-snap-token="{{ $order->midtrans_snap_token }}">
                                    Bayar Sekarang
                                </button>
                                @else
                                <form action="{{ route('topup.payment.start', ['order' => $order->order_code]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="action-button action-primary payment-button">
                                        Lanjutkan Pembayaran
                                    </button>
                                </form>
                                @endif
                            </div>
                            <p>Pembayaran aman diproses melalui halaman Midtrans. Jangan tutup halaman sebelum memilih metode pembayaran.</p>
                            @elseif ($canPay)
                            <p>Pembayaran online belum tersedia. Silakan hubungi admin untuk bantuan.</p>
                            @endif
                        </div>

                        <div class="status-heading">
                            <h2>Status Transaksi</h2>
                            <span class="status-badge {{ $statusClass }}" data-order-status-badge aria-live="polite">{{ $statusLabel }}</span>
                        </div>

                        <p class="status-message" data-order-status-message aria-live="polite">{{ $statusMessage }}</p>

                        <div class="status-timeline">
                            <div class="timeline-item done">
                                <span class="timeline-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 7 10 17l-5-5"></path>
                                    </svg>
                                </span>
                                <div>
                                    <span class="timeline-title">Pesanan dibuat</span>
                                    <span class="timeline-description">Data pesanan sudah tercatat di sistem.</span>
                                </div>
                            </div>

                            <div class="timeline-item {{ in_array($orderStatus, ['processing', 'completed', 'success'], true) ? 'done' : ($orderStatus === 'pending' ? 'current' : '') }}" data-order-processing-timeline>
                                <span class="timeline-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 7v5l3 2"></path>
                                    </svg>
                                </span>
                                <div>
                                    <span class="timeline-title">Proses pesanan</span>
                                    <span class="timeline-description" data-order-processing-message>
                                        {{ $orderStatus === 'pending' ? 'Pesanan menunggu proses selanjutnya.' : (in_array($orderStatus, ['processing', 'completed', 'success'], true) ? 'Pesanan sudah memasuki tahap pemrosesan.' : 'Status mengikuti informasi pesanan saat ini.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="timeline-item {{ in_array($orderStatus, ['completed', 'success'], true) ? 'done' : '' }}" data-order-completion-timeline>
                                <span class="timeline-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m5 12 4 4L19 6"></path>
                                    </svg>
                                </span>
                                <div>
                                    <span class="timeline-title">Pesanan selesai</span>
                                    <span class="timeline-description" data-order-completion-message>
                                        {{ in_array($orderStatus, ['completed', 'success'], true) ? 'Pesanan telah ditandai selesai.' : 'Tahap ini belum ditandai selesai.' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="card help-card">
                        <div class="help-heading">
                            <span class="help-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M9.5 9a2.5 2.5 0 1 1 4.3 1.7c-1.2 1.1-1.8 1.3-1.8 3.3"></path>
                                    <path d="M12 17h.01"></path>
                                </svg>
                            </span>
                            Simpan Informasi Pesanan
                        </div>

                        <p>Simpan kode pesanan ini agar kamu lebih mudah menemukan informasi transaksi saat membutuhkannya.</p>

                        <div class="actions">
                            <button type="button" id="printButtonBottom" class="action-button action-primary">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 9V3h12v6"></path>
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                    <path d="M6 14h12v7H6z"></path>
                                </svg>
                                Cetak Bukti Pesanan
                            </button>

                            <a href="{{ route('customer.history') }}" class="action-button action-secondary">
                                Riwayat Pesanan
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 7v5l3 2"></path>
                                    <circle cx="12" cy="12" r="9"></circle>
                                </svg>
                            </a>

                            <a href="{{ route('home') }}" class="action-button action-secondary">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </section>
                </aside>
            </div>

            <footer class="footer">
                <div class="footer-brand">
                    <strong>TopUpZone</strong><br>
                    Informasi pesanan top up game favoritmu.
                </div>

                <div class="footer-links">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('home') }}#games">Katalog Game</a>
                    <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
                </div>
            </footer>
        </main>
    </div>

    @php
        $orderPageConfig = [
            'openMidtransSnap' => (bool) $openMidtransSnap,
            'paymentConfirmUrl' => route('topup.payment.confirm', ['order' => $order->order_code]),
            'statusUrl' => route('topup.status', ['order' => $order->order_code]),
            'homeUrl' => route('home'),
            'orderStatus' => $order->status,
            'paymentStatus' => $order->payment_status,
        ];
    @endphp
    <script type="application/json" id="orderPageConfig">
        @json($orderPageConfig)
    </script>
    <script>
        const printButtons = [
            document.getElementById('printButton'),
            document.getElementById('printButtonBottom')
        ];

        printButtons.forEach(function(button) {
            if (button) {
                button.addEventListener('click', function() {
                    window.print();
                });
            }
        });

        const copyButton = document.getElementById('copyButton');
        const copyLabel = document.getElementById('copyLabel');

        copyButton.addEventListener('click', async function() {
            const code = copyButton.dataset.code;

            try {
                await navigator.clipboard.writeText(code);
                copyLabel.textContent = 'Tersalin!';
                copyButton.classList.add('copied');
            } catch (error) {
                const temporaryInput = document.createElement('textarea');
                temporaryInput.value = code;
                temporaryInput.style.position = 'fixed';
                temporaryInput.style.opacity = '0';
                document.body.appendChild(temporaryInput);
                temporaryInput.select();

                const copied = document.execCommand('copy');
                temporaryInput.remove();

                copyLabel.textContent = copied ? 'Tersalin!' : 'Salin Manual';
                copyButton.classList.toggle('copied', copied);
            }

            window.setTimeout(function() {
                copyLabel.textContent = 'Salin Kode';
                copyButton.classList.remove('copied');
            }, 2000);
        });

        const pageConfig = JSON.parse(document.getElementById('orderPageConfig').textContent);
        const payNowButton = document.getElementById('payNowButton');
        const openMidtransSnap = pageConfig.openMidtransSnap;
        const paymentConfirmUrl = pageConfig.paymentConfirmUrl;
        const statusUrl = pageConfig.statusUrl;
        const homeUrl = pageConfig.homeUrl;
        const orderStatusLabels = {
            pending: 'Menunggu',
            processing: 'Diproses',
            completed: 'Selesai',
            success: 'Sukses',
            cancelled: 'Dibatalkan',
            failed: 'Gagal',
            rejected: 'Ditolak'
        };
        const paymentStatusLabels = {
            unpaid: 'Belum dibayar',
            pending: 'Menunggu pembayaran',
            paid: 'Berhasil dibayar',
            failed: 'Pembayaran gagal',
            cancelled: 'Pembayaran dibatalkan',
            refunded: 'Dana dikembalikan',
            partially_refunded: 'Pengembalian sebagian',
            untracked: 'Pembayaran tidak tersedia untuk pesanan lama'
        };
        const orderStatusMessages = {
            pending: 'Pesanan sudah tercatat dan saat ini menunggu proses selanjutnya.',
            processing: 'Pesanan sedang diproses. Periksa kembali informasi pesanan secara berkala.',
            completed: 'Pesanan telah ditandai selesai oleh sistem.',
            success: 'Pesanan telah ditandai sukses oleh sistem.',
            cancelled: 'Pesanan ini telah ditandai dibatalkan.',
            failed: 'Pesanan ini ditandai gagal. Periksa informasi lebih lanjut jika diperlukan.',
            rejected: 'Pesanan ini telah ditolak.'
        };
        const terminalPaymentStatuses = ['paid', 'failed', 'cancelled', 'refunded', 'partially_refunded', 'untracked'];
        const orderStatusBadges = Array.from(document.querySelectorAll('[data-order-status-badge]'));
        const paymentStatusLabelsOnPage = Array.from(document.querySelectorAll('[data-payment-status-label]'));
        const statusMessage = document.querySelector('[data-order-status-message]');
        const paymentConfirmationMessage = document.querySelector('[data-payment-confirmation-message]');
        const processingTimeline = document.querySelector('[data-order-processing-timeline]');
        const processingTimelineMessage = document.querySelector('[data-order-processing-message]');
        const completionTimeline = document.querySelector('[data-order-completion-timeline]');
        const completionTimelineMessage = document.querySelector('[data-order-completion-message]');
        const paymentActions = document.getElementById('paymentActions');
        let currentOrderStatus = pageConfig.orderStatus;
        let currentPaymentStatus = pageConfig.paymentStatus;

        const updateOrderStatus = function(status) {
            const label = orderStatusLabels[status] || status.replaceAll('_', ' ');
            const statusClass = ['pending', 'processing', 'completed', 'success', 'cancelled', 'failed', 'rejected'].includes(status) ?
                'status-' + status :
                'status-other';

            orderStatusBadges.forEach(function(badge) {
                badge.textContent = label;
                badge.className = 'status-badge ' + statusClass;
            });

            if (statusMessage) {
                statusMessage.textContent = orderStatusMessages[status] || 'Status pesanan saat ini: ' + label + '.';
            }

            const isProcessing = ['processing', 'completed', 'success'].includes(status);
            const isComplete = ['completed', 'success'].includes(status);

            if (processingTimeline) {
                processingTimeline.classList.toggle('done', isProcessing);
                processingTimeline.classList.toggle('current', status === 'pending');
            }

            if (processingTimelineMessage) {
                processingTimelineMessage.textContent = isProcessing ?
                    'Pesanan sudah memasuki tahap pemrosesan.' :
                    status === 'pending' ?
                    'Pesanan menunggu proses selanjutnya.' :
                    'Status mengikuti informasi pesanan saat ini.';
            }

            if (completionTimeline) {
                completionTimeline.classList.toggle('done', isComplete);
            }

            if (completionTimelineMessage) {
                completionTimelineMessage.textContent = isComplete ?
                    'Pesanan telah ditandai selesai.' :
                    'Tahap ini belum ditandai selesai.';
            }
        };

        const updatePaymentStatus = function(status) {
            const label = paymentStatusLabels[status] || status.replaceAll('_', ' ');

            paymentStatusLabelsOnPage.forEach(function(element) {
                element.textContent = label;
                if (element.classList.contains('payment-pill')) {
                    element.className = 'payment-pill payment-pill-' + status;
                }
            });

            if (paymentConfirmationMessage && terminalPaymentStatuses.includes(status)) {
                paymentConfirmationMessage.textContent = status === 'paid' ?
                    'Pembayaran telah diterima dan status pesanan diperbarui otomatis.' :
                    'Status pembayaran pesananmu: ' + label + '.';
            }

            if (paymentActions && terminalPaymentStatuses.includes(status)) {
                paymentActions.hidden = true;
            }
        };

        const pollOrderStatus = async function() {
            if (terminalPaymentStatuses.includes(currentPaymentStatus)) {
                return;
            }

            try {
                const response = await fetch(statusUrl, {
                    credentials: 'same-origin',
                    cache: 'no-store',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Order status polling failed with HTTP ' + response.status);
                }

                const result = await response.json();

                if (result.status !== currentOrderStatus) {
                    currentOrderStatus = result.status;
                    updateOrderStatus(currentOrderStatus);
                }

                if (result.payment_status !== currentPaymentStatus) {
                    currentPaymentStatus = result.payment_status;
                    updatePaymentStatus(currentPaymentStatus);
                }
            } catch (error) {
                console.warn('Tidak dapat memperbarui status pesanan saat ini.', error);
            }
        };

        if (!terminalPaymentStatuses.includes(currentPaymentStatus)) {
            window.setInterval(function() {
                if (!document.hidden) {
                    pollOrderStatus();
                }
            }, 10000);
        }

        const returnHomeAfterPayment = async function() {
            try {
                const response = await fetch(paymentConfirmUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (!response.ok) {
                    throw new Error('Payment status verification failed.');
                }

                const result = await response.json();
                window.location.assign(result.redirect_url || homeUrl);
            } catch (error) {
                window.location.assign(homeUrl);
            }
        };

        if (payNowButton) {
            const openSnapCheckout = function() {
                if (!window.snap) {
                    window.alert('Halaman pembayaran belum siap. Muat ulang halaman lalu coba kembali.');
                    return;
                }

                window.snap.pay(payNowButton.dataset.snapToken, {
                    onSuccess: function() {
                        returnHomeAfterPayment();
                    },
                    onPending: function() {
                        window.location.reload();
                    },
                    onError: function() {
                        window.alert('Pembayaran belum berhasil diproses. Silakan coba kembali.');
                    }
                });
            };

            payNowButton.addEventListener('click', openSnapCheckout);

            if (openMidtransSnap) {
                openSnapCheckout();
            }
        }
    </script>
</body>

</html>