<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin - Kantin Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-body: #e0d5e8;
            --bg-card: #ffffff;
            --text-main: #212529;
            --text-muted: #5f6b73;
            --border-color: #cdbbd8;
            --topbar-bg: rgba(255,255,255,.88);
            --shadow-card: 0 6px 18px rgba(74,15,82,.16);
            --motif: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%23ab47bc' stop-opacity='.38'/%3E%3Cstop offset='1' stop-color='%230d6efd' stop-opacity='.18'/%3E%3C/linearGradient%3E%3ClinearGradient id='b' x1='1' y1='1' x2='0' y2='0'%3E%3Cstop offset='0' stop-color='%237b1fa2' stop-opacity='.22'/%3E%3Cstop offset='1' stop-color='%23e91e8c' stop-opacity='.16'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M0 0H760C700 150 560 200 420 270C270 345 120 330 0 440Z'/%3E%3Cpath fill='url(%23b)' d='M1600 1000H860C930 870 1060 835 1190 775C1340 705 1480 720 1600 610Z'/%3E%3Cpath fill='%237b1fa2' fill-opacity='.10' d='M1600 0H1280C1320 110 1440 140 1600 120Z'/%3E%3Cg fill='none' stroke='%237b1fa2' stroke-opacity='.30' stroke-width='1.6'%3E%3Cpath d='M0 330C210 250 390 450 630 360S1010 140 1260 240 1510 340 1600 270'/%3E%3Cpath d='M0 380C210 300 390 500 630 410S1010 190 1260 290 1510 390 1600 320'/%3E%3Cpath d='M0 430C210 350 390 550 630 460S1010 240 1260 340 1510 440 1600 370'/%3E%3Cpath d='M0 760C240 690 420 880 700 800S1080 620 1320 700 1520 820 1600 770'/%3E%3Cpath d='M0 810C240 740 420 930 700 850S1080 670 1320 750 1520 870 1600 820'/%3E%3C/g%3E%3Cg fill='none' stroke='%230d6efd' stroke-opacity='.20' stroke-width='1.4'%3E%3Ccircle cx='1320' cy='250' r='60'/%3E%3Ccircle cx='1320' cy='250' r='100'/%3E%3Ccircle cx='1320' cy='250' r='145'/%3E%3Ccircle cx='260' cy='820' r='50'/%3E%3Ccircle cx='260' cy='820' r='90'/%3E%3Ccircle cx='260' cy='820' r='135'/%3E%3C/g%3E%3Cg fill='%237b1fa2' fill-opacity='.25'%3E%3Ccircle cx='900' cy='120' r='5'/%3E%3Ccircle cx='960' cy='160' r='3'/%3E%3Ccircle cx='1010' cy='110' r='4'/%3E%3Ccircle cx='520' cy='640' r='4'/%3E%3Ccircle cx='580' cy='690' r='6'/%3E%3Ccircle cx='1450' cy='560' r='4'/%3E%3C/g%3E%3C/svg%3E");
        }
        [data-theme="dark"] {
            --bg-body: #0a070c;
            --bg-card: #271f2c;
            --text-main: #e9ecef;
            --text-muted: #b0a8b6;
            --border-color: #4a3d52;
            --topbar-bg: rgba(39,31,44,.88);
            --shadow-card: 0 6px 18px rgba(0,0,0,.55);
            --motif: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%23ab47bc' stop-opacity='.24'/%3E%3Cstop offset='1' stop-color='%230d6efd' stop-opacity='.20'/%3E%3C/linearGradient%3E%3ClinearGradient id='b' x1='1' y1='1' x2='0' y2='0'%3E%3Cstop offset='0' stop-color='%237b1fa2' stop-opacity='.26'/%3E%3Cstop offset='1' stop-color='%23e91e8c' stop-opacity='.14'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M0 0H760C700 150 560 200 420 270C270 345 120 330 0 440Z'/%3E%3Cpath fill='url(%23b)' d='M1600 1000H860C930 870 1060 835 1190 775C1340 705 1480 720 1600 610Z'/%3E%3Cpath fill='%23c77dff' fill-opacity='.10' d='M1600 0H1280C1320 110 1440 140 1600 120Z'/%3E%3Cg fill='none' stroke='%23c77dff' stroke-opacity='.28' stroke-width='1.6'%3E%3Cpath d='M0 330C210 250 390 450 630 360S1010 140 1260 240 1510 340 1600 270'/%3E%3Cpath d='M0 380C210 300 390 500 630 410S1010 190 1260 290 1510 390 1600 320'/%3E%3Cpath d='M0 430C210 350 390 550 630 460S1010 240 1260 340 1510 440 1600 370'/%3E%3Cpath d='M0 760C240 690 420 880 700 800S1080 620 1320 700 1520 820 1600 770'/%3E%3Cpath d='M0 810C240 740 420 930 700 850S1080 670 1320 750 1520 870 1600 820'/%3E%3C/g%3E%3Cg fill='none' stroke='%236ea8fe' stroke-opacity='.24' stroke-width='1.4'%3E%3Ccircle cx='1320' cy='250' r='60'/%3E%3Ccircle cx='1320' cy='250' r='100'/%3E%3Ccircle cx='1320' cy='250' r='145'/%3E%3Ccircle cx='260' cy='820' r='50'/%3E%3Ccircle cx='260' cy='820' r='90'/%3E%3Ccircle cx='260' cy='820' r='135'/%3E%3C/g%3E%3Cg fill='%23ffffff' fill-opacity='.30'%3E%3Ccircle cx='900' cy='120' r='5'/%3E%3Ccircle cx='960' cy='160' r='3'/%3E%3Ccircle cx='1010' cy='110' r='4'/%3E%3Ccircle cx='520' cy='640' r='4'/%3E%3Ccircle cx='580' cy='690' r='6'/%3E%3Ccircle cx='1450' cy='560' r='4'/%3E%3C/g%3E%3C/svg%3E");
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
                radial-gradient(circle at 20% 100%, rgba(171,71,188,.40) 0, transparent 55%),
                radial-gradient(rgba(255,255,255,.07) 1.2px, transparent 1.2px),
                linear-gradient(180deg, #3a0c42 0%, #7b1fa2 100%);
            background-size: auto, 18px 18px, auto;
            position: fixed;
            top: 0; left: 0;
            padding: 1.5rem 1rem;
            z-index: 200;
            transition: transform .25s ease;
        }
        [data-theme="dark"] .sidebar {
            background:
                radial-gradient(circle at 20% 100%, rgba(171,71,188,.25) 0, transparent 55%),
                radial-gradient(rgba(255,255,255,.05) 1.2px, transparent 1.2px),
                linear-gradient(180deg, #240728 0%, #5c1680 100%);
            background-size: auto, 18px 18px, auto;
        }
        .sidebar .brand {
            display: flex; align-items: center; gap: 10px;
            color: #fff; font-weight: 700; font-size: 1.1rem;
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
            display: flex; align-items: center; gap: 10px;
            transition: all .15s ease;
        }
        .sidebar .nav-link i { font-size: 1.05rem; width: 20px; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar .nav-link.active { background: #fff; color: #7b1fa2; font-weight: 600; }
        [data-theme="dark"] .sidebar .nav-link.active { background: #271f2c; color: #c77dff; }
        .sidebar .nav-link.logout-link { color: #ffdada; }
        .sidebar .nav-link.logout-link:hover { background: rgba(220,53,69,.2); color: #fff; }
        .sidebar hr { border-color: rgba(255,255,255,.15); }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 150;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content { margin-left: 250px; }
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
            display: flex; justify-content: space-between; align-items: center;
            gap: 1rem;
        }
        .topbar .page-title { font-weight: 700; color: var(--text-main); margin: 0; }
        .topbar .page-subtitle { font-size: .85rem; color: var(--text-muted); }
        .admin-avatar {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #7b1fa2, #ab47bc);
            color: #fff;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(171,71,188,.3);
        }
        .btn-toggle-sidebar {
            display: none;
            border: none;
            background: #f3e5f8;
            color: #7b1fa2;
            width: 40px; height: 40px;
            border-radius: 10px;
            align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* ===== DARK MODE TOGGLE ===== */
        .btn-dark-toggle {
            border: 1px solid #d6b3e6;
            background: #f3e5f8;
            color: #7b1fa2;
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
        .btn-dark-toggle:hover { background: #e9d2f0; }
        [data-theme="dark"] .btn-dark-toggle {
            background: #352c3b;
            border-color: #5a4a64;
            color: #ffc107;
        }
        [data-theme="dark"] .btn-dark-toggle:hover { background: #443a4b; }

        .content-body { padding: 2rem; }

        /* ===== WELCOME BANNER ===== */
        .welcome-banner {
            background:
                radial-gradient(rgba(255,255,255,.14) 1.5px, transparent 1.5px),
                linear-gradient(120deg, #3a0c42, #7b1fa2 60%, #ab47bc 140%);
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
            box-shadow: 0 10px 25px rgba(123,31,162,.35);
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
            background: var(--accent, #7b1fa2);
        }
        .stat-card .stat-watermark {
            position: absolute;
            right: -8px; bottom: -14px;
            font-size: 5.2rem;
            color: var(--accent, #7b1fa2);
            opacity: .10;
            transform: rotate(-12deg);
            pointer-events: none;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(0,0,0,.18);
        }
        .stat-card.c-purple { --accent: #7b1fa2; }
        .stat-card.c-blue   { --accent: #0d6efd; }
        .stat-card.c-green  { --accent: #198754; }
        .stat-icon {
            position: relative;
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin-bottom: .9rem;
        }
        .stat-label { position: relative; font-size: .82rem; color: var(--text-muted); margin-bottom: .2rem; }
        .stat-value { position: relative; font-size: 1.8rem; font-weight: 700; color: var(--text-main); margin: 0; }

        .bg-icon-purple { background: #f3e5f8; color: #7b1fa2; }
        .bg-icon-green  { background: #d1f2e5; color: #198754; }
        .bg-icon-blue   { background: #cfe2ff; color: #0d6efd; }
        [data-theme="dark"] .bg-icon-purple { background: #3d2552; }
        [data-theme="dark"] .bg-icon-green  { background: #24402f; }
        [data-theme="dark"] .bg-icon-blue   { background: #1f3552; }

        /* ===== QUICK ACTIONS ===== */
        .panel-title {
            font-weight: 700;
            font-size: .98rem;
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 1rem;
            color: var(--text-main);
        }
        .panel-title i { color: #7b1fa2; }
        [data-theme="dark"] .panel-title i { color: #c77dff; }
        .quick-actions {
            display: flex;
            gap: .7rem;
            flex-wrap: wrap;
        }
        .quick-action-btn {
            flex: 1;
            min-width: 180px;
            background: var(--bg-card);
            border: 1.5px solid var(--border-color);
            border-left: 5px solid #7b1fa2;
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
            background: #f3e5f8;
            border-color: #c9a0dc;
            border-left-color: #7b1fa2;
            color: #7b1fa2;
            transform: translateY(-2px);
        }
        [data-theme="dark"] .quick-action-btn:hover {
            background: #352c3b;
            border-color: #5c1680;
            border-left-color: #c77dff;
            color: #c77dff;
        }
        .quick-action-btn i {
            width: 34px; height: 34px;
            background: #f3e5f8;
            color: #7b1fa2;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        [data-theme="dark"] .quick-action-btn i { background: #3d2552; }

        /* ===== INFO PANEL ===== */
        .panel {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            transition: background .2s ease;
        }
        .panel::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, #7b1fa2, #ab47bc);
        }
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .info-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: .6rem 0;
            border-bottom: 1px solid var(--border-color);
            font-size: .88rem;
            color: var(--text-main);
        }
        .info-list li:last-child { border-bottom: none; }
        .info-list li i { color: #7b1fa2; }
        [data-theme="dark"] .info-list li i { color: #c77dff; }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 0 0 30px rgba(0,0,0,.25); }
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
            <i class="bi bi-shield-lock-fill"></i>
            <div>
                Super Admin
                <div style="font-size:.65rem; font-weight:400; opacity:.8;">Kantin Online</div>
            </div>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="/superadmin/dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="nav-link" href="/superadmin/users"><i class="bi bi-people-fill"></i> Kelola Akun</a>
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
                    <h5 class="page-title">Dashboard Super Admin</h5>
                    <div class="page-subtitle d-none d-sm-block">Kelola seluruh akun pengguna sistem</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn-dark-toggle" id="btnDarkToggle" title="Toggle Dark Mode">
                    <i class="bi bi-moon-stars-fill" id="iconDarkToggle"></i>
                </button>
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold" style="font-size:.9rem; color: var(--text-main);">Super Admin</div>
                    <div class="text-muted" style="font-size:.75rem;"><?= date('d F Y') ?></div>
                </div>
                <div class="admin-avatar">S</div>
            </div>
        </div>

        <div class="content-body">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success py-2 rounded-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>

            <!-- WELCOME BANNER -->
            <?php
                $jamSekarang = (int) date('H');
                $sapaan = $jamSekarang < 11 ? 'Selamat pagi' : ($jamSekarang < 15 ? 'Selamat siang' : ($jamSekarang < 18 ? 'Selamat sore' : 'Selamat malam'));
            ?>
            <div class="welcome-banner">
                <div>
                    <h4><?= $sapaan ?>, Super Admin 👋</h4>
                    <p>Pantau dan kelola seluruh akun admin kantin & siswa dari sini.</p>
                </div>
                <div class="badge-today">
                    <i class="bi bi-calendar3"></i> <?= date('d F Y') ?>
                </div>
            </div>

            <!-- STAT CARDS -->
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="stat-card c-purple">
                        <i class="bi bi-person-badge-fill stat-watermark"></i>
                        <div class="stat-icon bg-icon-purple"><i class="bi bi-person-badge-fill"></i></div>
                        <div class="stat-label">Total Admin Kantin</div>
                        <h3 class="stat-value"><?= $totalAdmin ?></h3>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card c-blue">
                        <i class="bi bi-mortarboard-fill stat-watermark"></i>
                        <div class="stat-icon bg-icon-blue"><i class="bi bi-mortarboard-fill"></i></div>
                        <div class="stat-label">Total Siswa</div>
                        <h3 class="stat-value"><?= $totalSiswa ?></h3>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card c-green">
                        <i class="bi bi-people-fill stat-watermark"></i>
                        <div class="stat-icon bg-icon-green"><i class="bi bi-people-fill"></i></div>
                        <div class="stat-label">Total Seluruh Akun</div>
                        <h3 class="stat-value"><?= $totalAdmin + $totalSiswa ?></h3>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="mt-4">
                <div class="panel-title"><i class="bi bi-lightning-charge-fill"></i> Aksi Cepat</div>
                <div class="quick-actions">
                    <a href="/superadmin/users/create" class="quick-action-btn">
                        <i class="bi bi-person-plus-fill"></i> Tambah Akun Baru
                    </a>
                    <a href="/superadmin/users" class="quick-action-btn">
                        <i class="bi bi-people-fill"></i> Lihat Semua Akun
                    </a>
                </div>
            </div>

            <!-- INFO PANEL -->
            <div class="row mt-4 g-3">
                <div class="col-12">
                    <div class="panel">
                        <div class="panel-title"><i class="bi bi-info-circle-fill"></i> Tentang Role Super Admin</div>
                        <ul class="info-list">
                            <li><i class="bi bi-check-circle-fill"></i> Dapat menambah, mengedit, dan menghapus akun Admin Kantin</li>
                            <li><i class="bi bi-check-circle-fill"></i> Dapat menambah, mengedit, dan menghapus akun Siswa</li>
                            <li><i class="bi bi-check-circle-fill"></i> Akun Super Admin tidak dapat dikelola melalui panel ini demi keamanan sistem</li>
                        </ul>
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

        const savedTheme = localStorage.getItem('superadmin_theme') || 'light';
        applyTheme(savedTheme);

        btnDarkToggle.addEventListener('click', () => {
            const currentTheme = htmlEl.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('superadmin_theme', newTheme);
            applyTheme(newTheme);
        });
    </script>
</body>
</html>