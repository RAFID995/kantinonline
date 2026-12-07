<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kantin Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-body: #d3e3dc;
            --bg-card: #ffffff;
            --text-main: #212529;
            --text-muted: #5f6b73;
            --border-color: #b9cdc4;
            --topbar-bg: rgba(255,255,255,.88);
            --shadow-card: 0 6px 18px rgba(15,81,50,.14);
            --motif: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%2320c997' stop-opacity='.38'/%3E%3Cstop offset='1' stop-color='%236f42c1' stop-opacity='.20'/%3E%3C/linearGradient%3E%3ClinearGradient id='b' x1='1' y1='1' x2='0' y2='0'%3E%3Cstop offset='0' stop-color='%230d6efd' stop-opacity='.20'/%3E%3Cstop offset='1' stop-color='%2320c997' stop-opacity='.22'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M0 0H760C700 150 560 200 420 270C270 345 120 330 0 440Z'/%3E%3Cpath fill='url(%23b)' d='M1600 1000H860C930 870 1060 835 1190 775C1340 705 1480 720 1600 610Z'/%3E%3Cpath fill='%23198754' fill-opacity='.10' d='M1600 0H1280C1320 110 1440 140 1600 120Z'/%3E%3Cg fill='none' stroke='%23198754' stroke-opacity='.30' stroke-width='1.6'%3E%3Cpath d='M0 330C210 250 390 450 630 360S1010 140 1260 240 1510 340 1600 270'/%3E%3Cpath d='M0 380C210 300 390 500 630 410S1010 190 1260 290 1510 390 1600 320'/%3E%3Cpath d='M0 430C210 350 390 550 630 460S1010 240 1260 340 1510 440 1600 370'/%3E%3Cpath d='M0 760C240 690 420 880 700 800S1080 620 1320 700 1520 820 1600 770'/%3E%3Cpath d='M0 810C240 740 420 930 700 850S1080 670 1320 750 1520 870 1600 820'/%3E%3C/g%3E%3Cg fill='none' stroke='%236f42c1' stroke-opacity='.22' stroke-width='1.4'%3E%3Ccircle cx='1320' cy='250' r='60'/%3E%3Ccircle cx='1320' cy='250' r='100'/%3E%3Ccircle cx='1320' cy='250' r='145'/%3E%3Ccircle cx='260' cy='820' r='50'/%3E%3Ccircle cx='260' cy='820' r='90'/%3E%3Ccircle cx='260' cy='820' r='135'/%3E%3C/g%3E%3Cg fill='%23198754' fill-opacity='.25'%3E%3Ccircle cx='900' cy='120' r='5'/%3E%3Ccircle cx='960' cy='160' r='3'/%3E%3Ccircle cx='1010' cy='110' r='4'/%3E%3Ccircle cx='520' cy='640' r='4'/%3E%3Ccircle cx='580' cy='690' r='6'/%3E%3Ccircle cx='1450' cy='560' r='4'/%3E%3C/g%3E%3C/svg%3E");
        }
        [data-theme="dark"] {
            --bg-body: #070a0b;
            --bg-card: #232c31;
            --text-main: #e9ecef;
            --text-muted: #a8b1b7;
            --border-color: #3a4850;
            --topbar-bg: rgba(35,44,49,.88);
            --shadow-card: 0 6px 18px rgba(0,0,0,.55);
            --motif: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%2320c997' stop-opacity='.22'/%3E%3Cstop offset='1' stop-color='%236f42c1' stop-opacity='.26'/%3E%3C/linearGradient%3E%3ClinearGradient id='b' x1='1' y1='1' x2='0' y2='0'%3E%3Cstop offset='0' stop-color='%230d6efd' stop-opacity='.22'/%3E%3Cstop offset='1' stop-color='%2320c997' stop-opacity='.14'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M0 0H760C700 150 560 200 420 270C270 345 120 330 0 440Z'/%3E%3Cpath fill='url(%23b)' d='M1600 1000H860C930 870 1060 835 1190 775C1340 705 1480 720 1600 610Z'/%3E%3Cpath fill='%2320c997' fill-opacity='.10' d='M1600 0H1280C1320 110 1440 140 1600 120Z'/%3E%3Cg fill='none' stroke='%2320c997' stroke-opacity='.28' stroke-width='1.6'%3E%3Cpath d='M0 330C210 250 390 450 630 360S1010 140 1260 240 1510 340 1600 270'/%3E%3Cpath d='M0 380C210 300 390 500 630 410S1010 190 1260 290 1510 390 1600 320'/%3E%3Cpath d='M0 430C210 350 390 550 630 460S1010 240 1260 340 1510 440 1600 370'/%3E%3Cpath d='M0 760C240 690 420 880 700 800S1080 620 1320 700 1520 820 1600 770'/%3E%3Cpath d='M0 810C240 740 420 930 700 850S1080 670 1320 750 1520 870 1600 820'/%3E%3C/g%3E%3Cg fill='none' stroke='%23b388ff' stroke-opacity='.26' stroke-width='1.4'%3E%3Ccircle cx='1320' cy='250' r='60'/%3E%3Ccircle cx='1320' cy='250' r='100'/%3E%3Ccircle cx='1320' cy='250' r='145'/%3E%3Ccircle cx='260' cy='820' r='50'/%3E%3Ccircle cx='260' cy='820' r='90'/%3E%3Ccircle cx='260' cy='820' r='135'/%3E%3C/g%3E%3Cg fill='%23ffffff' fill-opacity='.30'%3E%3Ccircle cx='900' cy='120' r='5'/%3E%3Ccircle cx='960' cy='160' r='3'/%3E%3Ccircle cx='1010' cy='110' r='4'/%3E%3Ccircle cx='520' cy='640' r='4'/%3E%3Ccircle cx='580' cy='690' r='6'/%3E%3Ccircle cx='1450' cy='560' r='4'/%3E%3C/g%3E%3C/svg%3E");
        }

        body {
            background-color: var(--bg-body);
            background-image: var(--motif);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Segoe UI', system-ui, sans-serif;
            transition: background-color .2s ease, color .2s ease;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background:
                radial-gradient(circle at 20% 100%, rgba(32,201,151,.35) 0, transparent 55%),
                radial-gradient(rgba(255,255,255,.07) 1.2px, transparent 1.2px),
                linear-gradient(180deg, #0f5132 0%, #198754 100%);
            background-size: auto, 18px 18px, auto;
            position: fixed;
            top: 0;
            left: 0;
            padding: 1.5rem 1rem;
            z-index: 200;
            transition: transform .25s ease;
        }
        [data-theme="dark"] .sidebar {
            background:
                radial-gradient(circle at 20% 100%, rgba(32,201,151,.22) 0, transparent 55%),
                radial-gradient(rgba(255,255,255,.05) 1.2px, transparent 1.2px),
                linear-gradient(180deg, #0a2e1c 0%, #0f5132 100%);
            background-size: auto, 18px 18px, auto;
        }
        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 0 .5rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 1.2rem;
        }
        .sidebar .brand i { font-size: 1.6rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.85);
            border-radius: 10px;
            padding: .65rem 1rem;
            margin-bottom: 4px;
            font-size: .93rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all .15s ease;
        }
        .sidebar .nav-link i { font-size: 1.05rem; width: 20px; }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: #fff;
            color: #198754;
            font-weight: 600;
        }
        [data-theme="dark"] .sidebar .nav-link.active {
            background: #232c31;
            color: #20c997;
        }
        .sidebar .nav-link.text-warning-custom { color: #ffc107; }
        .sidebar .nav-link.logout-link { color: #ffdada; }
        .sidebar .nav-link.logout-link:hover {
            background: rgba(220,53,69,.2);
            color: #fff;
        }
        .sidebar hr { border-color: rgba(255,255,255,.15); }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 150;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 250px;
            padding: 0;
        }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--topbar-bg);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            border-bottom: 2px solid var(--border-color);
            box-shadow: var(--shadow-card);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .topbar .page-title { font-weight: 700; color: var(--text-main); margin: 0; }
        .topbar .page-subtitle { font-size: .85rem; color: var(--text-muted); }
        .admin-avatar {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #198754, #20c997);
            color: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(32,201,151,.3);
        }
        .btn-toggle-sidebar {
            display: none;
            border: none;
            background: #e3f1ea;
            color: #198754;
            width: 40px; height: 40px;
            border-radius: 10px;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* ===== DARK MODE TOGGLE ===== */
        .btn-dark-toggle {
            border: 1px solid #b7e4cf;
            background: #e3f1ea;
            color: #198754;
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
            cursor: pointer;
            transition: all .15s ease;
        }
        .btn-dark-toggle:hover { background: #cfe8dc; }
        [data-theme="dark"] .btn-dark-toggle {
            background: #2f3b42;
            border-color: #4a5a63;
            color: #ffc107;
        }
        [data-theme="dark"] .btn-dark-toggle:hover { background: #3a4850; }

        .content-body { padding: 2rem; }

        /* ===== WELCOME BANNER ===== */
        .welcome-banner {
            background:
                radial-gradient(rgba(255,255,255,.14) 1.5px, transparent 1.5px),
                linear-gradient(120deg, #0f5132, #198754 60%, #20c997 140%);
            background-size: 20px 20px, auto;
            border-radius: 18px;
            padding: 1.8rem 1.9rem;
            color: #fff;
            margin-bottom: 1.6rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(25,135,84,.35);
        }
        .welcome-banner::before {
            content: "";
            position: absolute;
            width: 260px; height: 260px;
            border: 28px solid rgba(255,255,255,.07);
            border-radius: 50%;
            bottom: -130px; left: 38%;
        }
        .welcome-banner::after {
            content: "";
            position: absolute;
            width: 180px; height: 180px;
            background: rgba(255,255,255,.09);
            border-radius: 50%;
            top: -60px; right: -40px;
        }
        .welcome-banner h4 { font-weight: 700; margin: 0 0 .2rem; position: relative; z-index: 1; }
        .welcome-banner p { font-size: .87rem; opacity: .9; margin: 0; position: relative; z-index: 1; }
        .welcome-banner .badge-today {
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.25);
            padding: .5rem 1rem;
            border-radius: 30px;
            font-size: .82rem;
            font-weight: 600;
            position: relative; z-index: 1;
            display: flex; align-items: center; gap: 6px;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.4rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            transition: transform .15s ease, box-shadow .15s ease, background .2s ease;
            height: 100%;
        }
        .stat-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: var(--accent, #198754);
        }
        .stat-card .stat-watermark {
            position: absolute;
            right: -8px; bottom: -14px;
            font-size: 5.2rem;
            color: var(--accent, #198754);
            opacity: .10;
            transform: rotate(-12deg);
            pointer-events: none;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(0,0,0,.18);
        }
        .stat-card.c-green  { --accent: #198754; }
        .stat-card.c-yellow { --accent: #ffc107; }
        .stat-card.c-blue   { --accent: #0d6efd; }
        .stat-card.c-purple { --accent: #6f42c1; }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin-bottom: .9rem;
            position: relative;
        }
        .stat-label { font-size: .82rem; color: var(--text-muted); margin-bottom: .2rem; position: relative; }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--text-main); margin: 0; position: relative; }

        .bg-icon-green  { background: #d1f2e5; color: #198754; }
        .bg-icon-yellow { background: #fff3cd; color: #d39e00; }
        .bg-icon-blue   { background: #cfe2ff; color: #0d6efd; }
        .bg-icon-purple { background: #e7d9f7; color: #6f42c1; }
        [data-theme="dark"] .bg-icon-green  { background: #24402f; }
        [data-theme="dark"] .bg-icon-yellow { background: #45391a; }
        [data-theme="dark"] .bg-icon-blue   { background: #1f3552; }
        [data-theme="dark"] .bg-icon-purple { background: #3d2552; }

        /* ===== QUICK ACTIONS ===== */
        .quick-actions {
            display: flex;
            gap: .7rem;
            flex-wrap: wrap;
        }
        .quick-action-btn {
            flex: 1;
            min-width: 140px;
            background: var(--bg-card);
            border: 1.5px solid var(--border-color);
            border-left: 5px solid #198754;
            border-radius: 14px;
            padding: .9rem 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: .86rem;
            box-shadow: var(--shadow-card);
            transition: all .15s ease;
        }
        .quick-action-btn:hover {
            background: #e8f6ef;
            border-color: #7fcba4;
            border-left-color: #198754;
            color: #198754;
            transform: translateY(-2px);
        }
        [data-theme="dark"] .quick-action-btn:hover {
            background: #2a3a33;
            border-color: #2f5c46;
            border-left-color: #20c997;
            color: #20c997;
        }
        .quick-action-btn i {
            width: 34px; height: 34px;
            background: #e3f1ea;
            color: #198754;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        [data-theme="dark"] .quick-action-btn i { background: #24402f; }

        /* ===== RECENT ORDERS PANEL ===== */
        .panel {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1.5px solid var(--border-color);
            box-shadow: var(--shadow-card);
            transition: background .2s ease;
        }
        .panel-title {
            font-weight: 700;
            font-size: .98rem;
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 1rem;
            color: var(--text-main);
        }
        .panel-title i { color: #198754; }
        .empty-recent {
            text-align: center;
            padding: 2.2rem 1rem;
            color: var(--text-muted);
            border: 2px dashed var(--border-color);
            border-radius: 14px;
        }
        .empty-recent i { font-size: 2.2rem; margin-bottom: .5rem; display: block; opacity: .6; }
        .empty-recent p { font-size: .87rem; margin: 0; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 0 0 30px rgba(0,0,0,.25);
            }
            .sidebar-overlay.show { display: block; }
            .main-content { margin-left: 0; }
            .btn-toggle-sidebar { display: flex; }
            .content-body { padding: 1.2rem; }
            .topbar { padding: 1rem 1.2rem; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="brand">
            <i class="bi bi-shop"></i>
            <div>
                Kantin Online
                <div style="font-size:.65rem; font-weight:400; opacity:.8;">SMK Muh 4 Yogyakarta</div>
            </div>
        </div>

        <nav class="nav flex-column">
            <a class="nav-link active" href="/admin/dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="nav-link" href="/admin/kategori"><i class="bi bi-tags-fill"></i> Kategori</a>
            <a class="nav-link" href="/admin/produk"><i class="bi bi-box-seam-fill"></i> Produk</a>
            <a class="nav-link" href="/admin/pesanan"><i class="bi bi-receipt"></i> Pesanan</a>
            <a class="nav-link" href="/admin/laporan"><i class="bi bi-bar-chart-fill"></i> Laporan</a>
            <a class="nav-link text-warning-custom" href="/admin/kantin"><i class="bi bi-gear-fill"></i> Pengaturan Kantin</a>

            <hr class="my-3">
            <a class="nav-link logout-link" href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <div class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn-toggle-sidebar" id="btnToggleSidebar">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h5 class="page-title">Dashboard Admin</h5>
                    <div class="page-subtitle d-none d-sm-block">Ringkasan aktivitas kantin hari ini</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn-dark-toggle" id="btnDarkToggle" title="Toggle Dark Mode">
                    <i class="bi bi-moon-stars-fill" id="iconDarkToggle"></i>
                </button>
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold" style="font-size:.9rem; color: var(--text-main);">Admin</div>
                    <div class="text-muted" style="font-size:.75rem;"><?= date('d F Y') ?></div>
                </div>
                <div class="admin-avatar">A</div>
            </div>
        </div>

        <div class="content-body">

            <!-- WELCOME BANNER -->
            <?php
                $jamSekarang = (int) date('H');
                $sapaan = $jamSekarang < 11 ? 'Selamat pagi' : ($jamSekarang < 15 ? 'Selamat siang' : ($jamSekarang < 18 ? 'Selamat sore' : 'Selamat malam'));
            ?>
            <div class="welcome-banner">
                <div>
                    <h4><?= $sapaan ?>, Admin 👋</h4>
                    <p>Berikut ringkasan aktivitas kantin sekolah hari ini.</p>
                </div>
                <div class="badge-today">
                    <i class="bi bi-calendar3"></i> <?= date('d F Y') ?>
                </div>
            </div>

            <!-- STAT CARDS -->
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="stat-card c-green">
                        <i class="bi bi-receipt-cutoff stat-watermark"></i>
                        <div class="stat-icon bg-icon-green"><i class="bi bi-receipt-cutoff"></i></div>
                        <div class="stat-label">Total Pesanan</div>
                        <h3 class="stat-value"><?= $total_pesanan ?></h3>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card c-yellow">
                        <i class="bi bi-hourglass-split stat-watermark"></i>
                        <div class="stat-icon bg-icon-yellow"><i class="bi bi-hourglass-split"></i></div>
                        <div class="stat-label">Pesanan Menunggu</div>
                        <h3 class="stat-value text-warning"><?= $pesanan_menunggu ?></h3>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card c-blue">
                        <i class="bi bi-box-seam stat-watermark"></i>
                        <div class="stat-icon bg-icon-blue"><i class="bi bi-box-seam"></i></div>
                        <div class="stat-label">Total Produk</div>
                        <h3 class="stat-value"><?= $total_produk ?></h3>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card c-purple">
                        <i class="bi bi-people-fill stat-watermark"></i>
                        <div class="stat-icon bg-icon-purple"><i class="bi bi-people-fill"></i></div>
                        <div class="stat-label">Total Siswa</div>
                        <h3 class="stat-value"><?= $total_siswa ?></h3>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="mt-4">
                <div class="panel-title mb-2"><i class="bi bi-lightning-charge-fill"></i> Aksi Cepat</div>
                <div class="quick-actions">
                    <a href="/admin/produk/create" class="quick-action-btn">
                        <i class="bi bi-plus-lg"></i> Tambah Produk
                    </a>
                    <a href="/admin/pesanan" class="quick-action-btn">
                        <i class="bi bi-receipt"></i> Cek Pesanan
                    </a>
                    <a href="/admin/kategori" class="quick-action-btn">
                        <i class="bi bi-tags-fill"></i> Kelola Kategori
                    </a>
                    <a href="/admin/laporan" class="quick-action-btn">
                        <i class="bi bi-bar-chart-fill"></i> Lihat Laporan
                    </a>
                </div>
            </div>

            <!-- PESANAN TERBARU (placeholder) -->
            <div class="row mt-4 g-3">
                <div class="col-12">
                    <div class="panel">
                        <div class="panel-title"><i class="bi bi-clock-history"></i> Pesanan Terbaru</div>
                        <div class="empty-recent">
                            <i class="bi bi-inbox"></i>
                            <p>Tabel pesanan terbaru bisa ditaruh di sini nanti.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const btnToggle = document.getElementById('btnToggleSidebar');

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }
        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }
        btnToggle.addEventListener('click', () => {
            sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });
        overlay.addEventListener('click', closeSidebar);

        // ===== DARK MODE =====
        const btnDarkToggle = document.getElementById('btnDarkToggle');
        const iconDarkToggle = document.getElementById('iconDarkToggle');
        const htmlEl = document.documentElement;

        function applyTheme(theme) {
            if (theme === 'dark') {
                htmlEl.setAttribute('data-theme', 'dark');
                iconDarkToggle.classList.remove('bi-moon-stars-fill');
                iconDarkToggle.classList.add('bi-sun-fill');
            } else {
                htmlEl.removeAttribute('data-theme');
                iconDarkToggle.classList.remove('bi-sun-fill');
                iconDarkToggle.classList.add('bi-moon-stars-fill');
            }
        }

        const savedTheme = localStorage.getItem('admin_theme') || 'light';
        applyTheme(savedTheme);

        btnDarkToggle.addEventListener('click', () => {
            const currentTheme = htmlEl.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('admin_theme', newTheme);
            applyTheme(newTheme);
        });
    </script>
</body>
</html>