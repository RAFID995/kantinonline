<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Kantin Online</title>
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
            --table-head-bg: #e3f1ea;
            --table-row-hover: #eef8f3;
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
            --table-head-bg: #2b363c;
            --table-row-hover: #2b363c;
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
            flex-wrap: wrap; gap: .5rem;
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

        .btn-cetak {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
        }
        .btn-outline-secondary { border-radius: 10px; }

        /* ===== SUMMARY CARDS ===== */
        .summary-card {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.4rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            height: 100%;
            transition: background .2s ease;
        }
        .summary-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: var(--accent, #198754);
        }
        .summary-card.c-blue  { --accent: #0d6efd; }
        .summary-card.c-green { --accent: #198754; }
        .summary-card .summary-watermark {
            position: absolute;
            right: -8px; bottom: -14px;
            font-size: 5rem;
            color: var(--accent, #198754);
            opacity: .10;
            transform: rotate(-12deg);
            pointer-events: none;
        }
        .summary-icon {
            position: relative;
            width: 50px; height: 50px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: .8rem;
        }
        .summary-label { position: relative; font-size: .8rem; color: var(--text-muted); margin-bottom: .2rem; }
        .summary-value { position: relative; font-size: 1.5rem; font-weight: 700; color: var(--text-main); margin: 0; }
        .bg-icon-green  { background: #d1f2e5; color: #198754; }
        .bg-icon-blue   { background: #cfe2ff; color: #0d6efd; }
        [data-theme="dark"] .bg-icon-green { background: #24402f; }
        [data-theme="dark"] .bg-icon-blue  { background: #1f3552; }

        /* ===== FILTER TANGGAL ===== */
        .filter-panel {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.1rem 1.3rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            border-left: 5px solid #198754;
            margin-bottom: 1.5rem;
            transition: background .2s ease;
        }
        .filter-panel label {
            font-size: .78rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: .3rem;
        }
        .filter-panel .form-control {
            border-radius: 10px;
            border: 1.5px solid var(--input-border);
            font-size: .88rem;
            background: var(--input-bg);
            color: var(--text-main);
        }
        .filter-panel .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 .2rem rgba(25,135,84,.2);
            background: var(--input-bg);
            color: var(--text-main);
        }
        [data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }
        .btn-filter-terapkan {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
        }
        .btn-filter-reset { border-radius: 10px; }

        /* ===== PANEL / TABLE ===== */
        .panel {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.6rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            transition: background .2s ease;
        }
        .panel::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, #198754, #20c997);
        }
        .table {
            color: var(--text-main);
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-main);
            --bs-table-border-color: var(--border-color);
        }
        [data-theme="dark"] .table {
            --bs-table-bg: var(--bg-card);
            --bs-table-color: var(--text-main);
            --bs-table-striped-bg: #2b363c;
            --bs-table-hover-bg: var(--table-row-hover);
            --bs-table-hover-color: var(--text-main);
        }
        .table thead th {
            background: var(--table-head-bg);
            color: #198754;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .4px;
            border: none;
            padding: .85rem 1rem;
            white-space: nowrap;
        }
        [data-theme="dark"] .table thead th { color: #20c997; }
        .table tbody td {
            vertical-align: middle;
            padding: .85rem 1rem;
            font-size: .9rem;
            border-color: var(--border-color);
            color: var(--text-main);
        }
        .table tbody tr { border-bottom: 1px solid var(--border-color); }
        .table tbody tr:hover { background: var(--table-row-hover); }

        .badge-no {
            background: #d1f2e5;
            color: #198754;
            font-weight: 600;
            border-radius: 8px;
            padding: .35rem .65rem;
            font-size: .8rem;
        }
        [data-theme="dark"] .badge-no { background: #24402f; }
        .produk-list { list-style: none; padding: 0; margin: 0; }
        .produk-list li { font-size: .85rem; color: var(--text-main); padding: .1rem 0; }
        .produk-list li b { color: #198754; }
        [data-theme="dark"] .produk-list li b { color: #20c997; }
        .harga-text { font-weight: 700; color: #198754; }
        [data-theme="dark"] .harga-text { color: #20c997; }
        .tanggal-text { color: var(--text-muted); font-size: .85rem; }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--text-muted);
            border: 2px dashed var(--border-color);
            border-radius: 14px;
        }
        .empty-state i { font-size: 2.2rem; margin-bottom: .5rem; display: block; }
        .no-date-result { display: none; text-align: center; padding: 2rem 1rem; color: var(--text-muted); }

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
            <a class="nav-link" href="/admin/pesanan"><i class="bi bi-receipt"></i> Pesanan</a>
            <a class="nav-link active" href="/admin/laporan"><i class="bi bi-bar-chart-fill"></i> Laporan</a>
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
                    <h5 class="page-title">Laporan Penjualan</h5>
                    <div class="page-subtitle d-none d-sm-block">Riwayat pesanan yang sudah selesai</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="/admin/laporan/cetak" target="_blank" class="btn btn-cetak btn-sm text-white px-3">
                    <i class="bi bi-printer-fill me-1"></i> <span class="d-none d-sm-inline">Cetak Laporan</span>
                </a>
                <a href="/admin/dashboard" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> <span class="d-none d-sm-inline">Kembali</span>
                </a>
            </div>
        </div>

        <div class="content-body">

            <?php
                $totalTransaksi = is_array($laporan) ? count($laporan) : 0;
                $totalPendapatan = 0;
                if (!empty($laporan)) {
                    foreach ($laporan as $lp) {
                        $totalPendapatan += $lp['total_harga'] ?? 0;
                    }
                }
            ?>

            <!-- RINGKASAN -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="summary-card c-blue">
                        <i class="bi bi-receipt-cutoff summary-watermark"></i>
                        <div class="summary-icon bg-icon-blue"><i class="bi bi-receipt-cutoff"></i></div>
                        <div class="summary-label">Total Transaksi</div>
                        <h4 class="summary-value" id="valTotalTransaksi"><?= $totalTransaksi ?></h4>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="summary-card c-green">
                        <i class="bi bi-cash-stack summary-watermark"></i>
                        <div class="summary-icon bg-icon-green"><i class="bi bi-cash-stack"></i></div>
                        <div class="summary-label">Total Pendapatan</div>
                        <h4 class="summary-value" id="valTotalPendapatan">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>

            <?php if (!empty($laporan)): ?>
            <!-- FILTER TANGGAL -->
            <div class="filter-panel">
                <div class="row g-2 align-items-end">
                    <div class="col-6 col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date" id="filterDari" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date" id="filterSampai" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" id="btnTerapkanFilter" class="btn btn-filter-terapkan btn-sm w-100">
                            <i class="bi bi-funnel-fill me-1"></i> Terapkan
                        </button>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" id="btnResetFilter" class="btn btn-outline-secondary btn-filter-reset btn-sm w-100">Reset</button>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- TABEL -->
            <div class="panel">
                <?php if (empty($laporan)): ?>
                    <div class="empty-state">
                        <i class="bi bi-bar-chart"></i>
                        Belum ada laporan penjualan.
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0" id="tabelLaporan">
                        <thead>
                            <tr>
                                <th style="width:110px;">ID Pesanan</th>
                                <th>Produk yang Dibeli</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($laporan as $p): ?>
                            <?php $tglRow = date('Y-m-d', strtotime($p['created_at'])); ?>
                            <tr class="row-laporan" data-tanggal="<?= $tglRow ?>" data-total="<?= (int)($p['total_harga'] ?? 0) ?>">
                                <td><span class="badge-no">#<?= $p['id_pesanan'] ?? $p['id'] ?></span></td>
                                <td>
                                    <ul class="produk-list">
                                        <?php
                                        $db = \Config\Database::connect();
                                        $items = $db->table('detail_pesanan')
                                                    ->join('produk', 'produk.id = detail_pesanan.produk_id')
                                                    ->where('pesanan_id', $p['id'] ?? $p['id_pesanan'])
                                                    ->get()->getResultArray();

                                        if (!empty($items)) {
                                            foreach ($items as $item) {
                                                echo "<li>• {$item['nama_produk']} <b>(x{$item['jumlah']})</b></li>";
                                            }
                                        } else {
                                            echo "<span class='text-muted'>Tidak ada produk</span>";
                                        }
                                        ?>
                                    </ul>
                                </td>
                                <td class="harga-text">Rp <?= number_format($p['total_harga'] ?? 0, 0, ',', '.') ?></td>
                                <td class="tanggal-text"><?= $p['created_at'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="no-date-result" id="noDateResult">
                        <i class="bi bi-calendar-x" style="font-size:2rem; display:block; margin-bottom:.5rem;"></i>
                        Tidak ada transaksi pada rentang tanggal ini.
                    </div>
                </div>
                <?php endif; ?>
            </div>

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

        // Filter tanggal (client-side) + update ringkasan otomatis
        const btnTerapkan = document.getElementById('btnTerapkanFilter');
        const btnReset = document.getElementById('btnResetFilter');
        if (btnTerapkan) {
            const rows = document.querySelectorAll('.row-laporan');
            const noDateResult = document.getElementById('noDateResult');
            const valTotalTransaksi = document.getElementById('valTotalTransaksi');
            const valTotalPendapatan = document.getElementById('valTotalPendapatan');

            function formatRupiah(angka) {
                return 'Rp ' + angka.toLocaleString('id-ID');
            }

            function terapkanFilter() {
                const dari = document.getElementById('filterDari').value;
                const sampai = document.getElementById('filterSampai').value;
                let visibleCount = 0;
                let totalPendapatanFiltered = 0;

                rows.forEach(row => {
                    const tgl = row.dataset.tanggal;
                    let match = true;
                    if (dari && tgl < dari) match = false;
                    if (sampai && tgl > sampai) match = false;

                    row.style.display = match ? '' : 'none';
                    if (match) {
                        visibleCount++;
                        totalPendapatanFiltered += parseInt(row.dataset.total || 0, 10);
                    }
                });

                noDateResult.style.display = visibleCount === 0 ? 'block' : 'none';
                valTotalTransaksi.textContent = visibleCount;
                valTotalPendapatan.textContent = formatRupiah(totalPendapatanFiltered);
            }

            btnTerapkan.addEventListener('click', terapkanFilter);
            btnReset.addEventListener('click', function () {
                document.getElementById('filterDari').value = '';
                document.getElementById('filterSampai').value = '';
                terapkanFilter();
            });
        }

        // ===== DARK MODE: terapkan tema tersimpan dari halaman lain =====
        const savedTheme = localStorage.getItem('admin_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</body>
</html>