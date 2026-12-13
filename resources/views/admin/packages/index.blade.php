
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>Paket Top Up — TopUpZone Admin</title>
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

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--text);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(42, 105, 211, .15), transparent 35%),
                radial-gradient(ellipse at 95% 20%, rgba(89, 74, 205, .09), transparent 32%),
                var(--bg);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        input,
        select,
        button {
            font: inherit;
        }

        button,
        select {
            cursor: pointer;
        }

        .page-shell {
            width: min(1800px, calc(100% - 32px));
            margin: 16px auto;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 28px;
            background: linear-gradient(145deg, rgba(17, 30, 51, .97), rgba(10, 19, 34, .98));
            box-shadow: 0 30px 85px rgba(0, 0, 0, .27);
        }

        .app-layout {
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr);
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
            border-color: rgba(84, 153, 255, .19);
            background: rgba(57, 132, 255, .15);
        }

        .side-link.active {
            box-shadow: inset 3px 0 var(--blue);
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
            gap: clamp(15px, 2.5vw, 36px);
        }

        .top-nav a {
            position: relative;
            padding: 11px 0;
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

        .logout-form {
            margin: 0;
        }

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
            transition: .2s ease;
        }

        .logout-button:hover {
            border-color: rgba(255, 129, 145, .25);
            color: #ff9ca8;
            background: rgba(255, 100, 122, .07);
        }

        .logout-button svg {
            width: 15px;
            height: 15px;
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
            margin-top: 24px;
            padding: 36px 39px;
            overflow: hidden;
            border: 1px solid rgba(137, 176, 235, .16);
            border-radius: 25px;
            background:
                radial-gradient(ellipse at 88% 15%, rgba(57, 132, 255, .25), transparent 36%),
                linear-gradient(120deg, #172b49, #111e34 70%);
        }

        .page-intro::after {
            position: absolute;
            top: -115px;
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
            font-size: clamp(30px, 3.4vw, 43px);
            letter-spacing: -1.7px;
        }

        .page-intro h1 span {
            color: #79b8ff;
        }

        .page-intro p {
            max-width: 550px;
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
            width: 122px;
            height: 122px;
            margin-right: 38px;
            border: 1px solid rgba(158, 194, 250, .22);
            border-radius: 30px;
            color: #9bc6ff;
            background: linear-gradient(145deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .025));
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
            transform: rotate(-5deg);
        }

        .intro-icon svg {
            width: 55px;
            height: 55px;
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
            transition: border-color .2s ease, transform .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(92, 158, 255, .24);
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
            margin-bottom: 6px;
            color: #94a8c5;
            font-size: 10px;
        }

        .stat-value {
            display: block;
            font-size: 24px;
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

        .add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 0 16px;
            border: 0;
            border-radius: 12px;
            color: white;
            background: linear-gradient(100deg, #2868e1, #438fff);
            box-shadow: 0 8px 22px rgba(45, 112, 233, .17);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
            transition: .2s ease;
        }

        .add-button:hover {
            background: #5596ff;
            transform: translateY(-2px);
        }

        .add-button svg {
            width: 17px;
            height: 17px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 15px;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: rgba(17, 29, 48, .8);
        }

        .toolbar-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #dfeaff;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .toolbar-label svg {
            width: 18px;
            height: 18px;
            color: #75b3ff;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 9px;
            width: min(100%, 440px);
        }

        .search-box {
            display: flex;
            align-items: center;
            flex: 1;
            gap: 9px;
            height: 42px;
            min-width: 0;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 11px;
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

        .filter-select {
            width: 135px;
            height: 42px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 11px;
            outline: 0;
            color: #d4e1f4;
            background: #0c1729;
            font-size: 10px;
        }

        .table-shell {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 19px;
            background: rgba(16, 28, 47, .82);
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .packages-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
        }

        .packages-table thead {
            background: rgba(28, 47, 75, .66);
        }

        .packages-table th {
            padding: 16px 17px;
            border-bottom: 1px solid var(--border);
            color: #8fa5c5;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .packages-table td {
            padding: 16px 17px;
            border-bottom: 1px solid rgba(160, 188, 232, .08);
            color: #dce7f7;
            font-size: 11px;
            vertical-align: middle;
        }

        .packages-table tbody tr {
            transition: background .2s ease;
        }

        .packages-table tbody tr:hover {
            background: rgba(57, 132, 255, .045);
        }

        .packages-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .package-cell {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 180px;
        }

        .package-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border: 1px solid rgba(115, 174, 255, .16);
            border-radius: 13px;
            color: #8bc0ff;
            background: linear-gradient(145deg, #243d64, #101d34);
        }

        .package-icon svg {
            width: 22px;
            height: 22px;
            stroke: currentColor;
        }

        .package-name {
            display: block;
            max-width: 240px;
            color: #f1f6ff;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .package-id {
            display: block;
            margin-top: 5px;
            color: #7f94b3;
            font-size: 9px;
        }

        .game-name {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #c7d8ee;
            font-size: 11px;
            font-weight: 700;
        }

        .game-dot {
            width: 7px;
            height: 7px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #64aaff;
            box-shadow: 0 0 9px rgba(100, 170, 255, .3);
        }

        .quantity {
            color: #b9cbea;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .price {
            color: #f3f7ff;
            font-size: 13px;
            font-weight: 850;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 9px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 850;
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
            color: #70e0ae;
            border-color: rgba(112, 224, 174, .17);
            background: rgba(45, 190, 128, .09);
        }

        .status-inactive {
            color: #ffbd83;
            border-color: rgba(255, 189, 131, .17);
            background: rgba(255, 163, 74, .08);
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 34px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: #b5c9e7;
            background: #101d31;
            font-size: 10px;
            font-weight: 750;
            transition: .2s ease;
        }

        .action-button:hover {
            border-color: rgba(92, 158, 255, .33);
            color: white;
            background: #1b2d48;
        }

        .action-button svg {
            width: 14px;
            height: 14px;
        }

        .action-button.toggle-on {
            color: #ffbd83;
            border-color: rgba(255, 189, 131, .17);
            background: rgba(255, 163, 74, .06);
        }

        .action-button.toggle-on:hover {
            background: rgba(255, 163, 74, .13);
        }

        .action-button.toggle-off {
            color: #70e0ae;
            border-color: rgba(112, 224, 174, .17);
            background: rgba(45, 190, 128, .06);
        }

        .action-button.toggle-off:hover {
            background: rgba(45, 190, 128, .13);
        }

        .toggle-form {
            margin: 0;
        }

        .empty-state {
            padding: 55px 25px;
            text-align: center;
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

        .empty-state h3 {
            margin: 0 0 9px;
            font-size: 16px;
        }

        .empty-state p {
            max-width: 400px;
            margin: 0 auto 20px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 17px;
            border-top: 1px solid var(--border);
            color: #8fa5c3;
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
            align-items: center;
            justify-content: center;
            min-width: 29px;
            min-height: 29px;
            padding: 4px 8px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: #a8bdd9;
            background: #101d31;
            font-size: 10px;
        }

        .pagination nav span[aria-current] span {
            color: white;
            border-color: rgba(57, 132, 255, .4);
            background: #2868d8;
        }

        .pagination nav a:hover {
            color: white;
            background: #1b2d48;
        }

        .alert {
            margin-top: 18px;
            padding: 13px 16px;
            border: 1px solid rgba(112, 224, 174, .2);
            border-radius: 12px;
            color: #86e8bb;
            background: rgba(45, 190, 128, .08);
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-error {
            color: #ff9ca8;
            border-color: rgba(255, 129, 145, .2);
            background: rgba(255, 100, 122, .07);
        }

        .filter-empty {
            display: none;
            padding: 35px 20px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
            font-size: 11px;
        }

        .filter-empty.visible {
            display: block;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 40px;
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
            .packages-table th,
            .packages-table td {
                padding-right: 21px;
                padding-left: 21px;
            }

            .stat-card {
                padding: 22px;
            }
        }

        @media (max-width: 1150px) {
            .main-column {
                padding-right: 14px;
                padding-left: 14px;
            }

            .top-nav {
                gap: 15px;
            }

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .intro-icon {
                margin-right: 8px;
            }

            .action-group {
                align-items: flex-start;
                flex-direction: column;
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

            .sidebar {
                display: none;
            }

            .main-column {
                padding: 6px 8px 17px;
            }

            .topbar {
                gap: 9px;
                min-height: 55px;
                padding-bottom: 12px;
            }

            .brand {
                gap: 7px;
                font-size: 17px;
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
                padding: 0 9px;
                font-size: 10px;
            }

            .mobile-nav {
                display: flex;
                justify-content: space-around;
                gap: 4px;
                margin-top: 11px;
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

            .mobile-nav a.active,
            .mobile-nav a:hover {
                color: white;
                background: rgba(57, 132, 255, .15);
            }

            .page-intro {
                min-height: 180px;
                margin-top: 13px;
                padding: 23px 19px;
                border-radius: 19px;
            }

            .page-intro h1 {
                font-size: 30px;
                letter-spacing: -1px;
            }

            .page-intro p {
                max-width: 420px;
                font-size: 11px;
            }

            .intro-icon {
                width: 63px;
                height: 63px;
                margin: 0;
                border-radius: 17px;
            }

            .intro-icon svg {
                width: 32px;
                height: 32px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
                margin-top: 12px;
            }

            .stat-card {
                gap: 10px;
                padding: 13px;
                border-radius: 14px;
            }

            .stat-icon {
                width: 36px;
                height: 36px;
                border-radius: 11px;
            }

            .stat-icon svg {
                width: 18px;
                height: 18px;
            }

            .stat-value {
                font-size: 20px;
            }

            .section {
                margin-top: 30px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
            }

            .section-heading h2 {
                font-size: 22px;
            }

            .add-button {
                width: 100%;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .toolbar-right {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                width: 100%;
            }

            .filter-select {
                width: 100%;
            }

            .table-shell {
                border-radius: 14px;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .pagination {
                width: 100%;
                overflow-x: auto;
            }

            .footer {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 32px;
            }

            .footer-links {
                gap: 13px;
            }
        }

        @media (max-width: 400px) {
            .page-intro {
                padding: 20px 14px;
            }

            .page-intro h1 {
                font-size: 26px;
            }

            .intro-icon {
                width: 48px;
                height: 48px;
                border-radius: 14px;
            }

            .intro-icon svg {
                width: 25px;
                height: 25px;
            }

            .eyebrow {
                font-size: 8px;
            }

            .stat-card {
                padding: 10px;
            }

            .stat-label {
                font-size: 9px;
            }

            .stat-value {
                font-size: 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>
<body>
    @php
        $packageList = $packages;
        $packageCollection = method_exists($packageList, 'getCollection')
            ? $packageList->getCollection()
            : collect($packageList);

        $totalPackages = method_exists($packageList, 'total')
            ? $packageList->total()
            : $packageCollection->count();

        $activePackages = $packageCollection->where('is_active', true)->count();
        $inactivePackages = $packageCollection->where('is_active', false)->count();
        $totalGames = $packageCollection
            ->pluck('game_id')
            ->filter()
            ->unique()
            ->count();
    @endphp

    <div class="page-shell admin-panel">
        <div class="app-layout">
            <aside class="sidebar">
                <a href="{{ route('admin.orders.index') }}" class="sidebar-logo" aria-label="TopUpZone Admin">TZ</a>

                <a href="{{ route('admin.orders.index') }}" class="side-link" aria-label="Pesanan" title="Pesanan">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="5" y="3" width="14" height="18" rx="2"></rect>
                        <path d="M9 8h6M9 12h6M9 16h4"></path>
                    </svg>
                </a>

                <a href="{{ route('admin.packages.index') }}" class="side-link active" aria-label="Paket top up" title="Paket top up">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                        <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                    </svg>
                </a>

                <a href="{{ route('admin.games.index') }}" class="side-link" aria-label="Game" title="Game">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                        <path d="M7 10v4m-2-2h4M16 10h.01M19 13h.01"></path>
                    </svg>
                </a>

                <div class="sidebar-bottom">
                    <a href="{{ route('home') }}" class="side-link" aria-label="Lihat website" title="Lihat website">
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

                    <nav class="top-nav" aria-label="Navigasi admin">
                        <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                        <a href="{{ route('admin.packages.index') }}" class="active">Paket Top Up</a>
                        <a href="{{ route('admin.games.index') }}">Game</a>
                        <a href="{{ route('home') }}">Lihat Website</a>
                    </nav>

                    <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5M15 12H3"></path>
                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </header>

                <nav class="mobile-nav" aria-label="Navigasi seluler">
                    <a href="{{ route('admin.orders.index') }}">Pesanan</a>
                    <a href="{{ route('admin.packages.index') }}" class="active">Paket Top Up</a>
                    <a href="{{ route('admin.games.index') }}">Game</a>
                    <a href="{{ route('home') }}">Website</a>
                </nav>

                <section class="page-intro">
                    <div class="intro-copy">
                        <div class="eyebrow"><span></span> Product management</div>
                        <h1>Kelola <span>Paket Top Up.</span></h1>
                        <p>Atur daftar paket, nominal, harga, dan ketersediaan produk untuk setiap game melalui satu halaman administrasi.</p>
                    </div>

                    <div class="intro-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                            <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                        </svg>
                    </div>
                </section>

                @if (session('success'))
                    <div class="alert">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <section class="stats-grid" aria-label="Ringkasan paket">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                                <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="stat-label">Total Paket</span>
                            <strong class="stat-value">{{ $totalPackages }}</strong>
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
                            <span class="stat-label">Paket Aktif</span>
                            <strong class="stat-value">{{ $activePackages }}</strong>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M8 12h8"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="stat-label">Paket Nonaktif</span>
                            <strong class="stat-value">{{ $inactivePackages }}</strong>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <div class="section-heading">
                        <div>
                            <span class="section-kicker">Product catalog</span>
                            <h2>Daftar Paket</h2>
                            <p>Kelola informasi dan status paket top up yang tersedia.</p>
                        </div>

                        <a href="{{ route('admin.packages.create') }}" class="add-button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                            Tambah Paket
                        </a>
                    </div>

                    <div class="toolbar">
                        <div class="toolbar-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                            </svg>
                            Data Paket Top Up
                        </div>

                        <div class="toolbar-right">
                            <label class="search-box">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m16 16 4 4"></path>
                                </svg>
                                <input type="search" id="packageSearch" placeholder="Cari paket atau game..." aria-label="Cari paket">
                            </label>

                            <select id="statusFilter" class="filter-select" aria-label="Filter status paket">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-shell">
                        <div class="table-scroll">
                            <table class="packages-table">
                                <thead>
                                    <tr>
                                        <th>Paket</th>
                                        <th>Game</th>
                                        <th>Nominal</th>
                                        <th>Stok</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody id="packagesTableBody">
                                    @forelse ($packageCollection as $package)
                                        @php
                                            $packageStatus = $package->is_active ? 'active' : 'inactive';
                                            $packageSearchText = strtolower(
                                                ($package->name ?? '') . ' ' .
                                                ($package->game?->name ?? '') . ' ' .
                                                ($package->quantity ?? '')
                                            );
                                        @endphp

                                        <tr
                                            class="package-row"
                                            data-search="{{ $packageSearchText }}"
                                            data-status="{{ $packageStatus }}"
                                        >
                                            <td>
                                                <div class="package-cell">
                                                    <div class="package-icon">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                                                            <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <span class="package-name">{{ $package->name }}</span>
                                                        <span class="package-id">ID Paket: #{{ $package->id }}</span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="game-name">
                                                    <span class="game-dot"></span>
                                                    {{ $package->game?->name ?? 'Game tidak tersedia' }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="quantity">{{ number_format((float) $package->quantity, 0, ',', '.') }} unit</span>
                                            </td>

                                            <td>
                                                <span class="quantity">{{ number_format((float) $package->stock, 0, ',', '.') }} unit</span>
                                            </td>

                                            <td>
                                                <span class="price">Rp{{ number_format((float) $package->price, 0, ',', '.') }}</span>
                                            </td>

                                            <td>
                                                <span class="status {{ $package->is_active ? 'status-active' : 'status-inactive' }}">
                                                    {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </td>

                                            <td>
                                                <div class="action-group">
                                                    <a href="{{ route('admin.packages.edit', ['topupPackage' => $package]) }}" class="action-button" aria-label="Edit {{ $package->name }}">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="m16 4 4 4M4 20l4-.8L19.4 7.8a2 2 0 0 0-3.2-3.2L4.8 16Z"></path>
                                                        </svg>
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('admin.packages.toggle', ['topupPackage' => $package]) }}" method="POST" class="toggle-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button
                                                            type="submit"
                                                            class="action-button {{ $package->is_active ? 'toggle-on' : 'toggle-off' }}"
                                                            aria-label="{{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }} paket {{ $package->name }}"
                                                        >
                                                            @if ($package->is_active)
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                                    <rect x="5" y="5" width="14" height="14" rx="2"></rect>
                                                                    <path d="M9 9l6 6m0-6-6 6"></path>
                                                                </svg>
                                                                Nonaktifkan
                                                            @else
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                                    <circle cx="12" cy="12" r="9"></circle>
                                                                    <path d="M12 8v8m-4-4h8"></path>
                                                                </svg>
                                                                Aktifkan
                                                            @endif
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">
                                                <div class="empty-state">
                                                    <div class="empty-icon">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                                                            <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                                                        </svg>
                                                    </div>
                                                    <h3>Belum ada paket top up</h3>
                                                    <p>Mulai tambahkan paket untuk game yang tersedia di TopUpZone.</p>
                                                    <a href="{{ route('admin.packages.create') }}" class="add-button">
                                                        Tambah Paket Pertama
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="filter-empty" id="filterEmpty">
                            Tidak ada paket yang cocok dengan pencarian atau filter status.
                        </div>

                        <div class="table-footer">
                            <span id="tableCount">
                                Menampilkan {{ $packageCollection->count() }} paket dari {{ $totalPackages }} paket
                            </span>

                            @if (method_exists($packageList, 'links'))
                                <div class="pagination">
                                    {{ $packageList->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                <footer class="footer">
                    <div class="footer-brand">
                        <strong>TopUpZone Admin</strong><br>
                        Panel pengelolaan pesanan, game, dan paket top up.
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
    </div>

    <script>
        const packageSearch = document.getElementById('packageSearch');
        const statusFilter = document.getElementById('statusFilter');
        const packageRows = Array.from(document.querySelectorAll('.package-row'));
        const filterEmpty = document.getElementById('filterEmpty');
        const tableCount = document.getElementById('tableCount');

        function filterPackages() {
            const keyword = packageSearch.value.trim().toLowerCase();
            const selectedStatus = statusFilter.value;
            let visibleCount = 0;

            packageRows.forEach(function (row) {
                const content = row.dataset.search || '';
                const status = row.dataset.status || '';
                const matchesSearch = content.includes(keyword);
                const matchesStatus = selectedStatus === '' || status === selectedStatus;
                const visible = matchesSearch && matchesStatus;

                row.hidden = !visible;

                if (visible) {
                    visibleCount++;
                }
            });

            if (filterEmpty) {
                filterEmpty.classList.toggle('visible', packageRows.length > 0 && visibleCount === 0);
            }

            if (tableCount) {
                tableCount.textContent = 'Menampilkan ' + visibleCount + ' paket pada halaman ini';
            }
        }

        packageSearch.addEventListener('input', filterPackages);
        statusFilter.addEventListener('change', filterPackages);
    </script>
</body>
</html>
