<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Kantin Online</title>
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
        .navbar-kantin .nav-link.active-profil { background: rgba(255,255,255,.22); font-weight: 700; }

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

        .page-wrap { max-width: 560px; margin: 0 auto; padding: 2.5rem 1rem 3rem; }

        /* ===== AVATAR HEADER ===== */
        .profile-header {
            text-align: center;
            margin-bottom: -46px;
            position: relative;
            z-index: 2;
        }
        .avatar-circle {
            width: 92px; height: 92px;
            border-radius: 50%;
            background: linear-gradient(135deg, #198754, #20c997);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            margin: 0 auto;
            box-shadow: 0 8px 20px rgba(25,135,84,.4);
            border: 4px solid var(--bg-card);
            outline: 2px solid var(--border-color);
            transition: border-color .2s ease;
        }

        .panel {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 20px;
            padding: 2.8rem 1.8rem 1.8rem;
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
        .profile-name {
            text-align: center;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text-main);
            margin-top: .6rem;
        }
        .profile-sub {
            text-align: center;
            font-size: .82rem;
            color: var(--text-muted);
            margin-bottom: 1.8rem;
        }

        .form-label {
            font-weight: 600;
            font-size: .88rem;
            color: var(--text-main);
            display: flex; align-items: center; gap: 6px;
        }
        .form-label i { color: #198754; font-size: .95rem; }

        .form-control {
            border-radius: 12px;
            padding: .7rem 1rem;
            border: 1.5px solid var(--input-border);
            background: var(--input-bg);
            color: var(--text-main);
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 .2rem rgba(25,135,84,.2);
            background: var(--input-bg);
            color: var(--text-main);
        }
        .form-hint {
            font-size: .76rem;
            color: var(--text-muted);
            margin-top: .3rem;
        }
        .form-hint.invalid { color: #dc3545; }

        .btn-simpan {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 12px;
            padding: .65rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(25,135,84,.3);
        }
        .btn-simpan:hover { opacity: .92; }
        .btn-kembali {
            border-radius: 12px;
            padding: .65rem 1.5rem;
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
                    <a class="nav-link active-profil" href="/siswa/profil"><i class="bi bi-person-circle"></i> Profil</a>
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

        <?php
            $namaUser = $user['nama_lengkap'] ?? $user['nama'] ?? $user['username'] ?? '';
            $inisial = $namaUser ? strtoupper(substr($namaUser, 0, 1)) : '?';
        ?>

        <!-- AVATAR (nongol di atas panel) -->
        <div class="profile-header">
            <div class="avatar-circle"><?= $inisial ?></div>
        </div>

        <div class="panel">
            <div class="profile-name"><?= esc($namaUser) ?: 'Nama belum diisi' ?></div>
            <div class="profile-sub">Kelola informasi profil kamu</div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success py-2 rounded-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    <span><?= session()->getFlashdata('success') ?></span>
                </div>
            <?php endif; ?>

            <form action="/siswa/profil/update" method="post" id="formProfil">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-person-fill"></i> Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= esc($user['nama_lengkap'] ?? $user['nama'] ?? $user['username'] ?? '') ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label"><i class="bi bi-whatsapp"></i> Nomor Telepon / WhatsApp</label>
                    <input type="text" name="telepon" id="inputTelepon" class="form-control" value="<?= esc($user['telepon'] ?? $user['no_hp'] ?? '') ?>" placeholder="Contoh: 081234567890">
                    <div class="form-hint" id="hintTelepon">Gunakan format 08xxxxxxxxxx</div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/siswa/dashboard" class="btn btn-outline-secondary btn-kembali">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-simpan text-white">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validasi ringan format nomor telepon (tidak menghalangi submit kalau kosong, karena field ini opsional)
        const inputTelepon = document.getElementById('inputTelepon');
        const hintTelepon = document.getElementById('hintTelepon');

        function cekFormatTelepon() {
            const val = inputTelepon.value.trim();
            if (val === '') {
                hintTelepon.textContent = 'Gunakan format 08xxxxxxxxxx';
                hintTelepon.classList.remove('invalid');
                return;
            }
            const valid = /^08[0-9]{8,12}$/.test(val);
            if (valid) {
                hintTelepon.textContent = 'Format nomor sudah benar';
                hintTelepon.classList.remove('invalid');
            } else {
                hintTelepon.textContent = 'Format sepertinya kurang tepat, gunakan 08xxxxxxxxxx';
                hintTelepon.classList.add('invalid');
            }
        }
        inputTelepon.addEventListener('input', cekFormatTelepon);
        cekFormatTelepon();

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