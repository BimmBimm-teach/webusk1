<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AutoDrive Showroom</title>

    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --fire: #1E90FF;
            --amber: #00BFFF;
            --gold: #00E5FF;
            --dark: #04080F;
            --dark2: #080F1A;
            --dark3: #0D1B2A;
            --surface: #132238;
            --border: rgba(30, 144, 255, 0.18);
            --text: #EEF4FF;
            --muted: #7A9BBF;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--dark);
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            overflow-x: hidden;
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark2);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--fire);
            border-radius: 2px;
        }

        /* ── HEADER ── */
        #header {
            background: rgba(4, 8, 15, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0;
            height: 68px;
            display: flex;
            align-items: center;
        }

        #header .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.4rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-hex {
            width: 34px;
            height: 34px;
            background: var(--fire);
            clip-path: polygon(25% 5%, 75% 5%, 100% 50%, 75% 95%, 25% 95%, 0% 50%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #fff;
        }

        .brand-fire {
            color: var(--fire);
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-cart-header {
            position: relative;
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1.1rem;
        }

        .btn-cart-header:hover {
            border-color: var(--fire);
            color: var(--fire);
        }

        .cart-badge-num {
            position: absolute;
            top: -6px;
            right: -6px;
            background: var(--fire);
            color: #fff;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.62rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transform: scale(0);
            transition: all 0.3s;
            pointer-events: none;
        }

        .cart-badge-num.visible {
            opacity: 1;
            transform: scale(1);
        }

        .btn-login {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.82rem;
            padding: 8px 20px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-login:hover {
            border-color: var(--fire);
            color: var(--fire);
        }

        .btn-register {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.82rem;
            padding: 8px 20px;
            background: var(--fire);
            border: none;
            color: #fff;
            text-decoration: none;
            clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
            transition: all 0.3s;
        }

        .btn-register:hover {
            background: var(--amber);
            color: #fff;
        }

        .text-warning {
            color: var(--gold) !important;
            font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: 1px;
        }

        .dropdown-menu {
            background: var(--dark3);
            border: 1px solid var(--border);
        }

        .dropdown-item {
            color: var(--text);
            font-size: 0.85rem;
        }

        .dropdown-item:hover {
            background: rgba(30, 144, 255, 0.12);
            color: var(--fire);
        }

        .dropdown-item.text-muted {
            color: var(--muted) !important;
        }

        .dropdown-divider {
            border-color: var(--border);
        }

        /* ── HERO ── */
        #hero {
            padding: 68px 0 0 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        #hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 65% 50%, rgba(30, 144, 255, 0.11) 0%, transparent 65%),
                linear-gradient(180deg, #04080f 0%, var(--dark) 100%);
        }

        .hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(30, 144, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(30, 144, 255, 0.05) 1px, transparent 1px);
            background-size: 70px 70px;
            mask-image: radial-gradient(ellipse 100% 100% at 65% 50%, black 20%, transparent 70%);
        }

        #hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(30, 144, 255, 0.012) 2px, rgba(30, 144, 255, 0.012) 4px);
            pointer-events: none;
        }

        #hero .container {
            position: relative;
            z-index: 2;
            padding-top: 60px;
            padding-bottom: 80px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(30, 144, 255, 0.1);
            border: 1px solid rgba(30, 144, 255, 0.35);
            color: var(--fire);
            padding: 5px 16px;
            font-size: 0.72rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .hero-dot {
            width: 6px;
            height: 6px;
            background: var(--fire);
            border-radius: 50%;
            animation: blink 1.5s infinite;
            box-shadow: 0 0 6px var(--fire);
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.2;
            }
        }

        #hero h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: clamp(3rem, 6vw, 5rem);
            line-height: 0.92;
            text-transform: uppercase;
            letter-spacing: -1px;
            color: var(--text);
            margin-bottom: 20px;
        }

        #hero h1 .h1-fire {
            color: var(--fire);
            display: block;
            text-shadow: 0 0 40px rgba(30, 144, 255, 0.4);
        }

        #hero h1 .h1-outline {
            color: transparent;
            -webkit-text-stroke: 2px rgba(255, 255, 255, 0.1);
            display: block;
        }

        #hero h2 {
            font-size: 1rem;
            font-weight: 400;
            color: var(--muted);
            line-height: 1.7;
            max-width: 420px;
            margin-bottom: 32px;
        }

        .hero-stats-row {
            display: flex;
            gap: 32px;
            margin-top: 40px;
            padding-top: 32px;
            border-top: 1px solid var(--border);
        }

        .h-stat-num {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.9rem;
            color: var(--fire);
            line-height: 1;
            text-shadow: 0 0 20px rgba(30, 144, 255, 0.5);
        }

        .h-stat-label {
            font-size: 0.7rem;
            color: var(--muted);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .btn-hero-primary {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.95rem;
            padding: 14px 32px;
            background: var(--fire);
            border: none;
            color: #fff;
            text-decoration: none;
            clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-hero-primary:hover {
            background: var(--amber);
            color: #fff;
            box-shadow: 0 8px 30px rgba(30, 144, 255, 0.5);
            transform: translateY(-2px);
        }

        .hero-img-wrap {
            position: relative;
        }

        .hero-img-wrap img {
            border-radius: 4px;
            width: 100%;
            height: 460px;
            object-fit: cover;
            filter: brightness(0.92) saturate(1.1);
        }

        .hero-img-wrap::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(30, 144, 255, 0.2) 0%, transparent 60%);
            border-radius: 4px;
            z-index: 1;
        }

        .hero-img-frame {
            position: absolute;
            top: -12px;
            right: -12px;
            bottom: 12px;
            left: 12px;
            border: 2px solid rgba(30, 144, 255, 0.25);
            border-radius: 4px;
            pointer-events: none;
        }

        .hero-img-frame::before,
        .hero-img-frame::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-color: var(--fire);
            border-style: solid;
        }

        .hero-img-frame::before {
            top: -2px;
            left: -2px;
            border-width: 2px 0 0 2px;
        }

        .hero-img-frame::after {
            bottom: -2px;
            right: -2px;
            border-width: 0 2px 2px 0;
        }

        .hero-sticker {
            position: absolute;
            bottom: 28px;
            left: -20px;
            background: var(--fire);
            color: #fff;
            padding: 10px 20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.82rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            z-index: 2;
            clip-path: polygon(0 0, calc(100% - 6px) 0, 100% 50%, calc(100% - 6px) 100%, 0 100%);
            box-shadow: 0 4px 20px rgba(30, 144, 255, 0.6);
        }

        /* ── PRODUK ── */
        #produk {
            padding: 90px 0;
        }

        .section-eye {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.72rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--fire);
            margin-bottom: 10px;
        }

        .section-title-main {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: clamp(1.8rem, 4vw, 3rem);
            text-transform: uppercase;
            line-height: 1;
            letter-spacing: -0.5px;
        }

        .section-divider {
            width: 52px;
            height: 3px;
            background: linear-gradient(90deg, var(--fire), var(--gold));
            margin-top: 14px;
        }

        .vehicle-card {
            background: var(--dark3);
            border: 1px solid var(--border);
            overflow: hidden;
            height: 100%;
            transition: all 0.4s ease;
            position: relative;
        }

        .vehicle-card:hover {
            border-color: rgba(30, 144, 255, 0.5);
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(30, 144, 255, 0.15);
        }

        .card-img-box {
            position: relative;
            overflow: hidden;
            height: 220px;
        }

        .card-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s ease;
        }

        .vehicle-card:hover .card-img-box img {
            transform: scale(1.06);
        }

        .card-img-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 50%, rgba(4, 8, 15, 0.8) 100%);
        }

        .card-tipe-badge {
            position: absolute;
            top: 14px;
            left: 0;
            background: var(--fire);
            color: #fff;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 4px 14px 4px 10px;
            clip-path: polygon(0 0, calc(100% - 6px) 0, 100% 50%, calc(100% - 6px) 100%, 0 100%);
        }

        .card-body-custom {
            padding: 22px;
        }

        .card-type-label {
            font-size: 0.68rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .card-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 1.35rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
            line-height: 1.1;
        }

        .card-sep {
            border: none;
            border-top: 1px solid var(--border);
            margin: 14px 0;
        }

        .card-price-label {
            font-size: 0.65rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .card-price-amount {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--gold);
            line-height: 1.1;
        }

        .btn-orange {
            font-family: 'Barlow Condensed', sans-serif !important;
            font-weight: 700 !important;
            letter-spacing: 2px !important;
            text-transform: uppercase !important;
            font-size: 0.85rem !important;
            padding: 10px 20px !important;
            background: var(--fire) !important;
            border: none !important;
            color: #fff !important;
            clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
            transition: all 0.3s !important;
            text-shadow: none !important;
        }

        .btn-orange:hover {
            background: var(--amber) !important;
            color: #fff !important;
            transform: scale(1.05) !important;
            box-shadow: 0 6px 20px rgba(30, 144, 255, 0.45) !important;
        }

        .btn-keranjang {
            font-family: 'Barlow Condensed', sans-serif !important;
            font-weight: 700 !important;
            letter-spacing: 2px !important;
            text-transform: uppercase !important;
            font-size: 0.85rem !important;
            padding: 10px 14px !important;
            background: transparent !important;
            border: 1px solid var(--border) !important;
            color: var(--muted) !important;
            transition: all 0.3s !important;
            cursor: pointer;
            flex-shrink: 0;
        }

        .btn-keranjang:hover {
            border-color: var(--fire) !important;
            color: var(--fire) !important;
            background: rgba(30, 144, 255, 0.08) !important;
        }

        .btn-keranjang.in-cart {
            border-color: var(--fire) !important;
            color: var(--fire) !important;
            background: rgba(30, 144, 255, 0.1) !important;
        }

        /* ── MODAL ── */
        .modal-content {
            background: var(--dark3) !important;
            border: 1px solid var(--border) !important;
            border-radius: 0 !important;
        }

        .modal-header {
            border-bottom: 1px solid var(--border) !important;
            background: var(--dark2) !important;
            padding: 18px 24px !important;
        }

        .modal-title {
            font-family: 'Barlow Condensed', sans-serif !important;
            font-weight: 900 !important;
            font-size: 1.15rem !important;
            text-transform: uppercase !important;
            letter-spacing: 2px !important;
            color: var(--text) !important;
        }

        .btn-close {
            filter: invert(1);
        }

        .modal-body {
            padding: 24px !important;
            background: var(--dark3);
        }

        .modal-body img {
            border-radius: 0;
            height: 200px;
            object-fit: cover;
            width: 100%;
            margin-bottom: 20px !important;
        }

        .modal-info-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .modal-info-box {
            background: var(--dark2);
            border: 1px solid var(--border);
            padding: 10px;
            text-align: center;
        }

        .mib-label {
            font-size: 0.62rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .mib-val {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--text);
            margin-top: 2px;
        }

        .form-label {
            font-size: 0.72rem !important;
            letter-spacing: 2px !important;
            text-transform: uppercase !important;
            color: var(--muted) !important;
        }

        .form-control {
            background: var(--dark2) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: var(--text) !important;
            border-radius: 0 !important;
            padding: 12px 16px !important;
            font-family: 'Barlow', sans-serif !important;
        }

        .form-control:focus {
            border-color: var(--fire) !important;
            box-shadow: 0 0 0 3px rgba(30, 144, 255, 0.15) !important;
        }

        .modal .btn-orange {
            background: var(--fire) !important;
            color: #fff !important;
            font-size: 0.95rem !important;
            padding: 14px !important;
            text-shadow: none !important;
        }

        .modal .btn-orange:hover {
            background: var(--amber) !important;
            color: #fff !important;
        }

        /* ── CART SIDEBAR ── */
        .cart-overlay {
            position: fixed;
            inset: 0;
            background: rgba(4, 8, 15, 0.75);
            backdrop-filter: blur(4px);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: all 0.35s;
        }

        .cart-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .cart-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: 420px;
            max-width: 100vw;
            background: var(--dark2);
            border-left: 1px solid var(--border);
            z-index: 1050;
            transform: translateX(100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .cart-sidebar.open {
            transform: translateX(0);
        }

        .cart-header {
            background: var(--dark3);
            border-bottom: 1px solid var(--border);
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .cart-header-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .cart-close-btn {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--muted);
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .cart-close-btn:hover {
            border-color: var(--fire);
            color: var(--fire);
        }

        .cart-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px 24px;
        }

        .cart-empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .cart-empty i {
            font-size: 3rem;
            opacity: 0.25;
            margin-bottom: 16px;
            display: block;
        }

        .cart-empty p {
            font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.82rem;
        }

        .cart-item {
            background: var(--dark3);
            border: 1px solid var(--border);
            padding: 14px;
            margin-bottom: 10px;
            display: flex;
            gap: 12px;
            transition: border-color 0.3s;
            position: relative;
        }

        .cart-item:hover {
            border-color: rgba(30, 144, 255, 0.35);
        }

        .cart-item-img {
            width: 76px;
            height: 60px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .cart-item-info {
            flex: 1;
            min-width: 0;
        }

        .cart-item-tipe {
            font-size: 0.6rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--fire);
            margin-bottom: 2px;
        }

        .cart-item-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            line-height: 1.1;
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cart-item-price {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.88rem;
            color: var(--gold);
        }

        .cart-qty {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 6px;
        }

        .qty-btn {
            background: var(--dark2);
            border: 1px solid var(--border);
            color: var(--text);
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .qty-btn:hover {
            border-color: var(--fire);
            color: var(--fire);
        }

        .qty-num {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            min-width: 24px;
            text-align: center;
        }

        .cart-item-del {
            position: absolute;
            top: 8px;
            right: 8px;
            background: transparent;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 0.78rem;
            transition: color 0.2s;
        }

        .cart-item-del:hover {
            color: #ff4d4d;
        }

        .cart-footer {
            background: var(--dark3);
            border-top: 1px solid var(--border);
            padding: 20px 24px;
            flex-shrink: 0;
        }

        .cart-sum-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .cart-sum-label {
            font-size: 0.68rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .cart-sum-val {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .cart-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0 18px;
            border-top: 1px solid var(--border);
            margin-top: 10px;
        }

        .cart-total-label {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.82rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .cart-total-val {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--gold);
        }

        .btn-checkout-now {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.95rem;
            padding: 15px;
            background: var(--fire);
            border: none;
            color: #fff;
            width: 100%;
            clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-checkout-now:hover {
            background: var(--amber);
            box-shadow: 0 8px 30px rgba(30, 144, 255, 0.45);
        }

        /* ── MODAL KONFIRMASI KERANJANG ── */
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
        }

        .order-item-qty {
            font-size: 0.72rem;
            color: var(--muted);
            margin-top: 2px;
        }

        .order-item-price {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            color: var(--gold);
            font-size: 0.95rem;
        }

        /* Toast */
        .toast-ev {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--dark3);
            border: 1px solid var(--fire);
            border-left: 3px solid var(--fire);
            color: var(--text);
            padding: 13px 18px;
            display: flex;
            align-items: center;
            gap: 11px;
            z-index: 9999;
            transform: translateY(70px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            max-width: 300px;
        }

        .toast-ev.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast-ev-icon {
            color: var(--fire);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .toast-ev-msg {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 600;
            font-size: 0.82rem;
            letter-spacing: 1px;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--dark2);
            border-top: 1px solid var(--border);
        }

        footer p {
            font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: 2px;
            font-size: 0.82rem;
            color: var(--muted);
        }

        footer p span {
            color: var(--fire);
        }

        @media (max-width: 575px) {
            .cart-sidebar {
                width: 100vw;
            }
        }
    </style>
</head>

<body>

    <!-- ═══════════════════════════════════════
         HEADER
    ═══════════════════════════════════════ -->
    <header id="header" class="fixed-top">
        <div class="container d-flex justify-content-between align-items-center">

            <a href="/" class="brand">
                <div class="brand-hex">⚡</div>
                Auto<span class="brand-fire">Drive</span>
            </a>

            <div class="header-nav">

                @if (Auth::check() && Auth::user()->role == 'Guest')
                    <button class="btn-cart-header" onclick="bukaKeranjang()" title="Keranjang Belanja">
                        <i class="bi bi-bag"></i>
                        <span class="cart-badge-num" id="cartBadge">0</span>
                    </button>
                @endif

                @if (!Auth::check())
                    <a href="/admin" class="btn-login">Login</a>
                    <a href="/register" class="btn-register">Register</a>
                @else
                    <div class="dropdown">
                        <a class="text-warning dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ Auth::user()->email }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-item text-muted">
                                Level: {{ Auth::user()->role }}
                            </li>
                            <li><a class="dropdown-item" href="/admin">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="post" action="{{ route('logout') }}" class="px-3 py-1">
                                    @csrf
                                    <button class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </header>


    <!-- ═══════════════════════════════════════
         HERO
    ═══════════════════════════════════════ -->
    <section id="hero">
        <div class="hero-grid-bg"></div>
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <div class="hero-dot"></div>
                        EV Showroom Premium 2026
                    </div>
                    <h1>
                        Temukan
                        <span class="h1-fire">Kendaraan</span>
                        <span class="h1-outline">Impianmu</span>
                    </h1>
                    <h2 class="mt-3">
                        Mobil &amp; Motor berkualitas tinggi dengan harga terbaik.
                        Koleksi pilihan tersedia untuk Anda.
                    </h2>
                    <a href="#produk" class="btn-hero-primary mt-4">
                        <i class="bi bi-grid-3x3-gap me-2"></i>LIHAT KATALOG
                    </a>
                    <div class="hero-stats-row">
                        <div>
                            <div class="h-stat-num">200+</div>
                            <div class="h-stat-label">Unit Tersedia</div>
                        </div>
                        <div>
                            <div class="h-stat-num">50+</div>
                            <div class="h-stat-label">Brand Pilihan</div>
                        </div>
                        <div>
                            <div class="h-stat-num">5K+</div>
                            <div class="h-stat-label">Pelanggan Puas</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-img-wrap">
                        <img src="https://imgsrv2.voi.id/k4x3snEXmbVPc8MlaQAX6kg7sguEfmGL5J08eQBOlM4/auto/1200/675/sm/1/bG9jYWw6Ly8vcHVibGlzaGVycy8zNDY0ODcvMjAyNDAxMTAxNTI1LW1haW4uY3JvcHBlZF8xNzA0ODc1MTQwLmpwZWc.jpg"
                            alt="Featured Vehicle">
                        <div class="hero-img-frame"></div>
                        <div class="hero-sticker">⚡ Stok Terbatas</div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ═══════════════════════════════════════
         PRODUK
    ═══════════════════════════════════════ -->
    <section id="produk" class="py-5">
        <div class="container">

            <div class="d-flex flex-wrap align-items-end justify-content-between mb-5 gap-3">
                <div>
                    <div class="section-eye">⬡ &nbsp; Koleksi Kami</div>
                    <h2 class="section-title-main">Katalog Kendaraan</h2>
                    <div class="section-divider"></div>
                </div>
                <p class="text-muted mb-0" style="font-size:0.85rem;">Pilih kendaraan sesuai kebutuhan Anda</p>
            </div>

            <div class="row g-4">
                @foreach ($produk as $p)
                    <div class="col-lg-4 col-md-6">
                        <div class="vehicle-card">

                            <div class="card-img-box">
                                <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->nama }}">
                                <div class="card-img-overlay"></div>
                                <div class="card-tipe-badge">{{ $p->tipe }}</div>
                            </div>

                            <div class="card-body-custom">
                                <div class="card-type-label">{{ $p->jenis }}</div>
                                <div class="card-name">{{ $p->nama }}</div>

                                <hr class="card-sep">

                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="card-price-label">Harga</div>
                                        <div class="card-price-amount">Rp {{ number_format($p->harga) }}</div>
                                    </div>

                                    @if (Auth::check() && Auth::user()->role == 'Guest')
                                        <div class="d-flex gap-2">
                                            {{-- TOMBOL BELI LANGSUNG (modal existing, tidak diubah) --}}
                                            <button class="btn btn-orange" data-bs-toggle="modal"
                                                data-bs-target="#ModalBeli{{ $p->kode }}">
                                                <i class="bi bi-bag-plus me-1"></i>BELI
                                            </button>
                                            {{-- TOMBOL TAMBAH KERANJANG --}}
                                            <button class="btn btn-keranjang" id="btnCart{{ $p->id }}"
                                                onclick="tambahKeranjang({{ $p->id }}, '{{ addslashes($p->nama) }}', '{{ $p->tipe }}', '{{ $p->jenis }}', {{ $p->harga }}, {{ $p->stok }}, '{{ asset('storage/' . $p->image) }}')"
                                                title="Tambah ke Keranjang">
                                                <i class="bi bi-bag"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- MODAL BELI (tidak diubah) -->
                    <div class="modal fade" id="ModalBeli{{ $p->kode }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="bi bi-bag-check me-2" style="color:var(--fire)"></i>
                                        Konfirmasi Pembelian
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->nama }}">
                                    <div class="modal-info-row">
                                        <div class="modal-info-box">
                                            <div class="mib-label">Tipe</div>
                                            <div class="mib-val">{{ $p->tipe }}</div>
                                        </div>
                                        <div class="modal-info-box">
                                            <div class="mib-label">Jenis</div>
                                            <div class="mib-val">{{ $p->jenis }}</div>
                                        </div>
                                        <div class="modal-info-box">
                                            <div class="mib-label">Stok</div>
                                            <div class="mib-val">{{ $p->stok }} Unit</div>
                                        </div>
                                    </div>
                                    <form action="/pembelian/storeinput" method="post">
                                        @csrf
                                        <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                        <input type="hidden" name="harga" value="{{ $p->harga }}">
                                        <div class="mb-3">
                                            <label class="form-label">Jumlah Pembelian</label>
                                            <input type="number" name="banyak" required class="form-control"
                                                placeholder="Masukkan jumlah unit" min="1"
                                                max="{{ $p->stok }}">
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-3 p-3"
                                            style="background:var(--dark2); border:1px solid var(--border);">
                                            <div
                                                style="font-size:0.7rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted)">
                                                Harga per unit</div>
                                            <div
                                                style="font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.3rem;color:var(--gold)">
                                                Rp {{ number_format($p->harga) }}
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-orange w-100">
                                            <i class="bi bi-lightning-charge-fill me-2"></i>BELI SEKARANG
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>


    <!-- ═══════════════════════════════════════
         FOOTER
    ═══════════════════════════════════════ -->
    <footer class="text-center py-4">
        <p class="mb-0">© 2026 Auto<span>Drive</span> Showroom — All Rights Reserved</p>
    </footer>


    <!-- ═══════════════════════════════════════
         CART SIDEBAR
    ═══════════════════════════════════════ -->
    <div class="cart-overlay" id="cartOverlay" onclick="tutupKeranjang()"></div>

    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <div class="cart-header-title">
                <i class="bi bi-bag me-2" style="color:var(--fire)"></i>
                Keranjang
                <span id="cartJumlah"
                    style="color:var(--muted);font-size:0.8rem;font-weight:400;letter-spacing:1px;margin-left:6px;">(0
                    item)</span>
            </div>
            <button class="cart-close-btn" onclick="tutupKeranjang()"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="cart-body" id="cartBody">
            <div class="cart-empty" id="cartKosong">
                <i class="bi bi-bag-x"></i>
                <p>Keranjang masih kosong</p>
            </div>
            <div id="cartIsinya"></div>
        </div>

        <div class="cart-footer" id="cartFooter" style="display:none;">
            <div class="cart-sum-row">
                <span class="cart-sum-label">Subtotal</span>
                <span class="cart-sum-val" id="cartSubtotal">Rp 0</span>
            </div>
            <div class="cart-sum-row">
                <span class="cart-sum-label">Pajak (11%)</span>
                <span class="cart-sum-val" id="cartPajak">Rp 0</span>
            </div>
            <div class="cart-total-row">
                <span class="cart-total-label">Total</span>
                <span class="cart-total-val" id="cartTotal">Rp 0</span>
            </div>
            <button class="btn-checkout-now" onclick="bukaKonfirmasi()">
                <i class="bi bi-lightning-charge-fill me-2"></i>CHECKOUT
            </button>
        </div>
    </div>


    <!-- ═══════════════════════════════════════
         MODAL KONFIRMASI CHECKOUT KERANJANG
         Form ini yang POST ke storeKeranjang
    ═══════════════════════════════════════ -->
    <div class="modal fade" id="modalKonfirmasiKeranjang" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-bag-check me-2" style="color:var(--fire)"></i>
                        Konfirmasi Pesanan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- Ringkasan item --}}
                    <div id="konfirmasiOrderList" style="margin-bottom:16px;"></div>

                    {{-- Total --}}
                    <div
                        style="padding:14px;background:var(--dark2);border:1px solid var(--border);margin-bottom:20px;">
                        <div class="cart-sum-row">
                            <span class="cart-sum-label">Subtotal</span>
                            <span class="cart-sum-val" id="konfSubtotal">Rp 0</span>
                        </div>
                        <div class="cart-sum-row">
                            <span class="cart-sum-label">Pajak (11%)</span>
                            <span class="cart-sum-val" id="konfPajak">Rp 0</span>
                        </div>
                        <div
                            style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid var(--border);margin-top:8px;">
                            <span
                                style="font-family:'Barlow Condensed',sans-serif;font-weight:700;letter-spacing:1px;text-transform:uppercase;">TOTAL</span>
                            <span
                                style="font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:1.4rem;color:var(--gold);"
                                id="konfTotal">Rp 0</span>
                        </div>
                    </div>

                    {{-- Form POST ke storeKeranjang --}}
                    <form action="/pembelian/keranjang" method="POST" id="formKeranjangCheckout">
                        @csrf
                        {{-- Data keranjang diisi JS sebelum submit --}}
                        <input type="hidden" name="keranjang_items" id="inputKeranjangItems">

                        {{-- Pakai onclick JS submit, bukan type=submit biasa --}}
                        <button type="button" class="btn btn-orange w-100" onclick="submitKeranjang()">
                            <i class="bi bi-lightning-charge-fill me-2"></i>KONFIRMASI & SIMPAN PESANAN
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>


    <!-- Toast -->
    <div class="toast-ev" id="toastEV">
        <i class="bi bi-bag-check-fill toast-ev-icon" id="toastIcon"></i>
        <span class="toast-ev-msg" id="toastMsg">—</span>
    </div>


    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        // ══════════════════════════════════════════════
        // STATE KERANJANG
        // ══════════════════════════════════════════════
        let keranjang = [];
        let modalKonfirmasi = null;

        function formatRp(n) {
            return 'Rp ' + n.toLocaleString('id-ID');
        }

        // ── TAMBAH KE KERANJANG ──
        function tambahKeranjang(id, nama, tipe, jenis, harga, stok, image) {
            const existing = keranjang.find(i => i.id === id);
            if (existing) {
                if (existing.qty >= stok) {
                    showToast('Stok tidak mencukupi!', true);
                    return;
                }
                existing.qty++;
            } else {
                keranjang.push({
                    id,
                    nama,
                    tipe,
                    jenis,
                    harga,
                    stok,
                    image,
                    qty: 1
                });
            }
            renderKeranjang();
            updateBadge();
            showToast(nama + ' ditambahkan ke keranjang');

            const btn = document.getElementById('btnCart' + id);
            if (btn) btn.classList.add('in-cart');
        }

        // ── HAPUS ITEM ──
        function hapusItem(id) {
            keranjang = keranjang.filter(i => i.id !== id);
            renderKeranjang();
            updateBadge();
            const btn = document.getElementById('btnCart' + id);
            if (btn) btn.classList.remove('in-cart');
        }

        // ── UBAH QTY ──
        function ubahQty(id, delta) {
            const item = keranjang.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) {
                hapusItem(id);
                return;
            }
            if (item.qty > item.stok) item.qty = item.stok;
            renderKeranjang();
            updateBadge();
        }

        // ── HITUNG TOTAL ──
        function hitungTotal() {
            const sub = keranjang.reduce((s, i) => s + i.harga * i.qty, 0);
            const pajak = Math.round(sub * 0.11);
            return {
                sub,
                pajak,
                total: sub + pajak
            };
        }

        // ── RENDER SIDEBAR KERANJANG ──
        function renderKeranjang() {
            const isiEl = document.getElementById('cartIsinya');
            const kosongEl = document.getElementById('cartKosong');
            const footerEl = document.getElementById('cartFooter');
            const jmlEl = document.getElementById('cartJumlah');

            const totalItem = keranjang.reduce((s, i) => s + i.qty, 0);
            jmlEl.textContent = '(' + totalItem + ' item)';

            if (keranjang.length === 0) {
                isiEl.innerHTML = '';
                kosongEl.style.display = 'block';
                footerEl.style.display = 'none';
                return;
            }

            kosongEl.style.display = 'none';
            footerEl.style.display = 'block';

            isiEl.innerHTML = keranjang.map(item => `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.nama}" class="cart-item-img">
                <div class="cart-item-info">
                    <div class="cart-item-tipe">${item.tipe} · ${item.jenis}</div>
                    <div class="cart-item-name">${item.nama}</div>
                    <div class="cart-item-price">${formatRp(item.harga * item.qty)}</div>
                    <div class="cart-qty">
                        <button class="qty-btn" onclick="ubahQty(${item.id}, -1)">−</button>
                        <span class="qty-num">${item.qty}</span>
                        <button class="qty-btn" onclick="ubahQty(${item.id}, 1)">+</button>
                        <span style="font-size:0.65rem;color:var(--muted);margin-left:4px;">/ ${item.stok}</span>
                    </div>
                </div>
                <button class="cart-item-del" onclick="hapusItem(${item.id})">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
        `).join('');

            const {
                sub,
                pajak,
                total
            } = hitungTotal();
            document.getElementById('cartSubtotal').textContent = formatRp(sub);
            document.getElementById('cartPajak').textContent = formatRp(pajak);
            document.getElementById('cartTotal').textContent = formatRp(total);
        }

        // ── UPDATE BADGE HEADER ──
        function updateBadge() {
            const total = keranjang.reduce((s, i) => s + i.qty, 0);
            const badge = document.getElementById('cartBadge');
            if (!badge) return;
            badge.textContent = total;
            badge.classList.toggle('visible', total > 0);
        }

        // ── BUKA / TUTUP SIDEBAR ──
        function bukaKeranjang() {
            document.getElementById('cartOverlay').classList.add('open');
            document.getElementById('cartSidebar').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function tutupKeranjang() {
            document.getElementById('cartOverlay').classList.remove('open');
            document.getElementById('cartSidebar').classList.remove('open');
            document.body.style.overflow = '';
        }

        // ── BUKA MODAL KONFIRMASI ──
        // Isi ringkasan + masukkan JSON ke hidden input sebelum submit
        function bukaKonfirmasi() {
            if (keranjang.length === 0) return;

            tutupKeranjang();

            // Isi ringkasan order di modal
            const {
                sub,
                pajak,
                total
            } = hitungTotal();

            document.getElementById('konfirmasiOrderList').innerHTML = keranjang.map(item => `
            <div class="order-item">
                <div>
                    <div class="order-item-name">${item.nama}</div>
                    <div class="order-item-qty">
                        ${item.tipe} &nbsp;·&nbsp; ${formatRp(item.harga)} × ${item.qty} unit
                    </div>
                </div>
                <div class="order-item-price">${formatRp(item.harga * item.qty)}</div>
            </div>
        `).join('');

            document.getElementById('konfSubtotal').textContent = formatRp(sub);
            document.getElementById('konfPajak').textContent = formatRp(pajak);
            document.getElementById('konfTotal').textContent = formatRp(total);

            // ★ Masukkan data keranjang sebagai JSON ke hidden input ★
            // Controller akan decode ini dan loop insert ke DB
            document.getElementById('inputKeranjangItems').value = JSON.stringify(
                keranjang.map(i => ({
                    id: i.id,
                    harga: i.harga,
                    qty: i.qty
                }))
            );

            if (!modalKonfirmasi) {
                modalKonfirmasi = new bootstrap.Modal(document.getElementById('modalKonfirmasiKeranjang'));
            }
            modalKonfirmasi.show();
        }

        // ── SUBMIT FORM KERANJANG KE CONTROLLER ──
        function submitKeranjang() {
            if (keranjang.length === 0) {
                showToast('Keranjang kosong!', true);
                return;
            }

            // Isi hidden input dengan data keranjang sebagai JSON
            const itemsJson = JSON.stringify(
                keranjang.map(i => ({
                    id: i.id,
                    harga: i.harga,
                    qty: i.qty
                }))
            );

            document.getElementById('inputKeranjangItems').value = itemsJson;

            // Pastikan isi sudah benar baru submit
            const form = document.getElementById('formKeranjangCheckout');
            if (form) {
                form.submit();
            }
        }

        // ── TOAST ──
        let toastTimer;

        function showToast(msg, isError = false) {
            const el = document.getElementById('toastEV');
            const icon = document.getElementById('toastIcon');
            document.getElementById('toastMsg').textContent = msg;
            icon.className = isError ?
                'bi bi-exclamation-circle-fill toast-ev-icon' :
                'bi bi-bag-check-fill toast-ev-icon';
            el.style.borderColor = isError ? '#ff6b6b' : 'var(--fire)';
            el.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => el.classList.remove('show'), 2800);
        }
    </script>

</body>

</html>
