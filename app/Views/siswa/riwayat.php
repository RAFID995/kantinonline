<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Kantin Online</title>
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
            --order-header-bg: #eef8f3;
            --motif: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%2320c997' stop-opacity='.38'/%3E%3Cstop offset='1' stop-color='%236f42c1' stop-opacity='.20'/%3E%3C/linearGradient%3E%3ClinearGradient id='b' x1='1' y1='1' x2='0' y2='0'%3E%3Cstop offset='0' stop-color='%230d6efd' stop-opacity='.20'/%3E%3Cstop offset='1' stop-color='%2320c997' stop-opacity='.22'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M0 0H760C700 150 560 200 420 270C270 345 120 330 0 440Z'/%3E%3Cpath fill='url(%23b)' d='M1600 1000H860C930 870 1060 835 1190 775C1340 705 1480 720 1600 610Z'/%3E%3Cpath fill='%23198754' fill-opacity='.10' d='M1600 0H1280C1320 110 1440 140 1600 120Z'/%3E%3Cg fill='none' stroke='%23198754' stroke-opacity='.30' stroke-width='1.6'%3E%3Cpath d='M0 330C210 250 390 450 630 360S1010 140 1260 240 1510 340 1600 270'/%3E%3Cpath d='M0 380C210 300 390 500 630 410S1010 190 1260 290 1510 390 1600 320'/%3E%3Cpath d='M0 430C210 350 390 550 630 460S1010 240 1260 340 1510 440 1600 370'/%3E%3Cpath d='M0 760C240 690 420 880 700 800S1080 620 1320 700 1520 820 1600 770'/%3E%3Cpath d='M0 810C240 740 420 930 700 850S1080 670 1320 750 1520 870 1600 820'/%3E%3C/g%3E%3Cg fill='none' stroke='%236f42c1' stroke-opacity='.22' stroke-width='1.4'%3E%3Ccircle cx='1320' cy='250' r='60'/%3E%3Ccircle cx='1320' cy='250' r='100'/%3E%3Ccircle cx='1320' cy='250' r='145'/%3E%3Ccircle cx='260' cy='820' r='50'/%3E%3Ccircle cx='260' cy='820' r='90'/%3E%3Ccircle cx='260' cy='820' r='135'/%3E%3C/g%3E%3Cg fill='%23198754' fill-opacity='.25'%3E%3Ccircle cx='900' cy='120' r='5'/%3E%3Ccircle cx='960' cy='160' r='3'/%3E%3Ccircle cx='1010' cy='110' r='4'/%3E%3Ccircle cx='520' cy='640' r='4'/%3E%3Ccircle cx='580' cy='690' r='6'/%3E%3Ccircle cx='1450' cy='560' r='4'/%3E%3C/g%3E%3C/svg%3E");
        }
        [data-theme="dark"] {
            --bg-body: #070a0b;
            --bg-card: #232c31;
            --text-main: #e9ecef;
            --text-muted: #a8b1b7;
            --border-color: #3a4850;
            --shadow-card: 0 6px 18px rgba(0,0,0,.55);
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
            color: #fff; font-weight: 700;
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
            font-weight: 500; font-size: .92rem;
            display: flex; align-items: center; gap: 6px;
            padding: .55rem .9rem !important;
            border-radius: 10px;
            transition: background .15s ease;
        }
        .navbar-kantin .nav-link:hover { background: rgba(255,255,255,.15); }
        .navbar-kantin .nav-link.logout-link { color: #ffdada !important; }
        .navbar-kantin .nav-link.active-riwayat { background: rgba(255,255,255,.18); font-weight: 700; }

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

        .page-wrap { max-width: 760px; margin: 0 auto; padding: 2rem 1rem 3rem; }

        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.4rem;
            flex-wrap: wrap; gap: .6rem;
        }
        .page-header h3 { font-weight: 700; margin: 0; color: var(--text-main); }
        .page-header .sub { font-size: .85rem; color: var(--text-muted); }
        .btn-back-top { border-radius: 10px; }

        /* ===== FILTER TABS ===== */
        .filter-tabs {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
            margin-bottom: 1.3rem;
            overflow-x: auto;
            padding-bottom: 2px;
        }
        .filter-tab {
            border: 1.5px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-muted);
            padding: .45rem 1rem;
            border-radius: 30px;
            font-size: .84rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: var(--shadow-card);
            transition: all .15s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .filter-tab:hover { border-color: #198754; }
        .filter-tab.active {
            background: linear-gradient(135deg, #198754, #20c997);
            border-color: transparent;
            color: #fff;
        }

        /* ===== ORDER CARD ===== */
        .order-card {
            position: relative;
            background: var(--bg-card);
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            margin-bottom: 1rem;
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
            padding: 1rem 1.3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: .6rem;
            background: var(--order-header-bg);
            border-bottom: 1.5px solid var(--border-color);
        }
        .order-id {
            font-weight: 700;
            color: #198754;
            font-size: .95rem;
        }
        [data-theme="dark"] .order-id { color: #20c997; }
        .order-body {
            padding: 1.1rem 1.3rem;
        }
        .order-total {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-main);
        }
        .order-total .label { font-size: .78rem; color: var(--text-muted); font-weight: 400; }

        .badge-status {
            font-weight: 600;
            border-radius: 20px;
            padding: .4rem .85rem;
            font-size: .76rem;
        }
        .status-menunggu   { background: #fff3cd; color: #b88700; }
        .status-diproses   { background: #cfe2ff; color: #0d6efd; }
        .status-selesai    { background: #d1f2e5; color: #198754; }
        .status-dibatalkan { background: #f8d7da; color: #dc3545; }
        [data-theme="dark"] .status-menunggu   { background: #45391a; color: #ffc107; }
        [data-theme="dark"] .status-diproses   { background: #1f3552; color: #6ea8fe; }
        [data-theme="dark"] .status-selesai    { background: #24402f; color: #20c997; }
        [data-theme="dark"] .status-dibatalkan { background: #4a2a2e; color: #f08a94; }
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
            margin-top: .7rem;
        }
        [data-theme="dark"] .alasan-note {
            background: #3a2426;
            color: #f0a3a9;
        }

        .order-actions {
            padding: 1rem 1.3rem;
            background: var(--order-header-bg);
            border-top: 1.5px solid var(--border-color);
            display: flex;
            gap: .5rem;
        }
        .btn-edit-pesanan {
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-batal-pesanan {
            border-radius: 10px;
        }
        .no-action-text {
            padding: .3rem 0;
            font-size: .82rem;
            color: var(--text-muted);
        }

        .empty-riwayat {
            text-align: center;
            padding: 3rem 1rem;
            background: var(--bg-card);
            border: 2px dashed var(--border-color);
            border-radius: 18px;
            color: var(--text-muted);
        }
        .empty-riwayat i { font-size: 2.6rem; margin-bottom: .6rem; display: block; }
        .no-filter-riwayat {
            display: none;
            text-align: center;
            padding: 2.5rem 1rem;
            background: var(--bg-card);
            border: 2px dashed var(--border-color);
            border-radius: 18px;
            color: var(--text-muted);
        }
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
                    <a class="nav-link" href="/siswa/dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                    <a class="nav-link" href="/siswa/profil"><i class="bi bi-person-circle"></i> Profil</a>
                    <a class="nav-link" href="/siswa/cart"><i class="bi bi-cart3"></i> Keranjang</a>
                    <a class="nav-link active-riwayat" href="/siswa/riwayat"><i class="bi bi-clock-history"></i> Riwayat</a>
                    <button class="btn-dark-toggle" id="btnDarkToggle" title="Toggle Dark Mode">
                        <i class="bi bi-moon-stars-fill" id="iconDarkToggle"></i>
                    </button>
                    <a class="nav-link logout-link" href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="page-wrap">

        <div class="page-header">
            <div>
                <h3>Riwayat &amp; Bukti Pesanan</h3>
                <div class="sub">Semua pesanan yang pernah kamu buat</div>
            </div>
            <a href="/siswa/dashboard" class="btn btn-outline-secondary btn-sm btn-back-top">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if (empty($pesanan)): ?>
            <div class="empty-riwayat">
                <i class="bi bi-receipt"></i>
                Belum ada riwayat pesanan.
            </div>
        <?php else: ?>

            <!-- FILTER TABS -->
            <div class="filter-tabs">
                <div class="filter-tab active" data-filter="semua">Semua</div>
                <div class="filter-tab" data-filter="Menunggu">Menunggu</div>
                <div class="filter-tab" data-filter="Diproses">Diproses</div>
                <div class="filter-tab" data-filter="Selesai">Selesai</div>
                <div class="filter-tab" data-filter="Dibatalkan">Dibatalkan</div>
            </div>

            <?php foreach ($pesanan as $p): ?>
            <?php
                $statusClassMap = [
                    'Menunggu'   => 'status-menunggu',
                    'Diproses'   => 'status-diproses',
                    'Selesai'    => 'status-selesai',
                    'Dibatalkan' => 'status-dibatalkan',
                ];
                $statusClass = $statusClassMap[$p['status_pesanan']] ?? 'status-menunggu';
                $bayarClass = ($p['status_pembayaran'] == 'Sudah Dibayar') ? 'badge-bayar-sudah' : 'badge-bayar-belum';
            ?>
            <div class="order-card" data-status="<?= esc($p['status_pesanan']) ?>">

                <div class="order-header">
                    <div class="order-id"><i class="bi bi-receipt-cutoff me-1"></i> Pesanan #<?= $p['id_pesanan'] ?></div>
                    <div class="d-flex gap-2">
                        <span class="badge-status <?= $statusClass ?>"><?= esc($p['status_pesanan']) ?></span>
                        <span class="badge-status <?= $bayarClass ?>"><?= esc($p['status_pembayaran']) ?></span>
                    </div>
                </div>

                <div class="order-body">
                    <div class="order-total">
                        <span class="label d-block">Total Pesanan</span>
                        Rp <?= number_format($p['total_harga'], 0, ',', '.') ?>
                    </div>

                    <?php if ($p['status_pesanan'] == 'Dibatalkan' && !empty($p['alasan_batal'])): ?>
                        <div class="alasan-note">
                            <b>Alasan:</b> <?= esc($p['alasan_batal']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="order-actions">
                    <?php if (strtolower($p['status_pesanan']) == 'menunggu'): ?>
                        <a href="/siswa/pesanan/edit/<?= $p['id'] ?>" class="btn btn-warning btn-sm text-white btn-edit-pesanan">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        <form action="/siswa/pesanan/batal/<?= $p['id'] ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm btn-batal-pesanan" onclick="return confirm('Batalkan pesanan ini?')">
                                <i class="bi bi-x-circle me-1"></i> Batalkan
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="no-action-text"><i class="bi bi-dash-circle me-1"></i>Tidak ada aksi tersedia</span>
                    <?php endif; ?>
                </div>

            </div>
            <?php endforeach; ?>

            <div class="no-filter-riwayat" id="noFilterRiwayat">
                <i class="bi bi-filter-circle" style="font-size:2rem; display:block; margin-bottom:.5rem;"></i>
                Tidak ada riwayat dengan status ini.
            </div>

        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Filter tab status riwayat
        const filterTabs = document.querySelectorAll('.filter-tab');
        const orderCards = document.querySelectorAll('.order-card');
        const noFilterRiwayat = document.getElementById('noFilterRiwayat');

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

                if (noFilterRiwayat) {
                    noFilterRiwayat.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });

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