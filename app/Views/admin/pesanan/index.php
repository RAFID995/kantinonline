<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan - Kantin Online</title>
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
            --input-bg: #fff;
            --input-border: #b9cdc4;
            --order-header-bg: #eef8f3;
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
            --input-bg: #2b363c;
            --input-border: #4a5a63;
            --order-header-bg: #2b363c;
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
            transition: background-color .2s ease;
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
            top: 0; left: 0;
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
        .sidebar .nav-link.active { background: #fff; color: #198754; font-weight: 600; }
        [data-theme="dark"] .sidebar .nav-link.active { background: #232c31; color: #20c997; }
        .sidebar .nav-link.text-warning-custom { color: #ffc107; }
        .sidebar .nav-link.logout-link { color: #ffdada; }
        .sidebar .nav-link.logout-link:hover { background: rgba(220,53,69,.2); color: #fff; }
        .sidebar hr { border-color: rgba(255,255,255,.15); }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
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
        .btn-toggle-sidebar {
            display: none;
            border: none;
            background: #e3f1ea;
            color: #198754;
            width: 40px; height: 40px;
            border-radius: 10px;
            align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .content-body { padding: 2rem; }

        /* ===== FILTER TABS ===== */
        .filter-tabs {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .filter-tab {
            border: 1.5px solid var(--input-border);
            background: var(--bg-card);
            color: var(--text-muted);
            padding: .45rem 1rem;
            border-radius: 30px;
            font-size: .84rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: var(--shadow-card);
            transition: all .15s ease;
            display: flex; align-items: center; gap: 6px;
        }
        .filter-tab .count {
            background: #e3f1ea;
            color: #198754;
            border-radius: 20px;
            padding: .05rem .5rem;
            font-size: .74rem;
        }
        [data-theme="dark"] .filter-tab .count { background: #24402f; color: #20c997; }
        .filter-tab:hover { border-color: #198754; }
        .filter-tab.active {
            background: linear-gradient(135deg, #198754, #20c997);
            border-color: transparent;
            color: #fff;
        }
        .filter-tab.active .count { background: rgba(255,255,255,.25); color: #fff; }

        /* ===== ORDER CARD ===== */
        .order-card {
            position: relative;
            background: var(--bg-card);
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            margin-bottom: 1.2rem;
            overflow: hidden;
            border: 1.5px solid var(--border-color);
            border-left: 5px solid var(--accent, #198754);
            transition: background .2s ease;
        }
        .order-card[data-status="Menunggu"]   { --accent: #ffc107; }
        .order-card[data-status="Diproses"]   { --accent: #0d6efd; }
        .order-card[data-status="Selesai"]    { --accent: #198754; }
        .order-card[data-status="Dibatalkan"] { --accent: #dc3545; }
        .order-header {
            padding: 1rem 1.4rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: .5rem;
            background: var(--order-header-bg);
            border-bottom: 1.5px solid var(--border-color);
        }
        .order-id {
            font-weight: 700;
            color: #198754;
            font-size: .95rem;
        }
        [data-theme="dark"] .order-id { color: #20c997; }
        .order-student {
            font-size: .85rem;
            color: var(--text-muted);
        }
        .order-body {
            padding: 1.2rem 1.4rem;
        }
        .order-items {
            list-style: none;
            padding: 0;
            margin: 0 0 .6rem;
        }
        .order-items li {
            font-size: .88rem;
            color: var(--text-main);
            padding: .2rem 0;
            display: flex;
            justify-content: space-between;
        }
        .order-items li b { color: #198754; }
        [data-theme="dark"] .order-items li b { color: #20c997; }
        .order-total {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--text-main);
            border-top: 1.5px dashed var(--border-color);
            padding-top: .6rem;
            margin-top: .4rem;
        }

        .badge-status {
            font-weight: 600;
            border-radius: 20px;
            padding: .4rem .8rem;
            font-size: .76rem;
        }
        .status-menunggu  { background: #fff3cd; color: #b88700; }
        .status-diproses  { background: #cfe2ff; color: #0d6efd; }
        .status-selesai   { background: #d1f2e5; color: #198754; }
        .status-dibatalkan{ background: #f8d7da; color: #dc3545; }
        [data-theme="dark"] .status-menunggu  { background: #45391a; color: #ffc107; }
        [data-theme="dark"] .status-diproses  { background: #1f3552; color: #6ea8fe; }
        [data-theme="dark"] .status-selesai   { background: #24402f; color: #20c997; }
        [data-theme="dark"] .status-dibatalkan{ background: #4a2a2e; color: #f08a94; }

        .badge-bayar-sudah { background: #d1f2e5; color: #198754; }
        .badge-bayar-belum { background: #ffe8cc; color: #d17b00; }
        [data-theme="dark"] .badge-bayar-sudah { background: #24402f; color: #20c997; }
        [data-theme="dark"] .badge-bayar-belum { background: #45331a; color: #ffa94d; }

        .alasan-note {
            background: #fdf2f2;
            border-left: 3px solid #dc3545;
            padding: .5rem .8rem;
            border-radius: 8px;
            font-size: .82rem;
            color: #842029;
            margin-top: .6rem;
        }
        [data-theme="dark"] .alasan-note {
            background: #3a2426;
            color: #f0a3a9;
        }

        .order-actions {
            background: var(--order-header-bg);
            border-top: 1.5px solid var(--border-color);
            padding: 1rem 1.4rem;
        }
        .form-label-sm {
            font-size: .78rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: .3rem;
        }
        .form-select-sm, .form-control-sm {
            border-radius: 8px;
            background: var(--input-bg);
            color: var(--text-main);
            border: 1.5px solid var(--input-border);
        }
        .form-select-sm:focus, .form-control-sm:focus {
            background: var(--input-bg);
            color: var(--text-main);
            border-color: #198754;
            box-shadow: 0 0 0 .2rem rgba(25,135,84,.2);
        }
        .form-select-sm option {
            background: var(--input-bg);
            color: var(--text-main);
        }
        .btn-update {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
        }
        .btn-cetak-struk {
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-hapus-riwayat {
            border-radius: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-muted);
            background: var(--bg-card);
            border: 2px dashed var(--border-color);
            border-radius: 16px;
        }
        .empty-state i { font-size: 2.4rem; margin-bottom: .5rem; display: block; }
        .no-filter-result {
            display: none;
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--text-muted);
            background: var(--bg-card);
            border: 2px dashed var(--border-color);
            border-radius: 16px;
        }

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
            <i class="bi bi-shop"></i>
            <div>
                Kantin Online
                <div style="font-size:.65rem; font-weight:400; opacity:.8;">SMK Muh 4 Yogyakarta</div>
            </div>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="/admin/dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="nav-link" href="/admin/kategori"><i class="bi bi-tags-fill"></i> Kategori</a>
            <a class="nav-link" href="/admin/produk"><i class="bi bi-box-seam-fill"></i> Produk</a>
            <a class="nav-link active" href="/admin/pesanan"><i class="bi bi-receipt"></i> Pesanan</a>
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
                    <h5 class="page-title">Manajemen Pesanan</h5>
                    <div class="page-subtitle d-none d-sm-block">Pesanan masuk dari siswa</div>
                </div>
            </div>
            <a href="/admin/dashboard" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left"></i> <span class="d-none d-sm-inline">Kembali</span>
            </a>
        </div>

        <div class="content-body">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success py-2 rounded-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 rounded-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= session()->getFlashdata('error') ?></span>
                </div>
            <?php endif; ?>

            <?php if (empty($pesanan)): ?>
                <div class="empty-state">
                    <i class="bi bi-receipt"></i>
                    Belum ada pesanan masuk.
                </div>
            <?php else: ?>

                <?php
                    // Hitung jumlah per status dari data $pesanan yang sudah ada (tanpa query tambahan)
                    $countPerStatus = ['Menunggu' => 0, 'Diproses' => 0, 'Selesai' => 0, 'Dibatalkan' => 0];
                    foreach ($pesanan as $pp) {
                        $st = $pp['status_pesanan'] ?? $pp['status'] ?? 'Menunggu';
                        if (isset($countPerStatus[$st])) $countPerStatus[$st]++;
                    }
                ?>

                <!-- FILTER TABS -->
                <div class="filter-tabs">
                    <div class="filter-tab active" data-filter="semua">
                        Semua <span class="count"><?= count($pesanan) ?></span>
                    </div>
                    <div class="filter-tab" data-filter="Menunggu">
                        Menunggu <span class="count"><?= $countPerStatus['Menunggu'] ?></span>
                    </div>
                    <div class="filter-tab" data-filter="Diproses">
                        Diproses <span class="count"><?= $countPerStatus['Diproses'] ?></span>
                    </div>
                    <div class="filter-tab" data-filter="Selesai">
                        Selesai <span class="count"><?= $countPerStatus['Selesai'] ?></span>
                    </div>
                    <div class="filter-tab" data-filter="Dibatalkan">
                        Dibatalkan <span class="count"><?= $countPerStatus['Dibatalkan'] ?></span>
                    </div>
                </div>

                <?php foreach ($pesanan as $p): ?>
                <?php
                    $statusSkarang = !empty($p['status_pesanan']) ? $p['status_pesanan'] : (!empty($p['status']) ? $p['status'] : 'Menunggu');
                    $statusClassMap = [
                        'Menunggu'   => 'status-menunggu',
                        'Diproses'   => 'status-diproses',
                        'Selesai'    => 'status-selesai',
                        'Dibatalkan' => 'status-dibatalkan',
                    ];
                    $statusClass = $statusClassMap[$statusSkarang] ?? 'status-menunggu';

                    if (!empty($p['status_pembayaran'])) {
                        $bayarStatus = $p['status_pembayaran'];
                    } elseif ($statusSkarang == 'Selesai') {
                        $bayarStatus = 'Sudah Dibayar';
                    } else {
                        $bayarStatus = 'Belum Dibayar';
                    }
                    $bayarClass = ($bayarStatus == 'Sudah Dibayar') ? 'badge-bayar-sudah' : 'badge-bayar-belum';

                    // Form update hanya disembunyikan kalau KEDUANYA sudah final: Selesai + Sudah Dibayar
                    $sudahFinal = ($statusSkarang == 'Selesai' && $bayarStatus == 'Sudah Dibayar');
                ?>
                <div class="order-card" data-status="<?= esc($statusSkarang) ?>">

                    <!-- HEADER -->
                    <div class="order-header">
                        <div>
                            <div class="order-id"><i class="bi bi-receipt-cutoff me-1"></i> Pesanan #<?= $p['id_pesanan'] ?? $p['id'] ?></div>
                            <div class="order-student"><i class="bi bi-person-fill me-1"></i><?= esc($p['nama_siswa'] ?? 'Siswa') ?></div>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge-status <?= $statusClass ?>"><?= esc($statusSkarang) ?></span>
                            <span class="badge-status <?= $bayarClass ?>"><?= esc($bayarStatus) ?></span>
                        </div>
                    </div>

                    <!-- BODY: rincian item -->
                    <div class="order-body">
                        <ul class="order-items">
                            <?php
                            $db = \Config\Database::connect();
                            $items = $db->table('detail_pesanan')
                                        ->join('produk', 'produk.id = detail_pesanan.produk_id')
                                        ->where('pesanan_id', $p['id'] ?? $p['id_pesanan'])
                                        ->get()->getResultArray();

                            if (!empty($items)) {
                                foreach ($items as $item) {
                                    echo "<li><span>{$item['nama_produk']}</span> <b>x{$item['jumlah']}</b></li>";
                                }
                            } else {
                                echo "<li class='text-muted'>Tidak ada rincian</li>";
                            }
                            ?>
                        </ul>

                        <?php if ($statusSkarang == 'Dibatalkan' && !empty($p['alasan_batal'])): ?>
                            <div class="alasan-note">
                                <b>Alasan pembatalan:</b> <?= esc($p['alasan_batal']) ?>
                            </div>
                        <?php endif; ?>

                        <div class="order-total d-flex justify-content-between">
                            <span>Total</span>
                            <span>Rp <?= number_format($p['total_harga'] ?? 0, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- ACTIONS -->
                    <div class="order-actions">
                        <?php if (!$sudahFinal): ?>
                        <form action="/admin/pesanan/update-status/<?= $p['id'] ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label class="form-label-sm">Status Pesanan</label>
                                    <select name="status_pesanan" class="form-select form-select-sm status-select" data-id="<?= $p['id'] ?>" required>
                                        <option value="Menunggu" <?= ($statusSkarang == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="Diproses" <?= ($statusSkarang == 'Diproses') ? 'selected' : '' ?>>Diproses</option>
                                        <option value="Selesai" <?= ($statusSkarang == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                                        <option value="Dibatalkan" <?= ($statusSkarang == 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
                                    </select>
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label-sm">Status Pembayaran</label>
                                    <select name="status_pembayaran" class="form-select form-select-sm" required>
                                        <option value="Belum Dibayar" <?= ($bayarStatus == 'Belum Dibayar') ? 'selected' : '' ?>>Belum Dibayar</option>
                                        <option value="Sudah Dibayar" <?= ($bayarStatus == 'Sudah Dibayar') ? 'selected' : '' ?>>Sudah Dibayar</option>
                                    </select>
                                </div>

                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-update btn-sm w-100 text-white">
                                        <i class="bi bi-check2"></i> Update
                                    </button>
                                </div>
                            </div>

                            <div id="alasan-box-<?= $p['id'] ?>" class="alasan-container mt-2" style="display: <?= ($statusSkarang == 'Dibatalkan') ? 'block' : 'none' ?>;">
                                <input type="text" name="alasan_batal" class="form-control form-control-sm" placeholder="Tulis alasan pembatalan..." value="<?= esc($p['alasan_batal'] ?? '') ?>">
                            </div>
                        </form>
                        <?php endif; ?>

                        <?php if ($statusSkarang == 'Selesai'): ?>
                            <a href="/admin/pesanan/struk/<?= $p['id'] ?>" target="_blank" class="btn btn-outline-success btn-cetak-struk btn-sm w-100 mt-2">
                                <i class="bi bi-printer-fill me-1"></i> Cetak Struk
                            </a>
                        <?php endif; ?>

                        <?php if ($statusSkarang == 'Selesai' || $statusSkarang == 'Dibatalkan'): ?>
                            <form action="/admin/pesanan/delete/<?= $p['id'] ?>" method="post" class="mt-2">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-danger btn-hapus-riwayat btn-sm w-100" onclick="return confirm('Yakin ingin menghapus riwayat pesanan ini?')">
                                    <i class="bi bi-trash3 me-1"></i> Hapus Pesanan
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                </div>
                <?php endforeach; ?>

                <div class="no-filter-result" id="noFilterResult">
                    <i class="bi bi-filter-circle" style="font-size:2rem; display:block; margin-bottom:.5rem;"></i>
                    Tidak ada pesanan dengan status ini.
                </div>

            <?php endif; ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle (mobile)
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const btnToggle = document.getElementById('btnToggleSidebar');
        function openSidebar() { sidebar.classList.add('show'); overlay.classList.add('show'); }
        function closeSidebar() { sidebar.classList.remove('show'); overlay.classList.remove('show'); }
        btnToggle.addEventListener('click', () => {
            sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });
        overlay.addEventListener('click', closeSidebar);

        // Toggle kotak alasan pembatalan (fungsi asli, tidak diubah)
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let alasanBox = document.getElementById('alasan-box-' + id);
                if (this.value === 'Dibatalkan') {
                    alasanBox.style.display = 'block';
                    alasanBox.querySelector('input').setAttribute('required', 'required');
                } else {
                    alasanBox.style.display = 'none';
                    alasanBox.querySelector('input').removeAttribute('required');
                }
            });
        });

        // Filter tab status pesanan
        const filterTabs = document.querySelectorAll('.filter-tab');
        const orderCards = document.querySelectorAll('.order-card');
        const noFilterResult = document.getElementById('noFilterResult');

        filterTabs.forEach(tab => {
            tab.addEventListener('click', function () {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;
                let visibleCount = 0;

                orderCards.forEach(card => {
                    const match = (filter === 'semua') || (card.dataset.status === filter);
                    card.style.display = match ? '' : 'none';
                    if (match) visibleCount++;
                });

                if (noFilterResult) {
                    noFilterResult.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });

        // ===== DARK MODE: terapkan tema tersimpan dari halaman lain =====
        const savedTheme = localStorage.getItem('admin_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</body>
</html>