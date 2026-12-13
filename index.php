<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>INDOMARET</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,500;8..60,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #faf9f5;
            --sidebar-bg: #f4f2ea;
            --card-bg: #ffffff;
            --border: #e8e6dc;
            --border-strong: #d6d3c4;
            --text-main: #29261b;
            --text-sub: #6f6d63;
            --accent: #c96442;
            --accent-hover: #b5573a;
            --accent-soft: #f4e9e2;
            --item-bg: #ffffff;
            --item-hover: #f5f4ee;
            --overlay-bg: rgba(41, 38, 27, 0.42);
            --shadow: 0 2px 8px rgba(41, 38, 27, 0.05), 0 8px 24px rgba(41, 38, 27, 0.04);
            --sidebar-shadow: 4px 0 24px rgba(41, 38, 27, 0.14);
            --sidebar-width: 300px;
            --header-height: 52px;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg-color: #262624;
                --sidebar-bg: #20201e;
                --card-bg: #30302e;
                --border: #3d3d3a;
                --border-strong: #52514d;
                --text-main: #f0eee6;
                --text-sub: #a8a69b;
                --accent: #d97757;
                --accent-hover: #e48a6b;
                --accent-soft: #3d332e;
                --item-bg: #2a2a28;
                --item-hover: #353532;
                --overlay-bg: rgba(0, 0, 0, 0.62);
                --shadow: 0 2px 8px rgba(0, 0, 0, 0.2), 0 8px 24px rgba(0, 0, 0, 0.2);
                --sidebar-shadow: 4px 0 24px rgba(0, 0, 0, 0.45);
            }
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-color);
            height: 100vh;
            height: 100dvh;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            overflow: hidden;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        /* HEADER */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--header-height);
            background-color: var(--bg-color);
            border-bottom: 1px solid var(--border);
            display: grid;
            grid-template-columns: 48px 1fr 48px;
            align-items: center;
            padding: 0 8px;
            z-index: 100;
        }

        .header-left {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .hamburger-btn {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: var(--card-bg);
            color: var(--text-main);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .hamburger-btn:hover {
            background: var(--item-hover);
            border-color: var(--border-strong);
            color: var(--accent);
        }

        .hamburger-btn:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .active-menu-title {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 20px;
            font-weight: 600;
            line-height: 1.2;
            color: var(--text-main);
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            padding: 0 8px;
        }

        /* IKON ANIMASI PENUNJUK KE HAMBURGER */
        .menu-hint-pointer {
            position: fixed;
            top: 11px;
            left: 88px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--accent);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 999px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
            z-index: 260;
            pointer-events: none;
            opacity: 0;
            transform: translateX(0);
            transition: opacity 0.35s ease, transform 0.35s ease;
        }

        .menu-hint-pointer.show {
            opacity: 1;
            animation: pointLeftPulse 1.1s ease-in-out infinite;
        }

        .menu-hint-pointer.hide {
            opacity: 0;
            transform: translateX(8px);
            animation: none;
        }

        @keyframes pointLeftPulse {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(-7px); }
        }

        /* BACKDROP SIDEBAR */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: var(--overlay-bg);
            z-index: 190;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        body.sidebar-open .sidebar-backdrop {
            opacity: 1;
            visibility: visible;
        }

        /* SIDEBAR STRUCTURE */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            max-width: 88vw;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            box-shadow: var(--sidebar-shadow);
            display: flex;
            flex-direction: column;
            z-index: 200;
            transform: translateX(-100%);
            transition: transform 0.28s cubic-bezier(0.2, 0.7, 0.2, 1);
        }

        body.sidebar-open .sidebar {
            transform: translateX(0);
        }

        .sidebar-header {
            height: var(--header-height);
            padding: 0 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .sidebar-brand {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 18px;
            font-weight: 600;
            color: var(--text-main);
        }

        .sidebar-close-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid transparent;
            background: transparent;
            color: var(--text-sub);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .sidebar-close-btn:hover {
            background: var(--item-hover);
            color: var(--text-main);
        }

        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding: 14px 12px 20px 12px;
        }

        /* MENU CATEGORY & LIST STYLING */
        .menu-section {
            margin-bottom: 20px;
        }

        .menu-section:last-child {
            margin-bottom: 4px;
        }

        .menu-category-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--accent);
            margin: 4px 6px 8px 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .menu-category-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
            opacity: 0.8;
        }

        .menu-grid {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            text-decoration: none;
            background: var(--item-bg);
            color: var(--text-main);
            padding: 9.5px 12px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            line-height: 1.35;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: all 0.18s ease;
            position: relative;
            cursor: pointer;
        }

        .menu-icon {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            color: var(--text-sub);
            transition: color 0.18s ease;
        }

        .menu-item span {
            flex: 1;
            text-align: left;
        }

        .menu-item .arrow {
            flex-shrink: 0;
            width: 14px;
            height: 14px;
            color: var(--text-sub);
            opacity: 0.5;
            transition: all 0.18s ease;
        }

        .menu-item:hover {
            background: var(--item-hover);
            border-color: var(--border-strong);
            transform: translateX(2px);
        }

        .menu-item:hover .menu-icon,
        .menu-item:hover .arrow {
            color: var(--accent);
            opacity: 1;
        }

        .menu-item.active {
            background: var(--accent-soft);
            border-color: var(--accent);
            color: var(--accent);
            font-weight: 600;
        }

        .menu-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            bottom: 20%;
            width: 3px;
            background-color: var(--accent);
            border-radius: 0 3px 3px 0;
        }

        .menu-item.active .menu-icon,
        .menu-item.active .arrow {
            color: var(--accent);
            opacity: 1;
        }

        .menu-item:active {
            transform: scale(0.99);
        }

        .menu-item:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .sidebar-footer {
            flex-shrink: 0;
            text-align: center;
            font-size: 10.5px;
            color: var(--text-sub);
            padding: 12px;
            border-top: 1px solid var(--border);
            letter-spacing: 0.5px;
            background-color: var(--sidebar-bg);
        }

        /* AREA KONTEN UTAMA */
        .main-content {
            position: fixed;
            top: var(--header-height);
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--bg-color);
            overflow: hidden;
        }

        .content-frame {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
            background-color: var(--bg-color);
        }

        .content-frame.is-hidden,
        .dashboard-view.is-hidden {
            display: none;
        }

        /* DESAIN BERANDA */
        .dashboard-view {
            width: 100%;
            height: 100%;
            overflow-y: auto;
            padding: 24px 20px;
            display: flex;
            justify-content: center;
            position: relative;
        }

        .dashboard-container {
            width: 100%;
            max-width: 840px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            z-index: 2;
        }

        .bg-glow {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201, 100, 66, 0.12) 0%, rgba(0, 0, 0, 0) 70%);
            top: -50px;
            right: -50px;
            pointer-events: none;
            animation: pulseGlow 8s ease-in-out infinite alternate;
            z-index: 1;
        }

        @keyframes pulseGlow {
            0% { transform: scale(1) translate(0, 0); opacity: 0.6; }
            100% { transform: scale(1.2) translate(-20px, 20px); opacity: 1; }
        }

        .announcement-box {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: var(--shadow);
            animation: fadeInSlideUp 0.65s ease-out;
        }

        .announcement-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .announcement-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--accent);
            animation: pulseDot 1.5s infinite;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
        }

        .announcement-text-box {
            width: 100%;
            min-height: 90px;
            background: var(--bg-color);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            color: var(--text-main);
            font-family: inherit;
            font-size: 13.5px;
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .quick-access-section {
            animation: fadeInSlideUp 0.8s ease-out;
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-sub);
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .quick-access-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }

        .quick-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-main);
            box-shadow: var(--shadow);
            transition: all 0.2s ease;
            cursor: pointer;
            min-width: 0;
        }

        .quick-card:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        .quick-card-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--accent-soft);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .quick-card-title {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
        }

        @keyframes fadeInSlideUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* OVERLAY ANIMASI LOADING IFRAME */
        .iframe-loading {
            position: absolute;
            inset: 0;
            background-color: var(--bg-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            z-index: 20;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: all 0.2s ease;
        }

        .iframe-loading.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .spinner {
            width: 32px;
            height: 32px;
            border: 3px solid var(--border-strong);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-sub);
        }

        @media (max-width: 600px) {
            .quick-access-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="header-left">
            <button
                type="button"
                class="hamburger-btn"
                id="hamburgerBtn"
                aria-label="Buka atau tutup menu sidebar"
                aria-expanded="false"
                aria-controls="sidebar"
            >
                <svg width="19" height="19" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <line x1="3" y1="5.5" x2="17" y2="5.5" />
                    <line x1="3" y1="10" x2="17" y2="10" />
                    <line x1="3" y1="14.5" x2="17" y2="14.5" />
                </svg>
            </button>
        </div>
        <div class="active-menu-title" id="activeMenuTitle">Beranda</div>
        <div></div>
    </header>

    <!-- IKON ANIMASI PENUNJUK KE HAMBURGER -->
    <div class="menu-hint-pointer" id="menuHintPointer" aria-hidden="true">
        <svg width="15" height="15" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 10H5" />
            <path d="M9.5 5.5L5 10l4.5 4.5" />
        </svg>
        <span>Lihat Menu Lainnya</span>
    </div>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="sidebar" aria-label="Menu Navigasi">
        <div class="sidebar-header">
            <div class="sidebar-brand">Indomaret Web Apps</div>
            <button
                type="button"
                class="sidebar-close-btn"
                id="sidebarCloseBtn"
                aria-label="Tutup sidebar"
            >
                <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <line x1="5" y1="5" x2="15" y2="15" />
                    <line x1="15" y1="5" x2="5" y2="15" />
                </svg>
            </button>
        </div>

        <div class="sidebar-body">
            <!-- GROUP 1: JARINGAN INTERNET PUBLIK -->
            <div class="menu-section">
                <div class="menu-category-title">Jaringan Internet Publik</div>
                <nav class="menu-grid">
                    <a href="#dashboard" data-dashboard="true" class="menu-item active">
                        <!-- Beranda: Rumah -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span>Beranda</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                    <a href="cek_harga.php" target="contentFrame" class="menu-item">
                        <!-- Cek Harga Produk: Tag Harga -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        <span>Cek Harga Produk</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                    <a href="scan_itt.php" target="contentFrame" class="menu-item">
                        <!-- Scan ITT PJR: Barcode Scanner -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><line x1="7" y1="9" x2="7" y2="15"/><line x1="10.5" y1="8" x2="10.5" y2="16"/><line x1="14" y1="9" x2="14" y2="15"/><line x1="17" y1="8" x2="17" y2="16"/></svg>
                        <span>Scan ITT PJR</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                    <a href="qr_code.php" target="contentFrame" class="menu-item">
                        <!-- Buat QR Code: QR Code -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3z"/><path d="M17 17h4v4h-4z"/><path d="M14 20h3"/></svg>
                        <span>Buat QR Code</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                    <a href="pos_manualan.php" target="contentFrame" class="menu-item">
                        <!-- POS Kasir Manualan: Kalkulator Kasir / Struk -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/><line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="16" y2="18"/></svg>
                        <span>POS Kasir Manualan</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                    <a href="sales_harian.php" target="contentFrame" class="menu-item">
                        <!-- Laporan Sales Harian: Grafik Batang -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="3" y1="20" x2="21" y2="20"/></svg>
                        <span>Laporan Sales Harian</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>
                    <a href="sales_palmur.php" target="contentFrame" class="menu-item">
                        <!-- Laporan Paling Murah: Persen / Diskon Promo -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="9" y1="15" x2="15" y2="9"/><circle cx="9.5" cy="9.5" r="1"/><circle cx="14.5" cy="14.5" r="1"/></svg>
                        <span>Laporan Paling Murah</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>                    
                </nav>
            </div>

            <!-- GROUP 2: JARINGAN INTERNET LOKAL -->
            <div class="menu-section">
                <div class="menu-category-title">Jaringan Internet Lokal</div>
                <nav class="menu-grid">
                    <a href="stock_opname.php" target="contentFrame" class="menu-item">
                        <!-- Stock Opname: Checklist Inventaris -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3h6v3H9z"/><polyline points="9 12 11 14 15 10"/><line x1="9" y1="17" x2="15" y2="17"/></svg>
                        <span>Stock Opname</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></svg>
                    </a>                 
                    <a href="http://192.168.137.1:3000/index2.html" target="_blank" class="menu-item external-link">
                        <!-- Rekap Kas POS: External App Grid Icon -->
                        <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span>Rekap Kas POS.NET</span>
                        <!-- External Link Icon -->
                        <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                </nav>
            </div>
        </div>

        <div class="sidebar-footer">- &copy H.A.Y -</div>
    </aside>

    <main class="main-content">
        <!-- HALAMAN UTAMA / BERANDA -->
        <section class="dashboard-view" id="dashboardView" aria-label="Beranda Pengumuman">
            <div class="bg-glow"></div>

            <div class="dashboard-container">
                <div class="announcement-box">
                    <div class="announcement-header">
                        <span class="announcement-badge">
                            <span class="badge-dot"></span> Informasi
                        </span>
                    </div>
                    <div class="announcement-text-box" id="announcementText">&#10• 10/12/2026 - Update Data Produk</div>
                </div>

                <div class="quick-access-section">
                    <div class="section-title">Akses Cepat Menu</div>
                    <div class="quick-access-grid">
                        <div class="quick-card" onclick="openMenuByUrl('cek_harga.php', 'Cek Harga Produk')">
                            <div class="quick-card-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            </div>
                            <div class="quick-card-title">Cek Harga Produk</div>
                        </div>

                        <div class="quick-card" onclick="openMenuByUrl('stock_opname.php', 'Stock Opname')">
                            <div class="quick-card-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3h6v3H9z"/><polyline points="9 12 11 14 15 10"/><line x1="9" y1="17" x2="15" y2="17"/></svg>
                            </div>
                            <div class="quick-card-title">Stock Opname</div>
                        </div>

                        <div class="quick-card" onclick="openMenuByUrl('sales_harian.php', 'Laporan Sales Harian')">
                            <div class="quick-card-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="3" y1="20" x2="21" y2="20"/></svg>
                            </div>
                            <div class="quick-card-title">Laporan Sales Harian</div>
                        </div>

                        <div class="quick-card" onclick="openMenuByUrl('sales_palmur.php', 'Laporan Paling Murah')">
                            <div class="quick-card-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="9" y1="15" x2="15" y2="9"/><circle cx="9.5" cy="9.5" r="1"/><circle cx="14.5" cy="14.5" r="1"/></svg>
                            </div>
                            <div class="quick-card-title">Laporan Paling Murah</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ANIMASI LOADING SAAT MEMUAT MENU DI IFRAME -->
        <div class="iframe-loading" id="iframeLoading" aria-live="polite">
            <div class="spinner" aria-hidden="true"></div>
            <div class="loading-text" id="loadingText">Memuat halaman...</div>
        </div>

        <iframe
            name="contentFrame"
            id="contentFrame"
            class="content-frame is-hidden"
            src="about:blank"
            title="Konten Halaman Menu"
        ></iframe>
    </main>

    <script>
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');
        const menuHintPointer = document.getElementById('menuHintPointer');
        const activeMenuTitle = document.getElementById('activeMenuTitle');
        const dashboardView = document.getElementById('dashboardView');
        const contentFrame = document.getElementById('contentFrame');
        const iframeLoading = document.getElementById('iframeLoading');
        const loadingText = document.getElementById('loadingText');
        const menuItems = document.querySelectorAll('.menu-item');

        const LAST_MENU_STORAGE_KEY = 'indomaret_last_opened_menu_v1';

        let hintDismissed = false;

        function saveLastMenu(state) {
            try {
                localStorage.setItem(LAST_MENU_STORAGE_KEY, JSON.stringify(state));
            } catch (err) {
                // Abaikan jika storage penuh atau diblokir browser
            }
        }

        function getLastMenu() {
            try {
                const raw = localStorage.getItem(LAST_MENU_STORAGE_KEY);
                return raw ? JSON.parse(raw) : null;
            } catch (err) {
                return null;
            }
        }

        function dismissMenuHint() {
            if (hintDismissed) return;
            hintDismissed = true;
            menuHintPointer.classList.remove('show');
            menuHintPointer.classList.add('hide');
        }

        function setSidebarOpen(isOpen) {
            document.body.classList.toggle('sidebar-open', isOpen);
            hamburgerBtn.setAttribute('aria-expanded', String(isOpen));
            if (isOpen) {
                dismissMenuHint();
            }
        }

        function showLoading(label) {
            loadingText.textContent = 'Memuat ' + label + '...';
            iframeLoading.classList.add('active');
        }

        function hideLoading() {
            iframeLoading.classList.remove('active');
        }

        function setActiveMenuItem(matcherFn) {
            menuItems.forEach(function (item) {
                if (matcherFn(item)) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        }

        function openDashboard(shouldSave = true) {
            setActiveMenuItem(function (item) {
                return item.dataset.dashboard === 'true';
            });
            activeMenuTitle.textContent = 'Beranda';
            hideLoading();
            contentFrame.classList.add('is-hidden');
            contentFrame.setAttribute('src', 'about:blank');
            dashboardView.classList.remove('is-hidden');

            if (shouldSave) {
                saveLastMenu({
                    isDashboard: true,
                    url: '#dashboard',
                    label: 'Beranda'
                });
            }
        }

        function openMenuByUrl(url, label, shouldSave = true) {
            setActiveMenuItem(function (item) {
                return item.getAttribute('href') === url;
            });

            activeMenuTitle.textContent = label;
            dashboardView.classList.add('is-hidden');
            contentFrame.classList.remove('is-hidden');
            showLoading(label);
            contentFrame.setAttribute('src', url);

            if (shouldSave) {
                saveLastMenu({
                    isDashboard: false,
                    url: url,
                    label: label
                });
            }
        }

        function restoreLastMenu() {
            const saved = getLastMenu();
            if (!saved || saved.isDashboard) {
                openDashboard(false);
                return;
            }

            const matchedItem = Array.from(menuItems).find(function (item) {
                return item.getAttribute('href') === saved.url && item.dataset.dashboard !== 'true';
            });

            if (matchedItem && !matchedItem.classList.contains('external-link')) {
                const label = saved.label || matchedItem.querySelector('span').textContent.trim();
                openMenuByUrl(saved.url, label, false);
            } else {
                openDashboard(false);
            }
        }

        window.addEventListener('DOMContentLoaded', function () {
            restoreLastMenu();

            setTimeout(function () {
                if (!hintDismissed && !document.body.classList.contains('sidebar-open')) {
                    menuHintPointer.classList.add('show');
                }
            }, 350);

            setTimeout(dismissMenuHint, 6500);
        });

        hamburgerBtn.addEventListener('click', function () {
            const isOpen = document.body.classList.contains('sidebar-open');
            setSidebarOpen(!isOpen);
        });

        sidebarCloseBtn.addEventListener('click', function () {
            setSidebarOpen(false);
        });

        sidebarBackdrop.addEventListener('click', function () {
            setSidebarOpen(false);
        });

        contentFrame.addEventListener('load', function () {
            const currentSrc = contentFrame.getAttribute('src') || '';
            if (currentSrc && currentSrc !== 'about:blank') {
                hideLoading();
            }
        });

        menuItems.forEach(function (link) {
            link.addEventListener('click', function (e) {
                dismissMenuHint();

                // Jika link eksternal (terbuka di tab baru)
                if (this.getAttribute('target') === '_blank') {
                    setSidebarOpen(false);
                    return; // Biarkan peramban membuka tab baru secara standar
                }

                e.preventDefault();

                const url = this.getAttribute('href');
                const isDashboard = this.dataset.dashboard === 'true';
                const label = this.querySelector('span').textContent.trim();
                setSidebarOpen(false);

                if (isDashboard) {
                    openDashboard(true);
                } else {
                    openMenuByUrl(url, label, true);
                }
            });
        });
    </script>
</body>
</html>
