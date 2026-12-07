<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - Kantin Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-body: #cfdfd8;
            --bg-card: #ffffff;
            --text-main: #212529;
            --text-muted: #5f6b73;
            --border-color: #b9cdc4;
            --shadow-card: 0 6px 18px rgba(15,81,50,.14);
            --input-bg: #fff;
            --input-border: #b9cdc4;
            --dot: rgba(15,81,50,.30);
            --grid: rgba(15,81,50,.07);
            --blob-1: rgba(32,201,151,.30);
            --blob-2: rgba(13,110,253,.16);
            --blob-3: rgba(111,66,193,.16);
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
            --dot: rgba(255,255,255,.14);
            --grid: rgba(255,255,255,.04);
            --blob-1: rgba(32,201,151,.16);
            --blob-2: rgba(13,110,253,.14);
            --blob-3: rgba(111,66,193,.20);
        }

        body {
            background-color: var(--bg-body);
            background-image:
                radial-gradient(circle at 10% 6%,  var(--blob-1) 0, transparent 38%),
                radial-gradient(circle at 94% 28%, var(--blob-2) 0, transparent 34%),
                radial-gradient(circle at 68% 98%, var(--blob-3) 0, transparent 38%),
                radial-gradient(var(--dot) 1.6px, transparent 1.6px),
                linear-gradient(var(--grid) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid) 1px, transparent 1px);
            background-size: auto, auto, auto, 20px 20px, 40px 40px, 40px 40px;
            background-attachment: fixed;
            font-family: 'Segoe UI', system-ui, sans-serif;
            transition: background-color .2s ease;
        }

        /* ===== NAVBAR ===== */
        .navbar-kantin {
            background:
                radial-gradient(circle at 85% 0%, rgba(255,255,255,.18) 0, transparent 45%),
                radial-gradient(rgba(255,255,255,.08) 1.2px, transparent 1.2px),
                linear-gradient(135deg, #0f5132 0%, #198754 60%, #20c997 120%);
            background-size: auto, 18px 18px, auto;
            padding: .9rem 0;
        }
        [data-theme="dark"] .navbar-kantin {
            background:
                radial-gradient(circle at 85% 0%, rgba(32,201,151,.16) 0, transparent 45%),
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

        .page-wrap { max-width: 720px; margin: 0 auto; padding: 2rem 1rem 3rem; }

        .panel {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 18px;
            padding: 1.9rem 1.8rem 1.8rem;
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
        .panel-title {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--text-main);
            margin-bottom: .3rem;
        }
        .panel-sub {
            font-size: .85rem;
            color: var(--text-muted);
            margin-bottom: 1.4rem;
        }
        .panel-sub b { color: #198754; }
        [data-theme="dark"] .panel-sub b { color: #20c997; }

        .section-label {
            font-weight: 700;
            font-size: .92rem;
            color: var(--text-main);
            margin: 1.2rem 0 .8rem;
            display: flex; align-items: center; gap: 8px;
        }
        .section-label i { color: #198754; }

        /* ===== ITEM LIST ===== */
        .item-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: .9rem 0;
            border-bottom: 1px solid var(--border-color);
        }
        .item-row:last-child { border-bottom: none; }
        .item-thumb {
            width: 46px; height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #d1f2e5, #cfe2ff);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        [data-theme="dark"] .item-thumb {
            background: linear-gradient(135deg, #24402f, #1f2f42);
        }
        .item-thumb i { font-size: 1.2rem; color: #198754; opacity: .7; }
        .item-info { flex: 1; min-width: 0; }
        .item-nama { font-weight: 700; font-size: .92rem; color: var(--text-main); }
        .item-harga { font-size: .78rem; color: var(--text-muted); }

        .qty-input {
            width: 70px;
            text-align: center;
            border-radius: 8px;
            font-weight: 600;
        }
        .item-subtotal {
            font-weight: 700;
            color: #198754;
            font-size: .88rem;
            min-width: 95px;
            text-align: right;
        }
        [data-theme="dark"] .item-subtotal { color: #20c997; }

        /* ===== TAMBAH MENU BOX ===== */
        .add-menu-box {
            border: 2px dashed #7fcba4;
            background: #eef8f3;
            border-radius: 14px;
            padding: 1.2rem;
            margin: 1.6rem 0;
            transition: background .2s ease, border-color .2s ease;
        }
        [data-theme="dark"] .add-menu-box {
            border-color: #2f5c46;
            background: #2b363c;
        }
        .add-menu-box h6 {
            font-weight: 700;
            font-size: .92rem;
            color: #198754;
            display: flex; align-items: center; gap: 6px;
            margin-bottom: .8rem;
        }
        [data-theme="dark"] .add-menu-box h6 { color: #20c997; }
        .form-select, .form-control {
            border-radius: 10px;
            border: 1.5px solid var(--input-border);
            background: var(--input-bg);
            color: var(--text-main);
        }
        .form-select:focus, .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 .2rem rgba(25,135,84,.2);
            background: var(--input-bg);
            color: var(--text-main);
        }
        .form-select option {
            background: var(--input-bg);
            color: var(--text-main);
        }

        /* ===== LIVE TOTAL ===== */
        .live-total-box {
            background:
                radial-gradient(circle at 90% 10%, rgba(255,255,255,.18) 0, transparent 45%),
                radial-gradient(rgba(255,255,255,.07) 1.2px, transparent 1.2px),
                linear-gradient(135deg, #0f5132, #198754);
            background-size: auto, 18px 18px, auto;
            border-radius: 14px;
            padding: 1rem 1.3rem;
            margin: 1.4rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(15,81,50,.3);
        }
        .live-total-box .label { color: rgba(255,255,255,.8); font-size: .8rem; }
        .live-total-box .amount { color: #fff; font-weight: 700; font-size: 1.35rem; }
        .live-total-hint { font-size: .74rem; color: var(--text-muted); margin-top: -1rem; margin-bottom: 1.2rem; }

        .btn-simpan {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 10px;
            padding: .65rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
        }
        .btn-simpan:hover { opacity: .92; }
        .btn-kembali { border-radius: 10px; padding: .65rem 1.5rem; }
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
        <div class="panel">

            <div class="panel-title">
                <i class="bi bi-pencil-square me-1" style="color:#198754;"></i>
                Edit Pesanan #<?= $pesanan['id_pesanan'] ?? $pesanan['id'] ?>
            </div>
            <div class="panel-sub">
                Kamu bisa mengubah jumlah item atau menambahkan menu baru selama status masih <b>Menunggu</b>.
            </div>

            <form action="/siswa/pesanan/update/<?= $pesanan['id'] ?>" method="post">
                <?= csrf_field() ?>

                <div class="section-label"><i class="bi bi-list-ul"></i> Daftar Item Pesanan</div>

                <?php $totalAwal = 0; ?>
                <?php foreach ($detail as $d): ?>
                <?php
                    $harga = $d['harga_satuan'] ?? $d['harga'] ?? 0;
                    $subtotal = $harga * $d['jumlah'];
                    $totalAwal += $subtotal;
                ?>
                <div class="item-row">
                    <div class="item-thumb"><i class="bi bi-cup-hot"></i></div>
                    <div class="item-info">
                        <div class="item-nama"><?= esc($d['nama_produk']) ?></div>
                        <div class="item-harga">Rp <?= number_format($harga, 0, ',', '.') ?> / item</div>
                    </div>
                    <input type="number" name="jumlah[<?= $d['id'] ?>]" value="<?= $d['jumlah'] ?>" min="0"
                           class="form-control form-control-sm qty-input item-qty"
                           data-harga="<?= (int) $harga ?>" required>
                    <div class="item-subtotal">Rp <?= number_format($subtotal, 0, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>

                <!-- Bagian Tambah Menu Baru -->
                <div class="add-menu-box">
                    <h6><i class="bi bi-plus-circle-fill"></i> Tambah Menu Lain?</h6>
                    <div class="row g-2">
                        <div class="col-md-8">
                            <select name="tambah_produk_id" class="form-select form-select-sm">
                                <option value="">-- Pilih Menu Tambahan (Opsional) --</option>
                                <?php foreach ($semua_produk as $prod): ?>
                                    <option value="<?= $prod['id'] ?>"><?= esc($prod['nama_produk']) ?> (Rp <?= number_format($prod['harga'], 0, ',', '.') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" name="tambah_jumlah" placeholder="Jumlah" min="1" value="" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>

                <!-- TOTAL LIVE (hanya menghitung ulang item yang sudah ada, tidak termasuk menu baru yang belum disimpan) -->
                <div class="live-total-box">
                    <div>
                        <div class="label">Perkiraan Total</div>
                        <div class="amount" id="liveTotal">Rp <?= number_format($totalAwal, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="live-total-hint">
                    <i class="bi bi-info-circle"></i> Belum termasuk menu tambahan di atas — total akhir dihitung ulang setelah disimpan.
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="/siswa/riwayat" class="btn btn-outline-secondary btn-kembali">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-simpan text-white">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Pesanan
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hitung ulang total live saat jumlah item diubah
        const qtyInputs = document.querySelectorAll('.item-qty');
        const liveTotal = document.getElementById('liveTotal');

        function hitungUlangTotal() {
            let total = 0;
            qtyInputs.forEach(input => {
                const harga = parseInt(input.dataset.harga || 0, 10);
                const jumlah = parseInt(input.value || 0, 10);
                total += harga * jumlah;
            });
            liveTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        qtyInputs.forEach(input => {
            input.addEventListener('input', hitungUlangTotal);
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