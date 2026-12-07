<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Kantin - Kantin Online SMK Muh 4 Yogyakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-body: #d3e3dc;
            --bg-card: #ffffff;
            --text-main: #212529;
            --text-muted: #5f6b73;
            --border-color: #b9cdc4;
            --shadow-card: 0 6px 18px rgba(15,81,50,.14);
            --input-bg: #fff;
            --input-border: #b9cdc4;
            --motif: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%2320c997' stop-opacity='.38'/%3E%3Cstop offset='1' stop-color='%236f42c1' stop-opacity='.20'/%3E%3C/linearGradient%3E%3ClinearGradient id='b' x1='1' y1='1' x2='0' y2='0'%3E%3Cstop offset='0' stop-color='%230d6efd' stop-opacity='.20'/%3E%3Cstop offset='1' stop-color='%2320c997' stop-opacity='.22'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M0 0H760C700 150 560 200 420 270C270 345 120 330 0 440Z'/%3E%3Cpath fill='url(%23b)' d='M1600 1000H860C930 870 1060 835 1190 775C1340 705 1480 720 1600 610Z'/%3E%3Cpath fill='%23198754' fill-opacity='.10' d='M1600 0H1280C1320 110 1440 140 1600 120Z'/%3E%3Cg fill='none' stroke='%23198754' stroke-opacity='.30' stroke-width='1.6'%3E%3Cpath d='M0 330C210 250 390 450 630 360S1010 140 1260 240 1510 340 1600 270'/%3E%3Cpath d='M0 380C210 300 390 500 630 410S1010 190 1260 290 1510 390 1600 320'/%3E%3Cpath d='M0 430C210 350 390 550 630 460S1010 240 1260 340 1510 440 1600 370'/%3E%3Cpath d='M0 760C240 690 420 880 700 800S1080 620 1320 700 1520 820 1600 770'/%3E%3Cpath d='M0 810C240 740 420 930 700 850S1080 670 1320 750 1520 870 1600 820'/%3E%3C/g%3E%3Cg fill='none' stroke='%236f42c1' stroke-opacity='.22' stroke-width='1.4'%3E%3Ccircle cx='1320' cy='250' r='60'/%3E%3Ccircle cx='1320' cy='250' r='100'/%3E%3Ccircle cx='1320' cy='250' r='145'/%3E%3Ccircle cx='260' cy='820' r='50'/%3E%3Ccircle cx='260' cy='820' r='90'/%3E%3Ccircle cx='260' cy='820' r='135'/%3E%3C/g%3E%3Cg fill='%23198754' fill-opacity='.25'%3E%3Ccircle cx='900' cy='120' r='5'/%3E%3Ccircle cx='960' cy='160' r='3'/%3E%3Ccircle cx='1010' cy='110' r='4'/%3E%3Ccircle cx='520' cy='640' r='4'/%3E%3Ccircle cx='580' cy='690' r='6'/%3E%3Ccircle cx='1450' cy='560' r='4'/%3E%3C/g%3E%3C/svg%3E");
        }
        [data-theme="dark"] {
            --bg-body: #070a0b;
            --bg-card: #232c31;
            --text-main: #e9ecef;
            --text-muted: #a8b1b7;
            --border-color: #3a4850;
            --shadow-card: 0 6px 18px rgba(0,0,0,.55);
            --input-bg: #2b363c;
            --input-border: #4a5a63;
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

        /* ===== NAVBAR ===== */
        .navbar-kantin {
            background:
                radial-gradient(circle at 80% 100%, rgba(32,201,151,.35) 0, transparent 55%),
                radial-gradient(rgba(255,255,255,.07) 1.2px, transparent 1.2px),
                linear-gradient(135deg, #0f5132 0%, #198754 60%, #20c997 120%);
            background-size: auto, 18px 18px, auto;
            padding: .9rem 0;
            box-shadow: 0 6px 18px rgba(15,81,50,.25) !important;
        }
        [data-theme="dark"] .navbar-kantin {
            background:
                radial-gradient(circle at 80% 100%, rgba(32,201,151,.22) 0, transparent 55%),
                radial-gradient(rgba(255,255,255,.05) 1.2px, transparent 1.2px),
                linear-gradient(135deg, #0a2e1c 0%, #0f5132 60%, #14683e 120%);
            background-size: auto, 18px 18px, auto;
        }
        .navbar-kantin .navbar-brand {
            color: #fff;
            font-weight: 700;
            display: flex; align-items: center; gap: 8px;
            font-size: 1.15rem;
        }
        .navbar-kantin .navbar-brand i { font-size: 1.4rem; }
        .navbar-kantin .navbar-toggler {
            border: none;
            background: rgba(255,255,255,.15);
            padding: .4rem .6rem;
        }
        .navbar-kantin .navbar-toggler:focus { box-shadow: none; }
        .navbar-kantin .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255,255,255,0.9%29' stroke-width='2' stroke-linecap='round' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        .navbar-kantin .nav-link {
            color: rgba(255,255,255,.9) !important;
            font-weight: 500;
            font-size: .92rem;
            display: flex; align-items: center; gap: 6px;
            padding: .55rem .9rem !important;
            border-radius: 10px;
            transition: background .15s ease;
        }
        .navbar-kantin .nav-link:hover { background: rgba(255,255,255,.15); }
        .navbar-kantin .nav-link.logout-link { color: #ffdada !important; }
        .navbar-kantin .nav-link.active-menu { background: rgba(255,255,255,.18); font-weight: 700; }

        /* ===== DARK MODE TOGGLE ===== */
        .btn-dark-toggle {
            border: none;
            background: rgba(255,255,255,.15);
            color: #fff;
            width: 38px; height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            cursor: pointer;
            transition: all .15s ease;
        }
        .btn-dark-toggle:hover { background: rgba(255,255,255,.28); }

        .page-wrap { max-width: 1140px; margin: 0 auto; padding: 2rem 1rem 3rem; }

        /* ===== GREETING ===== */
        .greeting-row {
            margin-bottom: 1.2rem;
        }
        .greeting-row h3 { font-weight: 700; margin: 0; color: var(--text-main); }
        .greeting-row .sub { font-size: .85rem; color: var(--text-muted); margin-top: 2px; }

        /* ===== STATUS BANNER ===== */
        .status-banner {
            border-radius: 18px;
            padding: 1.6rem 1.7rem;
            margin-bottom: 1.8rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 10px 25px rgba(15,81,50,.3);
            position: relative;
            overflow: hidden;
        }
        .status-banner.buka {
            background:
                radial-gradient(rgba(255,255,255,.14) 1.5px, transparent 1.5px),
                linear-gradient(135deg, #0f5132, #198754 70%, #20c997 140%);
            background-size: 20px 20px, auto;
        }
        .status-banner.tutup {
            background:
                radial-gradient(rgba(255,255,255,.14) 1.5px, transparent 1.5px),
                linear-gradient(135deg, #7a1f28, #b02a37 70%, #dc3545 140%);
            background-size: 20px 20px, auto;
            box-shadow: 0 10px 25px rgba(176,42,55,.3);
        }
        .status-banner::before {
            content: "";
            position: absolute;
            width: 260px; height: 260px;
            border: 28px solid rgba(255,255,255,.07);
            border-radius: 50%;
            bottom: -130px; left: 38%;
        }
        .status-banner::after {
            content: "";
            position: absolute;
            width: 180px; height: 180px;
            background: rgba(255,255,255,.09);
            border-radius: 50%;
            top: -60px; right: -30px;
        }
        .status-banner h3 { font-weight: 700; margin: 0; color: #fff; font-size: 1.3rem; position: relative; z-index: 1; }
        .status-banner .sub { font-size: .85rem; color: rgba(255,255,255,.9); margin-top: 2px; position: relative; z-index: 1; }
        .badge-status-kantin {
            font-weight: 700;
            font-size: .95rem;
            padding: .55rem 1.1rem;
            border-radius: 30px;
            display: flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.2);
            border: 1px solid rgba(255,255,255,.25);
            color: #fff;
            position: relative; z-index: 1;
        }
        .badge-status-kantin .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #fff;
            animation: pulse 1.4s infinite;
        }
        @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: .4; } }

        /* ===== FILTER BAR ===== */
        .filter-panel {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.1rem 1.3rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            border-left: 5px solid #198754;
            margin-bottom: 1.8rem;
            transition: background .2s ease;
        }
        .filter-panel .form-select,
        .filter-panel .form-control {
            border-radius: 10px;
            border: 1.5px solid var(--input-border);
            padding: .6rem .9rem;
            background: var(--input-bg);
            color: var(--text-main);
        }
        .filter-panel .form-select:focus,
        .filter-panel .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 .2rem rgba(25,135,84,.2);
            background: var(--input-bg);
            color: var(--text-main);
        }
        .filter-panel .form-select option {
            background: var(--input-bg);
            color: var(--text-main);
        }
        .btn-cari {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
        }
        .btn-reset { border-radius: 10px; }

        /* ===== PRODUCT CARD ===== */
        .menu-card {
            position: relative;
            background: var(--bg-card);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            transition: transform .15s ease, box-shadow .15s ease, background .2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .menu-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, #198754, #20c997);
            z-index: 2;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0,0,0,.18);
        }
        .menu-thumb {
            height: 110px;
            background: linear-gradient(135deg, #d1f2e5, #cfe2ff);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        [data-theme="dark"] .menu-thumb {
            background: linear-gradient(135deg, #24402f, #1f3552);
        }
        .menu-thumb i { font-size: 2.4rem; color: #198754; opacity: .55; }
        .menu-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .menu-body {
            padding: 1.1rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .menu-kategori {
            display: inline-block;
            background: #e3e9e6;
            color: #495057;
            border: 1px solid #c9d3ce;
            font-size: .72rem;
            font-weight: 600;
            padding: .25rem .6rem;
            border-radius: 8px;
            margin-bottom: .55rem;
            width: fit-content;
        }
        [data-theme="dark"] .menu-kategori { background: #34424a; color: #d8dde0; border-color: #4a5a63; }
        .menu-nama {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text-main);
            margin-bottom: .3rem;
            line-height: 1.3;
        }
        .menu-harga {
            font-weight: 700;
            color: #198754;
            font-size: 1.05rem;
            margin-bottom: .3rem;
        }
        [data-theme="dark"] .menu-harga { color: #20c997; }
        .menu-stok {
            font-size: .78rem;
            color: var(--text-muted);
            margin-bottom: .9rem;
        }
        .menu-stok.habis { color: #dc3545; font-weight: 600; }
        .menu-stok.tipis { color: #b88700; font-weight: 600; }
        [data-theme="dark"] .menu-stok.tipis { color: #ffc107; }

        .btn-add-cart {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: .55rem;
            margin-top: auto;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
        }
        .btn-add-cart:hover { opacity: .92; }
        .btn-disabled-cart {
            border-radius: 10px;
            padding: .55rem;
            margin-top: auto;
        }

        .empty-menu {
            text-align: center;
            padding: 3rem 1rem;
            background: var(--bg-card);
            border: 2px dashed var(--border-color);
            border-radius: 18px;
            color: var(--text-muted);
        }
        .empty-menu i { font-size: 2.4rem; margin-bottom: .6rem; display: block; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-kantin shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/siswa/dashboard">
                <i class="bi bi-shop"></i> Kantin Online
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <div class="navbar-nav ms-auto flex-row gap-1 align-items-lg-center flex-wrap">
                    <a class="nav-link active-menu" href="/siswa/dashboard"><i class="bi bi-grid-1x2-fill"></i> Menu</a>
                    <a class="nav-link" href="/siswa/profil"><i class="bi bi-person-circle"></i> Profil</a>
                    <a class="nav-link" href="/siswa/cart"><i class="bi bi-cart3"></i> Keranjang</a>
                    <a class="nav-link" href="/siswa/riwayat"><i class="bi bi-clock-history"></i> Riwayat</a>
                    <button class="btn-dark-toggle" id="btnDarkToggle" title="Toggle Dark Mode">
                        <i class="bi bi-moon-stars-fill" id="iconDarkToggle"></i>
                    </button>
                    <a class="nav-link logout-link" href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="page-wrap">

        <!-- GREETING -->
        <?php
            $jamSekarang = (int) date('H');
            $sapaan = $jamSekarang < 11 ? 'Selamat pagi' : ($jamSekarang < 15 ? 'Selamat siang' : ($jamSekarang < 18 ? 'Selamat sore' : 'Selamat malam'));
        ?>
        <div class="greeting-row">
            <h3><?= $sapaan ?> 👋</h3>
            <div class="sub">Yuk pesan makan siang sebelum kehabisan</div>
        </div>

        <!-- STATUS BANNER -->
        <?php $kantinBuka = (isset($status_kantin) && $status_kantin == 'buka'); ?>
        <div class="status-banner <?= $kantinBuka ? 'buka' : 'tutup' ?>">
            <div>
                <h3>Daftar Menu Makanan &amp; Minuman</h3>
                <div class="sub">Pesan langsung dari HP-mu, ambil pas istirahat</div>
            </div>
            <div class="badge-status-kantin">
                <span class="dot"></span>
                Kantin <?= $kantinBuka ? 'BUKA' : 'TUTUP' ?>
            </div>
        </div>

        <!-- FILTER -->
        <div class="filter-panel">
            <form action="/siswa/dashboard" method="get" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($kategori as $kat): ?>
                            <option value="<?= $kat['id'] ?>" <?= (isset($selected_kategori) && $selected_kategori == $kat['id']) ? 'selected' : '' ?>>
                                <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute" style="left:14px; top:50%; transform:translateY(-50%); color:#adb5bd;"></i>
                        <input type="text" name="keyword" class="form-control ps-5" placeholder="Cari menu makanan atau minuman..." value="<?= esc($keyword ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-cari flex-fill">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="/siswa/dashboard" class="btn btn-outline-secondary btn-reset flex-fill">Reset</a>
                </div>
            </form>
        </div>

        <!-- DAFTAR PRODUK -->
        <div class="row g-3">
            <?php if (empty($produk)): ?>
                <div class="col-12">
                    <div class="empty-menu">
                        <i class="bi bi-emoji-frown"></i>
                        Menu atau makanan yang kamu cari tidak ditemukan.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($produk as $p): ?>
                <?php
                    $stok = (int) $p['stok'];
                    $stokClass = $stok <= 0 ? 'habis' : ($stok <= 5 ? 'tipis' : '');
                    $stokLabel = $stok <= 0 ? 'Stok habis' : ($stok <= 5 ? "Sisa {$stok} (segera habis)" : "Stok: {$stok}");
                ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="menu-card">
                        <div class="menu-thumb">
                            <?php if (!empty($p['gambar']) && file_exists(FCPATH . 'uploads/produk/' . $p['gambar'])): ?>
                                <img src="/uploads/produk/<?= esc($p['gambar']) ?>" alt="<?= esc($p['nama_produk']) ?>">
                            <?php else: ?>
                                <i class="bi bi-cup-hot"></i>
                            <?php endif; ?>
                        </div>
                        <div class="menu-body">
                            <span class="menu-kategori"><?= esc($p['nama_kategori'] ?? 'Umum') ?></span>
                            <div class="menu-nama"><?= esc($p['nama_produk']) ?></div>
                            <div class="menu-harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></div>
                            <div class="menu-stok <?= $stokClass ?>"><?= $stokLabel ?></div>

                            <form action="/siswa/cart/add" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="produk_id" value="<?= $p['id'] ?>">
                                <input type="hidden" name="jumlah" value="1">

                                <?php if (isset($status_kantin) && $status_kantin == 'tutup'): ?>
                                    <button type="button" class="btn btn-secondary btn-disabled-cart w-100 btn-sm" disabled>
                                        <i class="bi bi-lock-fill"></i> Kantin Tutup
                                    </button>
                                <?php elseif ($p['stok'] <= 0): ?>
                                    <button type="button" class="btn btn-outline-danger btn-disabled-cart w-100 btn-sm" disabled>
                                        Stok Habis
                                    </button>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-add-cart w-100 btn-sm text-white">
                                        <i class="bi bi-cart-plus"></i> Tambah
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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

        // Terapkan tema tersimpan saat halaman dimuat
        const savedTheme = localStorage.getItem('siswa_theme') || 'light';
        applyTheme(savedTheme);

        btnDarkToggle.addEventListener('click', () => {
            const currentTheme = htmlEl.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('siswa_theme', newTheme);
            applyTheme(newTheme);
        });
    </script>
</body>
</html>