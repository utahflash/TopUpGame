<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080f1e">
    <title>TopUpZone — Top Up Game Favoritmu</title>
    <style>
        :root {
            --bg: #080f1e;
            --panel: #101b2e;
            --panel-light: #16243b;
            --panel-hover: #1b2c46;
            --blue: #3984ff;
            --blue-light: #75b1ff;
            --text: #f5f8ff;
            --muted: #94a5bf;
            --border: rgba(158, 184, 224, .12);
            --radius: 24px;
        }
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 28px;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(42, 105, 211, .18), transparent 35%),
                radial-gradient(ellipse at 95% 30%, rgba(94, 71, 213, .11), transparent 32%),
                var(--bg);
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
        button,
        a,
        input,
        select {
            -webkit-tap-highlight-color: transparent;
        }
        .page-shell {
            width: min(1760px, calc(100% - 36px));
            margin: 18px auto;
            padding: 12px;
            border: 1px solid rgba(160, 190, 237, .13);
            border-radius: 34px;
            background: linear-gradient(145deg, rgba(17, 30, 51, .97), rgba(10, 19, 34, .98));
            box-shadow: 0 35px 100px rgba(0, 0, 0, .30);
            overflow: hidden;
        }
        .app-layout {
            display: grid;
            grid-template-columns: 78px minmax(0, 1fr);
            min-height: calc(100vh - 60px);
        }
        .sidebar {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 13px;
            padding: 19px 10px;
            border-right: 1px solid var(--border);
        }
        .sidebar-logo {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            margin-bottom: 27px;
            border-radius: 16px;
            color: white;
            font-size: 15px;
            font-weight: 900;
            letter-spacing: -1px;
            background: linear-gradient(140deg, #65adff, #2764ed);
            box-shadow: 0 8px 25px rgba(57, 132, 255, .29);
        }
        .side-link {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border: 1px solid transparent;
            border-radius: 15px;
            color: #8497b5;
            transition: .2s ease;
        }
        .side-link:hover,
        .side-link.active {
            color: white;
            background: rgba(57, 132, 255, .15);
            border-color: rgba(84, 153, 255, .19);
        }
        .side-link.active {
            box-shadow: inset 3px 0 #4f95ff;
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
            padding: 10px 23px 25px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 72px;
            padding: 0 2px 17px;
            border-bottom: 1px solid var(--border);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 22px;
            font-weight: 850;
            letter-spacing: -.9px;
        }
        .brand-mark {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            color: white;
            background: linear-gradient(145deg, #64b2ff, #2762e8);
            box-shadow: 0 7px 23px rgba(57, 132, 255, .25);
        }
        .brand-mark svg {
            width: 22px;
            height: 22px;
        }
        .brand-name span {
            color: #67aaff;
        }
        .top-nav {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: clamp(17px, 2.7vw, 43px);
            margin-left: auto;
            margin-right: auto;
        }
        .top-nav a {
            position: relative;
            padding: 12px 0;
            color: #93a5c1;
            font-size: 13px;
            font-weight: 600;
            transition: color .2s ease;
        }
        .top-nav a:hover,
        .top-nav a.active {
            color: white;
        }
        .top-nav a.active::after {
            position: absolute;
            bottom: 2px;
            left: 0;
            width: 22px;
            height: 3px;
            border-radius: 5px;
            background: var(--blue);
            content: "";
        }
        .top-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
        }
        .logout-form {
            display: inline-flex;
            margin: 0;
        }
        .logout-link {
            border: 0;
            font: inherit;
            cursor: pointer;
        }
        .history-link {
            white-space: nowrap;
        }
        .login-link,
        .register-link {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 42px;
            padding: 0 17px;
            border-radius: 13px;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
            transition: .2s ease;
        }
        .login-link {
            color: #dbe7fa;
            border: 1px solid var(--border);
        }
        .login-link:hover {
            background: var(--panel-light);
        }
        .register-link {
            color: white;
            background: var(--blue);
            box-shadow: 0 6px 20px rgba(57, 132, 255, .19);
        }
        .register-link:hover,
        .primary-btn:hover {
            background: #5596ff;
            transform: translateY(-2px);
        }
        .mobile-nav {
            display: none;
        }
        .hero {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, 1.06fr) minmax(360px, .94fr);
            align-items: center;
            gap: 35px;
            min-height: 370px;
            margin-top: 24px;
            padding: clamp(27px, 4vw, 57px);
            border: 1px solid rgba(137, 176, 235, .16);
            border-radius: 29px;
            background:
                radial-gradient(ellipse at 83% 12%, rgba(57, 132, 255, .22), transparent 32%),
                radial-gradient(ellipse at 63% 100%, rgba(83, 93, 232, .12), transparent 42%),
                linear-gradient(120deg, #15253e, #111e34 58%, #172843);
            overflow: hidden;
        }
        .hero::before {
            position: absolute;
            top: -180px;
            right: -85px;
            width: 440px;
            height: 440px;
            border: 1px solid rgba(113, 167, 255, .10);
            border-radius: 50%;
            box-shadow:
                0 0 0 40px rgba(113, 167, 255, .025),
                0 0 0 85px rgba(113, 167, 255, .025);
            content: "";
            pointer-events: none;
        }
        .hero-copy {
            position: relative;
            z-index: 1;
            max-width: 620px;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            border: 1px solid rgba(103, 170, 255, .20);
            border-radius: 999px;
            color: #a9ceff;
            background: rgba(54, 119, 227, .12);
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }
        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #65adff;
            box-shadow: 0 0 12px rgba(101, 173, 255, .8);
        }
        .hero h1 {
            max-width: 620px;
            margin: 22px 0 17px;
            font-size: clamp(36px, 4.4vw, 66px);
            line-height: 1.06;
            letter-spacing: -2.8px;
            font-weight: 850;
        }
        .hero h1 span {
            color: #73b2ff;
        }
        .hero-description {
            max-width: 460px;
            margin: 0;
            color: #a5b5cd;
            font-size: 14px;
            line-height: 1.9;
        }
        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }
        .primary-btn,
        .secondary-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 49px;
            padding: 0 20px;
            border-radius: 14px;
            font-size: 12px;
            font-weight: 800;
            transition: .2s ease;
        }
        .primary-btn {
            color: white;
            background: var(--blue);
            box-shadow: 0 9px 26px rgba(57, 132, 255, .24);
        }
        .secondary-btn {
            color: #e0eaff;
            border: 1px solid rgba(161, 190, 236, .20);
            background: rgba(255, 255, 255, .025);
        }
        .secondary-btn:hover {
            background: rgba(255, 255, 255, .08);
        }
        .primary-btn svg,
        .secondary-btn svg {
            width: 16px;
            height: 16px;
        }
        .hero-points {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 29px;
        }
        .hero-point {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #c2d0e5;
            font-size: 11px;
            font-weight: 600;
        }
        .point-check {
            display: grid;
            place-items: center;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            color: #83c2ff;
            background: rgba(68, 144, 255, .15);
            font-size: 12px;
        }
        .hero-visual {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 0;
            min-height: 280px;
        }
        .visual-glow {
            position: absolute;
            width: min(90%, 380px);
            aspect-ratio: 1;
            border-radius: 50%;
            background: rgba(45, 123, 255, .19);
            filter: blur(65px);
        }
        .showcase-card {
            position: relative;
            width: min(76%, 340px);
            padding: 10px;
            border: 1px solid rgba(183, 208, 249, .24);
            border-radius: 26px;
            background: linear-gradient(145deg, rgba(255, 255, 255, .12), rgba(255, 255, 255, .035));
            box-shadow: 0 25px 70px rgba(0, 0, 0, .28);
            transform: rotate(-3deg);
        }
        .showcase-image {
            position: relative;
            display: grid;
            place-items: center;
            aspect-ratio: 1.06 / 1;
            border-radius: 19px;
            overflow: hidden;
            background: linear-gradient(145deg, #263f6c, #152741);
        }
        .showcase-image img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .showcase-placeholder {
            color: #a9ccff;
            font-size: 75px;
            font-weight: 900;
        }
        .showcase-caption {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 15px 9px 8px;
        }
        .showcase-caption span {
            display: block;
            margin-bottom: 5px;
            color: #8ca3c5;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }
        .showcase-caption strong {
            display: block;
            font-size: 16px;
            letter-spacing: -.3px;
        }
        .showcase-arrow {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 39px;
            height: 39px;
            border-radius: 13px;
            color: white;
            background: var(--blue);
        }
        .showcase-arrow svg {
            width: 19px;
            height: 19px;
        }
        .floating-note {
            position: absolute;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 15px;
            border: 1px solid rgba(181, 205, 244, .17);
            border-radius: 17px;
            background: rgba(20, 35, 58, .91);
            box-shadow: 0 16px 40px rgba(0, 0, 0, .24);
            backdrop-filter: blur(15px);
        }
        .floating-note.note-top {
            top: 22px;
            right: 0;
        }
        .floating-note.note-bottom {
            bottom: 17px;
            left: -4px;
        }
        .note-icon {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 12px;
            color: #87bbff;
            background: rgba(57, 132, 255, .16);
        }
        .note-icon svg {
            width: 18px;
            height: 18px;
        }
        .floating-note strong {
            display: block;
            margin-bottom: 4px;
            font-size: 11px;
        }
        .floating-note small {
            display: block;
            color: #94a8c7;
            font-size: 9px;
        }
        .quick-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-top: 19px;
        }
        .info-card {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 19px;
            background: rgba(18, 31, 51, .73);
        }
        .info-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 45px;
            height: 45px;
            border: 1px solid rgba(100, 164, 255, .13);
            border-radius: 15px;
            color: #78b5ff;
            background: rgba(57, 132, 255, .12);
        }
        .info-icon svg {
            width: 21px;
            height: 21px;
        }
        .info-text strong {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
        }
        .info-text span {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }
        .section {
            margin-top: 48px;
        }
        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }
        .section-kicker {
            display: block;
            margin-bottom: 9px;
            color: #70adff;
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .section-heading h2 {
            margin: 0;
            font-size: clamp(23px, 2.5vw, 32px);
            letter-spacing: -1.1px;
        }
        .section-heading p {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }
        .game-count {
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 11px;
            color: #b5c7e2;
            background: rgba(255, 255, 255, .025);
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }
        .catalog-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 19px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: rgba(17, 29, 48, .8);
        }
        .catalog-label {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #dfeaff;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }
        .catalog-label svg {
            width: 18px;
            height: 18px;
            color: #75b3ff;
        }
        .search-tools {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            width: min(100%, 620px);
        }
        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            min-width: 0;
            height: 43px;
            padding: 0 13px;
            border: 1px solid rgba(149, 176, 218, .15);
            border-radius: 12px;
            background: #0c1729;
        }
        .search-box svg {
            flex-shrink: 0;
            width: 17px;
            height: 17px;
            color: #8298b9;
        }
        .search-box input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            color: white;
            background: transparent;
            font-size: 11px;
        }
        .search-box input::placeholder {
            color: #7185a4;
        }
        .sort-select {
            width: 155px;
            max-width: 42%;
            height: 43px;
            padding: 0 11px;
            border: 1px solid rgba(149, 176, 218, .15);
            border-radius: 12px;
            outline: 0;
            color: #c9d8ed;
            background: #0c1729;
            font-size: 11px;
        }
        .search-button {
            height: 43px;
            padding: 0 17px;
            border: 0;
            border-radius: 12px;
            color: white;
            background: var(--blue);
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
        }
        .search-button:hover {
            background: #5596ff;
        }
        .game-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }
        .game-card {
            min-width: 0;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 21px;
            background: linear-gradient(150deg, rgba(24, 40, 64, .96), rgba(16, 28, 47, .96));
            transition: transform .23s ease, border-color .23s ease, box-shadow .23s ease;
        }
        .game-card:hover {
            transform: translateY(-5px);
            border-color: rgba(92, 158, 255, .39);
            box-shadow: 0 17px 34px rgba(0, 0, 0, .18);
        }
        .game-cover {
            position: relative;
            display: grid;
            place-items: center;
            aspect-ratio: 1.42 / 1;
            border-radius: 15px;
            overflow: hidden;
            background:
                radial-gradient(circle at 30% 25%, rgba(95, 163, 255, .30), transparent 40%),
                linear-gradient(145deg, #243d64, #101d34);
        }
        .game-cover::after {
            position: absolute;
            inset: 40% 0 0;
            background: linear-gradient(transparent, rgba(4, 10, 21, .35));
            content: "";
            pointer-events: none;
        }
        .game-cover img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }
        .game-card:hover .game-cover img {
            transform: scale(1.055);
        }
        .cover-placeholder {
            color: rgba(166, 204, 255, .85);
            font-size: 51px;
            font-weight: 900;
            letter-spacing: -3px;
        }
        .game-cover-tag {
            position: absolute;
            z-index: 1;
            top: 10px;
            left: 10px;
            padding: 6px 8px;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 8px;
            color: #edf5ff;
            background: rgba(8, 17, 32, .75);
            backdrop-filter: blur(8px);
            font-size: 8px;
            font-weight: 800;
            letter-spacing: .4px;
        }
        .game-card-body {
            padding: 15px 5px 5px;
        }
        .game-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 9px;
        }
        .game-card h3 {
            margin: 0;
            font-size: 15px;
            line-height: 1.4;
            letter-spacing: -.25px;
        }
        .game-mini-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 10px;
            color: #8ec0ff;
            background: rgba(57, 132, 255, .13);
        }
        .game-mini-icon svg {
            width: 16px;
            height: 16px;
        }
        .game-description {
            display: -webkit-box;
            min-height: 36px;
            margin: 9px 0 14px;
            overflow: hidden;
            color: #93a6c3;
            font-size: 10px;
            line-height: 1.8;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }
        .game-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }
        .game-card-footer span {
            color: #8ba0bf;
            font-size: 9px;
            font-weight: 600;
        }
        .game-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 36px;
            padding: 0 11px;
            border-radius: 11px;
            color: white;
            background: #2868d8;
            font-size: 10px;
            font-weight: 800;
            transition: .2s ease;
        }
        .game-button:hover {
            background: #438bff;
        }
        .game-button svg {
            width: 14px;
            height: 14px;
        }
        .empty-state {
            grid-column: 1 / -1;
            padding: 54px 25px;
            border: 1px dashed rgba(151, 181, 224, .20);
            border-radius: 21px;
            text-align: center;
            background: rgba(255, 255, 255, .015);
        }
        .empty-icon {
            display: grid;
            place-items: center;
            width: 54px;
            height: 54px;
            margin: 0 auto 17px;
            border-radius: 17px;
            color: #83baff;
            background: rgba(57, 132, 255, .13);
        }
        .empty-icon svg {
            width: 25px;
            height: 25px;
        }
        .empty-state h3 {
            margin: 0 0 9px;
            font-size: 17px;
        }
        .empty-state p {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 12px;
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .step-card {
            position: relative;
            min-width: 0;
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: rgba(18, 31, 51, .75);
        }
        .step-number {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            margin-bottom: 21px;
            border: 1px solid rgba(105, 169, 255, .18);
            border-radius: 14px;
            color: #8ac0ff;
            background: rgba(57, 132, 255, .12);
            font-size: 15px;
            font-weight: 850;
        }
        .step-card h3 {
            margin: 0 0 10px;
            font-size: 14px;
        }
        .step-card p {
            margin: 0;
            color: #92a5c2;
            font-size: 11px;
            line-height: 1.9;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 48px;
            padding: 24px 2px 6px;
            border-top: 1px solid var(--border);
        }
        .footer-brand {
            color: #9fb0ca;
            font-size: 11px;
            line-height: 1.8;
        }
        .footer-brand strong {
            color: #f2f6ff;
        }
        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .footer-links a {
            color: #8fa2c0;
            font-size: 11px;
            transition: color .2s ease;
        }
        .footer-links a:hover {
            color: white;
        }
        @media (min-width: 1700px) {
            .hero {
                min-height: 405px;
            }
            .game-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 22px;
            }
            .game-card {
                padding: 12px;
            }
            .game-cover {
                aspect-ratio: 1.55 / 1;
            }
        }
        @media (max-width: 1200px) {
            .page-shell {
                width: calc(100% - 22px);
                margin: 11px auto;
            }
            .main-column {
                padding-right: 16px;
                padding-left: 16px;
            }
            .hero {
                grid-template-columns: minmax(0, 1fr) minmax(280px, .8fr);
                gap: 17px;
                padding: 30px;
            }
            .hero h1 {
                font-size: clamp(34px, 4vw, 49px);
                letter-spacing: -2px;
            }
            .game-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            .top-nav {
                gap: 18px;
            }
        }
        @media (max-width: 900px) {
            .app-layout {
                grid-template-columns: 1fr;
            }
            .sidebar {
                display: none;
            }
            .main-column {
                padding: 10px 12px 20px;
            }
            .topbar {
                min-height: 65px;
            }
            .top-nav {
                display: none;
            }
            .top-actions {
                margin-left: auto;
                flex-wrap: wrap;
                justify-content: flex-end;
            }
            .mobile-nav {
                display: flex;
                align-items: center;
                justify-content: space-around;
                flex-wrap: wrap;
                gap: 6px;
                margin-top: 14px;
                padding: 9px;
                border: 1px solid var(--border);
                border-radius: 15px;
                background: rgba(13, 25, 43, .8);
            }
            .mobile-nav a {
                padding: 10px 12px;
                border-radius: 10px;
                color: #a5b7d1;
                font-size: 11px;
                font-weight: 650;
            }
            .mobile-nav a:hover {
                color: white;
                background: rgba(57, 132, 255, .15);
            }
            .hero {
                grid-template-columns: 1fr .78fr;
                min-height: 340px;
                padding: 28px;
            }
            .hero-visual {
                min-height: 240px;
            }
            .showcase-card {
                width: 83%;
            }
            .floating-note {
                padding: 10px;
            }
            .floating-note.note-top {
                right: -7px;
            }
            .floating-note.note-bottom {
                left: -6px;
            }
            .info-card {
                padding: 14px;
                gap: 10px;
            }
            .info-icon {
                width: 38px;
                height: 38px;
            }
            .quick-info {
                gap: 10px;
            }
        }
        @media (max-width: 650px) {
            .page-shell {
                width: 100%;
                margin: 0;
                padding: 7px;
                border: 0;
                border-radius: 0;
            }
            .app-layout {
                min-height: 100vh;
            }
            .main-column {
                padding: 8px 9px 20px;
            }
            .brand {
                gap: 8px;
                font-size: 19px;
            }
            .brand-mark {
                width: 35px;
                height: 35px;
            }
            .login-link,
            .register-link {
                min-height: 37px;
                padding: 0 11px;
                border-radius: 11px;
                font-size: 10px;
            }
            .top-actions {
                gap: 5px;
                flex-wrap: wrap;
            }
            .history-link {
                display: none;
            }
            .hero {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-top: 14px;
                padding: 25px 20px 20px;
                border-radius: 22px;
            }
            .hero h1 {
                margin-top: 18px;
                font-size: clamp(35px, 9.2vw, 49px);
                line-height: 1.08;
                letter-spacing: -1.9px;
            }
            .hero-description {
                font-size: 12px;
            }
            .hero-buttons {
                gap: 9px;
                margin-top: 22px;
            }
            .primary-btn,
            .secondary-btn {
                min-height: 44px;
                padding: 0 13px;
                border-radius: 12px;
                font-size: 10px;
            }
            .hero-points {
                gap: 10px 15px;
                margin-top: 20px;
            }
            .hero-point {
                font-size: 10px;
            }
            .hero-visual {
                min-height: 265px;
                margin-top: 3px;
            }
            .showcase-card {
                width: min(66%, 265px);
            }
            .floating-note.note-top {
                top: 16px;
                right: 0;
            }
            .floating-note.note-bottom {
                bottom: 11px;
                left: 0;
            }
            .quick-info {
                grid-template-columns: 1fr;
                gap: 9px;
                margin-top: 12px;
            }
            .info-card {
                padding: 13px;
            }
            .info-text strong {
                font-size: 12px;
            }
            .info-text span {
                font-size: 10px;
            }
            .section {
                margin-top: 36px;
            }
            .section-heading {
                align-items: flex-start;
                gap: 10px;
                margin-bottom: 17px;
            }
            .section-heading h2 {
                font-size: 24px;
            }
            .section-heading p {
                font-size: 11px;
            }
            .game-count {
                padding: 8px 9px;
                font-size: 9px;
            }
            .catalog-toolbar {
                align-items: stretch;
                flex-direction: column;
                gap: 12px;
                padding: 12px;
            }
            .search-tools {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                gap: 8px;
                width: 100%;
            }
            .search-box {
                grid-column: 1 / -1;
            }
            .sort-select {
                width: 100%;
                max-width: none;
            }
            .search-button {
                min-width: 88px;
            }
            .game-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }
            .game-card {
                padding: 7px;
                border-radius: 16px;
            }
            .game-cover {
                aspect-ratio: .98 / 1;
                border-radius: 11px;
            }
            .game-cover-tag {
                top: 7px;
                left: 7px;
                padding: 5px 6px;
                font-size: 7px;
            }
            .game-card-body {
                padding: 11px 3px 3px;
            }
            .game-card h3 {
                font-size: 12px;
            }
            .game-mini-icon {
                width: 25px;
                height: 25px;
                border-radius: 8px;
            }
            .game-description {
                min-height: 35px;
                margin: 7px 0 10px;
                font-size: 9px;
            }
            .game-card-footer {
                align-items: flex-start;
                flex-direction: column;
                gap: 9px;
                padding-top: 10px;
            }
            .game-button {
                width: 100%;
                min-height: 34px;
                font-size: 10px;
            }
            .steps-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }
            .step-card {
                display: grid;
                grid-template-columns: 44px minmax(0, 1fr);
                column-gap: 14px;
                padding: 17px;
                border-radius: 16px;
            }
            .step-number {
                grid-row: span 2;
                margin: 0;
            }
            .step-card h3 {
                margin: 2px 0 7px;
            }
            .step-card p {
                font-size: 10px;
            }
            .footer {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 35px;
            }
            .footer-links {
                gap: 15px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
        .payment-notice {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin: 20px 0 0;
            padding: 15px 18px;
            border: 1px solid rgba(112, 224, 174, .25);
            border-radius: 14px;
            color: #dff9ec;
            background: rgba(45, 190, 128, .10);
            font-size: 13px;
            line-height: 1.7;
        }
        .payment-notice-pending {
            border-color: rgba(255, 201, 104, .25);
            color: #fff0cf;
            background: rgba(255, 184, 66, .09);
        }
        .payment-notice a {
            color: #a9ceff;
            font-weight: 750;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        @media (max-width: 640px) {
            .payment-notice {
                align-items: flex-start;
                flex-direction: column;
                font-size: 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/topupzone-refresh.css?v=16') }}">
</head>
<body>
    <div class="page-shell home-page">
        <div class="app-layout">
            <aside class="sidebar">
                <a href="{{ route('home') }}" class="sidebar-logo" aria-label="TopUpZone">TZ</a>
                <a href="{{ route('home') }}" class="side-link active" aria-label="Beranda" title="Beranda">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 10 9-7 9 7"></path>
                        <path d="M5 9v11h5v-6h4v6h5V9"></path>
                    </svg>
                </a>
                <a href="#games" class="side-link" aria-label="Katalog game" title="Katalog game">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 11h4m-2-2v4"></path>
                        <path d="M15 10h.01M18 13h.01"></path>
                        <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                    </svg>
                </a>
                <a href="{{ route('customer.history') }}" class="side-link" aria-label="Riwayat pesanan" title="Riwayat pesanan">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                        <path d="M3.5 5.5 6 6"></path>
                    </svg>
                </a>
                <div class="sidebar-bottom">
                    @auth
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('admin.orders.index') }}" class="side-link" aria-label="Panel admin" title="Panel admin">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                    <path d="M8 9h8M8 13h5"></path>
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('customer.profile') }}" class="side-link" aria-label="Profil akun" title="Profil akun">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('customer.login') }}" class="side-link" aria-label="Masuk ke akun" title="Masuk ke akun">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M4 21a8 8 0 0 1 16 0"></path>
                            </svg>
                        </a>
                    @endauth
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
                        <a href="{{ route('home') }}" class="active">Beranda</a>
                        <a href="#games">Semua Game</a>
                        <a href="#cara-topup">Cara Top Up</a>
                    </nav>
                    <div class="top-actions">
                        @auth
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('admin.orders.index') }}" class="login-link">Panel Admin</a>
                                <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
                                    @csrf
                                    <button type="submit" class="register-link logout-link">Keluar</button>
                                </form>
                            @else
                                <a href="{{ route('customer.profile') }}" class="login-link">Profil</a>
                                <a href="{{ route('customer.history') }}" class="login-link history-link">Riwayat Pesanan</a>
                                <form action="{{ route('customer.logout') }}" method="POST" class="logout-form">
                                    @csrf
                                    <button type="submit" class="register-link logout-link">Logout</button>
                                </form>
                            @endif
                        @else
                            <details class="login-menu">
                                <summary class="login-link">
                                    Masuk
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m7 10 5 5 5-5"></path>
                                    </svg>
                                </summary>
                                <div class="login-menu-options">
                                    <a href="{{ route('customer.login') }}">Masuk sebagai pelanggan</a>
                                    <a href="{{ route('login') }}">Masuk sebagai admin</a>
                                </div>
                            </details>
                            <a href="{{ route('customer.register') }}" class="register-link">Daftar Akun</a>
                        @endauth
                    </div>
                </header>
                <nav class="mobile-nav" aria-label="Navigasi seluler">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="#games">Semua Game</a>
                    <a href="#cara-topup">Cara Top Up</a>
                    @auth
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('admin.orders.index') }}">Panel Admin</a>
                        @else
                            <a href="{{ route('customer.profile') }}">Profil</a>
                            <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
                        @endif
                    @else
                        <a href="{{ route('customer.login') }}">Masuk sebagai pelanggan</a>
                        <a href="{{ route('login') }}">Masuk sebagai admin</a>
                    @endauth
                </nav>
                @if (session('payment_notice'))
                    <div class="payment-notice payment-notice-{{ session('payment_notice_type', 'pending') }}" role="status">
                        <span>{{ session('payment_notice') }}</span>
                        <a href="{{ route('customer.history') }}">Lihat riwayat pesanan</a>
                    </div>
                @endif
                <section class="hero">
                    <div class="hero-copy">
                        <div class="eyebrow">
                            <span class="eyebrow-dot"></span>
                            TOP UP GAME FAVORIT
                        </div>
                        <h1>
                            Top up game favorit,<br>
                            <span>lanjut main tanpa ribet.</span>
                        </h1>
                        <p class="hero-description">
                            Pilih game dan nominal yang kamu butuhkan. Harga tampil jelas
                            sebelum pesanan dibuat.
                        </p>
                        <div class="hero-buttons">
                            <a href="#games" class="primary-btn">
                                Lihat Semua Game
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="#cara-topup" class="secondary-btn">Cara Top Up</a>
                        </div>
                        <div class="hero-points">
                            <div class="hero-point">
                                <span class="point-check">✓</span>
                                Pilihan nominal lengkap
                            </div>
                            <div class="hero-point">
                                <span class="point-check">✓</span>
                                Harga jelas di awal
                            </div>
                            <div class="hero-point">
                                <span class="point-check">✓</span>
                                Status pesanan tercatat
                            </div>
                        </div>
                    </div>
                    <div class="hero-visual">
                        <div class="brand-showcase">
                            <img src="{{ asset('images/games/TopUp Game Zone Logo.png') }}" alt="Logo TopUp Game Zone" fetchpriority="high">
                        </div>
                    </div>
                </section>
                <section class="quick-info" aria-label="Keunggulan TopUpZone">
                    <div class="info-card">
                        <div class="info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 4h14v16H5z"></path>
                                <path d="M8 8h8M8 12h8M8 16h5"></path>
                            </svg>
                        </div>
                        <div class="info-text">
                            <strong>Paket Beragam</strong>
                            <span>Pilih nominal sesuai kebutuhanmu.</span>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3v18M5 8h14M7 8l-4 7h8L7 8Zm10 0-4 7h8l-4-7Z"></path>
                            </svg>
                        </div>
                        <div class="info-text">
                            <strong>Harga Transparan</strong>
                            <span>Periksa harga sebelum membuat pesanan.</span>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 5h16v12H8l-4 3V5Z"></path>
                                <path d="M8 9h8M8 13h5"></path>
                            </svg>
                        </div>
                        <div class="info-text">
                            <strong>Riwayat Pesanan</strong>
                            <span>Lihat pesanan melalui halaman akun.</span>
                        </div>
                    </div>
                </section>
                <section class="section" id="games">
                    <div class="section-heading">
                        <div>
                            <span class="section-kicker">Game Collection</span>
                            <h2>Pilih Game Favoritmu</h2>
                            <p>Temukan game yang kamu mainkan dan pilih paket top up-nya.</p>
                        </div>
                        <div class="game-count">
                            {{ $games->count() }} game ditemukan
                        </div>
                    </div>
                    <div class="catalog-toolbar">
                        <div class="catalog-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                            </svg>
                            Katalog Game
                        </div>
                        <form action="{{ route('home') }}" method="GET" class="search-tools">
                            <label class="search-box">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m16 16 4 4"></path>
                                </svg>
                                <input
                                    type="search"
                                    name="search"
                                    value="{{ $search ?? '' }}"
                                    placeholder="Cari game favoritmu..."
                                    aria-label="Cari game"
                                >
                            </label>
                            <select name="sort" class="sort-select" aria-label="Urutkan game">
                                <option value="name_asc" {{ ($sort ?? 'name_asc') === 'name_asc' ? 'selected' : '' }}>
                                    Nama A–Z
                                </option>
                                <option value="name_desc" {{ ($sort ?? '') === 'name_desc' ? 'selected' : '' }}>
                                    Nama Z–A
                                </option>
                            </select>
                            <button type="submit" class="search-button">Cari</button>
                        </form>
                    </div>
                    <div class="game-grid">
                        @forelse ($games as $game)
                            @php
                                $gameImage = null;
                                foreach (['webp', 'jpg', 'jpeg', 'png'] as $extension) {
                                    if (file_exists(public_path('images/games/' . $game->slug . '.' . $extension))) {
                                        $gameImage = asset('images/games/' . $game->slug . '.' . $extension);
                                        break;
                                    }
                                }
                            @endphp
                            <article class="game-card">
                                <a href="{{ route('topup.show', ['game' => $game->slug]) }}" aria-label="Top up {{ $game->name }}">
                                    <div class="game-cover">
                                        @if ($gameImage)
                                            <img src="{{ $gameImage }}" alt="{{ $game->name }}" loading="lazy">
                                        @else
                                            <span class="cover-placeholder">{{ strtoupper(substr($game->name, 0, 1)) }}</span>
                                        @endif
                                        <span class="game-cover-tag">AVAILABLE</span>
                                    </div>
                                </a>
                                <div class="game-card-body">
                                    <div class="game-card-top">
                                        <h3>{{ $game->name }}</h3>
                                        <span class="game-mini-icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M6 11h4m-2-2v4"></path>
                                                <path d="M15 10h.01M18 13h.01"></path>
                                                <path d="M7 6h10a4 4 0 0 1 3.9 3.1l1 5a3 3 0 0 1-5.2 2.6L14.5 14h-5l-2.2 2.7a3 3 0 0 1-5.2-2.6l1-5A4 4 0 0 1 7 6Z"></path>
                                            </svg>
                                        </span>
                                    </div>
                                    <p class="game-description">
                                        {{ $game->description ?: 'Pilih paket top up sesuai kebutuhanmu dan lanjutkan ke halaman pemesanan.' }}
                                    </p>
                                    <div class="game-card-footer">
                                        <span>Game digital</span>
                                        <a href="{{ route('topup.show', ['game' => $game->slug]) }}" class="game-button">
                                            Top Up
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14m-7-7 7 7-7 7"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="7"></circle>
                                        <path d="m16 16 4 4M8 11h6"></path>
                                    </svg>
                                </div>
                                <h3>Game belum ditemukan</h3>
                                <p>Coba gunakan kata kunci lain untuk mencari game.</p>
                                <a href="{{ route('home') }}" class="primary-btn">Lihat Semua Game</a>
                            </div>
                        @endforelse
                    </div>
                </section>
                <section class="section" id="cara-topup">
                    <div class="section-heading">
                        <div>
                            <span class="section-kicker">Simple Process</span>
                            <h2>Top Up dalam 3 Langkah</h2>
                            <p>Mulai dari memilih game sampai membuat pesanan.</p>
                        </div>
                    </div>
                    <div class="steps-grid">
                        <article class="step-card">
                            <div class="step-number">01</div>
                            <h3>Pilih Game</h3>
                            <p>Cari game favoritmu di katalog, lalu buka halaman top up untuk melihat paket yang tersedia.</p>
                        </article>
                        <article class="step-card">
                            <div class="step-number">02</div>
                            <h3>Isi Data dan Paket</h3>
                            <p>Masukkan ID game yang diperlukan dan pilih paket top up sesuai kebutuhanmu.</p>
                        </article>
                        <article class="step-card">
                            <div class="step-number">03</div>
                            <h3>Buat Pesanan</h3>
                            <p>Periksa kembali detail pesanan, kemudian lanjutkan sesuai informasi yang ditampilkan.</p>
                        </article>
                    </div>
                </section>
                <footer class="footer">
                    <div class="footer-brand">
                        <strong>TopUpZone</strong><br>
                        Temukan game favoritmu, mulai petualanganmu.
                    </div>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="#games">Katalog Game</a>
                        <a href="#cara-topup">Cara Top Up</a>
                        <a href="{{ route('customer.history') }}">Riwayat Pesanan</a>
                    </div>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>