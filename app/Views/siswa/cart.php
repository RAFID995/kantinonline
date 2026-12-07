<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Kantin Online</title>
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
            --motif: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000' preserveAspectRatio='xMidYMid slice'%3E%3Cdefs%3E%3ClinearGradient id='a' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%2320c997' stop-opacity='.38'/%3E%3Cstop offset='1' stop-color='%236f42c1' stop-opacity='.20'/%3E%3C/linearGradient%3E%3ClinearGradient id='b' x1='1' y1='1' x2='0' y2='0'%3E%3Cstop offset='0' stop-color='%230d6efd' stop-opacity='.20'/%3E%3Cstop offset='1' stop-color='%2320c997' stop-opacity='.22'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23a)' d='M0 0H760C700 150 560 200 420 270C270 345 120 330 0 440Z'/%3E%3Cpath fill='url(%23b)' d='M1600 1000H860C930 870 1060 835 1190 775C1340 705 1480 720 1600 610Z'/%3E%3Cpath fill='%23198754' fill-opacity='.10' d='M1600 0H1280C1320 110 1440 140 1600 120Z'/%3E%3Cg fill='none' stroke='%23198754' stroke-opacity='.30' stroke-width='1.6'%3E%3Cpath d='M0 330C210 250 390 450 630 360S1010 140 1260 240 1510 340 1600 270'/%3E%3Cpath d='M0 380C210 300 390 500 630 410S1010 190 1260 290 1510 390 1600 320'/%3E%3Cpath d='M0 430C210 350 390 550 630 460S1010 240 1260 340 1510 440 1600 370'/%3E%3Cpath d='M0 760C240 690 420 880 700 800S1080 620 1320 700 1520 820 1600 770'/%3E%3Cpath d='M0 810C240 740 420 930 700 850S1080 670 1320 750 1520 870 1600 820'/%3E%3C/g%3E%3Cg fill='none' stroke='%236f42c1' stroke-opacity='.22' stroke-width='1.4'%3E%3Ccircle cx='1320' cy='250' r='60'/%3E%3Ccircle cx='1320' cy='250' r='100'/%3E%3Ccircle cx='1320' cy='250' r='145'/%3E%3Ccircle cx='260' cy='820' r='50'/%3E%3Ccircle cx='260' cy='820' r='90'/%3E%3Ccircle cx='260' cy='820' r='135'/%3E%3C/g%3E%3Cg fill='%23198754' fill-opacity='.25'%3E%3Ccircle cx='900' cy='120' r='5'/%3E%3Ccircle cx='960' cy='160' r='3'/%3E%3Ccircle cx='1010' cy='110' r='4'/%3E%3Ccircle cx='520' cy='640' r='4'/%3E%3Ccircle cx='580' cy='690' r='6'/%3E%3Ccircle cx='1450' cy='560' r='4'/%3E%3C/g%3E%3C/svg%3E");
        }
        [data-theme="dark"] {
            --bg-body: #070a0b;
            --bg-card: #232c31;
            --text-main: #e9ecef;
            --text-muted: #a8b1b7;
            --border-color: #3a4850;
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
        .navbar-kantin .nav-link.active-cart { background: rgba(255,255,255,.18); font-weight: 700; }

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

        .page-wrap { max-width: 820px; margin: 0 auto; padding: 2rem 1rem 3rem; }

        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.4rem;
        }
        .page-header h3 { font-weight: 700; margin: 0; color: var(--text-main); }
        .page-header .sub { font-size: .85rem; color: var(--text-muted); }

        .panel {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 18px;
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
            background: linear-gradient(90deg, #198754, #20c997);
        }

        /* ===== CART ITEM ===== */
        .cart-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 1rem 0;
            border-bottom: 1.5px solid var(--border-color);
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-thumb {
            width: 56px; height: 56px;
            border-radius: 14px;
            background: linear-gradient(135deg, #d1f2e5, #cfe2ff);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            border: 1px solid var(--border-color);
        }
        [data-theme="dark"] .cart-thumb {
            background: linear-gradient(135deg, #24402f, #1f3552);
        }
        .cart-thumb i { font-size: 1.5rem; color: #198754; opacity: .6; }
        .cart-info { flex: 1; min-width: 0; }
        .cart-nama { font-weight: 700; color: var(--text-main); font-size: .96rem; }
        .cart-harga { font-size: .82rem; color: var(--text-muted); }
        .cart-qty {
            background: #e3f1ea;
            color: #198754;
            border: 1px solid #b7e4cf;
            font-weight: 600;
            border-radius: 8px;
            padding: .3rem .7rem;
            font-size: .85rem;
            white-space: nowrap;
        }
        [data-theme="dark"] .cart-qty { background: #24402f; border-color: #2f5c46; color: #20c997; }
        .cart-sub {
            font-weight: 700;
            color: #198754;
            font-size: .95rem;
            min-width: 100px;
            text-align: right;
        }
        [data-theme="dark"] .cart-sub { color: #20c997; }
        .btn-remove {
            border-radius: 10px;
            width: 38px; height: 38px;
            display: flex; align-items: center; justify-content: center;
            padding: 0;
            flex-shrink: 0;
        }

        /* ===== SUMMARY ===== */
        .summary-box {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(rgba(255,255,255,.14) 1.5px, transparent 1.5px),
                linear-gradient(135deg, #0f5132, #198754);
            background-size: 20px 20px, auto;
            border-radius: 18px;
            padding: 1.4rem 1.6rem;
            margin-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 10px 25px rgba(15,81,50,.35);
        }
        .summary-box::after {
            content: "";
            position: absolute;
            width: 180px; height: 180px;
            background: rgba(255,255,255,.09);
            border-radius: 50%;
            top: -70px; right: -40px;
        }
        .summary-box > * { position: relative; z-index: 1; }
        .summary-box .label { color: rgba(255,255,255,.85); font-size: .85rem; margin-bottom: 2px; }
        .summary-box .amount { color: #fff; font-weight: 700; font-size: 1.5rem; }
        .btn-checkout {
            background: #fff;
            color: #198754;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            padding: .75rem 1.8rem;
            transition: transform .15s ease;
        }
        .btn-checkout:hover { transform: translateY(-2px); color: #198754; }

        .btn-back {
            border-radius: 10px;
            margin-top: 1.2rem;
        }

        /* ===== EMPTY STATE ===== */
        .empty-cart {
            text-align: center;
            padding: 2.5rem 1rem;
            border: 2px dashed var(--border-color);
            border-radius: 14px;
        }
        .empty-cart i { font-size: 3rem; color: var(--text-muted); opacity: .6; display: block; margin-bottom: 1rem; }
        .empty-cart p { color: var(--text-muted); margin-bottom: 1.2rem; }
        .btn-shop {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: .6rem 1.6rem;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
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
                    <a class="nav-link active-cart" href="/siswa/cart"><i class="bi bi-cart3"></i> Keranjang</a>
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

        <div class="page-header">
            <div>
                <h3>Keranjang Belanja</h3>
                <div class="sub">Periksa pesananmu sebelum checkout</div>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 rounded-3 d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <div class="panel">
            <?php if (empty($cart)): ?>
                <div class="empty-cart">
                    <i class="bi bi-cart-x"></i>
                    <p>Keranjang kamu masih kosong.</p>
                    <a href="/siswa/dashboard" class="btn btn-shop text-white">
                        <i class="bi bi-basket3 me-1"></i> Mulai Belanja
                    </a>
                </div>
            <?php else: ?>

                <?php $total = 0; foreach ($cart as $item): $sub = $item['harga'] * $item['jumlah']; $total += $sub; ?>
                <div class="cart-item">
                    <div class="cart-thumb"><i class="bi bi-cup-hot"></i></div>
                    <div class="cart-info">
                        <div class="cart-nama"><?= esc($item['nama_produk']) ?></div>
                        <div class="cart-harga">Rp <?= number_format($item['harga'], 0, ',', '.') ?> / item</div>
                    </div>
                    <div class="cart-qty">x<?= $item['jumlah'] ?></div>
                    <div class="cart-sub">Rp <?= number_format($sub, 0, ',', '.') ?></div>
                    <a href="/siswa/cart/remove/<?= $item['id'] ?>" class="btn btn-outline-danger btn-remove" title="Hapus" onclick="return confirm('Hapus <?= esc($item['nama_produk']) ?> dari keranjang?')">
                        <i class="bi bi-trash3"></i>
                    </a>
                </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>

        <?php if (!empty($cart)): ?>
            <div class="summary-box">
                <div>
                    <div class="label">Total Pembayaran</div>
                    <div class="amount">Rp <?= number_format($total, 0, ',', '.') ?></div>
                </div>
                <form action="/siswa/checkout" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-checkout">
                        <i class="bi bi-bag-check-fill me-1"></i> Checkout Pesanan
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <a href="/siswa/dashboard" class="btn btn-outline-secondary btn-back">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
        </a>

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