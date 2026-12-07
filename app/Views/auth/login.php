<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kantin Online SMK Muhammadiyah 4 Yogyakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            background: #0f5132;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .split-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* ===== LEFT PANEL (branding) ===== */
        .brand-panel {
            flex: 1;
            background: linear-gradient(150deg, #0f5132 0%, #198754 55%, #20c997 130%);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 3.5rem;
            color: #fff;
        }
        .brand-panel::before, .brand-panel::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
        }
        .brand-panel::before { width: 340px; height: 340px; top: -100px; left: -100px; }
        .brand-panel::after { width: 260px; height: 260px; bottom: -80px; right: -60px; }

        /* Ikon makanan melayang sebagai dekorasi */
        .float-icon {
            position: absolute;
            color: rgba(255,255,255,0.16);
            animation: floaty 6s ease-in-out infinite;
        }
        .float-icon.i1 { top: 12%;  right: 14%; font-size: 2.6rem; animation-delay: 0s; }
        .float-icon.i2 { top: 68%;  right: 22%; font-size: 2rem;   animation-delay: 1.2s; }
        .float-icon.i3 { top: 40%;  right: 6%;  font-size: 1.6rem; animation-delay: 2.4s; }
        .float-icon.i4 { top: 20%;  right: 32%; font-size: 1.4rem; animation-delay: .6s; }
        @keyframes floaty {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-16px); }
        }

        .brand-panel-content { position: relative; z-index: 2; max-width: 380px; }
        .brand-logo-row {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 2.2rem;
        }
        .brand-logo-row .logo-box {
            width: 50px; height: 50px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .brand-logo-row .logo-text { font-weight: 700; font-size: 1.05rem; line-height: 1.2; }
        .brand-logo-row .logo-text small { display: block; font-weight: 400; font-size: .7rem; opacity: .75; letter-spacing: .4px; }

        .brand-panel h2 {
            font-weight: 700;
            font-size: 1.9rem;
            line-height: 1.3;
            margin-bottom: .9rem;
        }
        .brand-panel p {
            font-size: .92rem;
            opacity: .85;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        .brand-feature-list { list-style: none; padding: 0; margin: 0; }
        .brand-feature-list li {
            display: flex; align-items: center; gap: 10px;
            font-size: .87rem;
            opacity: .9;
            margin-bottom: .7rem;
        }
        .brand-feature-list li i {
            width: 30px; height: 30px;
            background: rgba(255,255,255,.15);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem;
            flex-shrink: 0;
        }

        /* ===== RIGHT PANEL (form) ===== */
        .form-panel {
            flex: 1;
            max-width: 520px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
        }
        .form-inner { width: 100%; max-width: 360px; }

        .form-inner .welcome-tag {
            font-size: .8rem;
            font-weight: 600;
            color: #198754;
            background: #eafff5;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: .35rem .8rem;
            border-radius: 30px;
            margin-bottom: 1rem;
        }
        .form-inner h3 { font-weight: 700; color: #212529; margin-bottom: .3rem; }
        .form-inner .form-sub { font-size: .87rem; color: #6c757d; margin-bottom: 1.8rem; }

        .form-label {
            font-weight: 600;
            font-size: .85rem;
            color: #343a40;
        }
        .form-control {
            border-radius: 12px;
            padding: 0.7rem 1rem;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25,135,84,.15);
        }
        .input-group .form-control { border-right: none; }
        .input-group .input-group-text {
            background: #fff;
            border-right: none;
        }
        .input-group .btn-toggle-pw {
            border: 1px solid #dee2e6;
            border-left: none;
            border-radius: 0 12px 12px 0;
            background: #fff;
            color: #6c757d;
        }
        .input-group:focus-within .form-control,
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .btn-toggle-pw {
            border-color: #198754;
        }

        .btn-login {
            background: linear-gradient(135deg, #198754, #20c997);
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 600;
            letter-spacing: .3px;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(25,135,84,.35);
        }
        .footer-note {
            font-size: 0.78rem;
            color: #adb5bd;
            text-align: center;
            margin-top: 1.6rem;
        }

        /* ===== MOBILE: collapse jadi 1 kolom, brand panel jadi header pendek ===== */
        @media (max-width: 900px) {
            .split-wrapper { flex-direction: column; }
            .brand-panel {
                padding: 2.2rem 1.6rem 3.2rem;
                text-align: center;
                align-items: center;
            }
            .brand-panel-content { max-width: 100%; }
            .brand-logo-row { justify-content: center; }
            .brand-panel h2 { font-size: 1.4rem; }
            .brand-feature-list { display: none; }
            .form-panel { max-width: 100%; margin-top: -34px; }
            .form-inner {
                background: #fff;
                border-radius: 24px;
                box-shadow: 0 20px 45px rgba(0,0,0,0.15);
                padding: 2rem 1.6rem;
                max-width: 440px;
            }
        }
    </style>
</head>
<body>
    <div class="split-wrapper">

        <!-- LEFT: BRANDING -->
        <div class="brand-panel">
            <i class="bi bi-cup-hot float-icon i1"></i>
            <i class="bi bi-egg-fried float-icon i2"></i>
            <i class="bi bi-cake2 float-icon i3"></i>
            <i class="bi bi-basket3 float-icon i4"></i>

            <div class="brand-panel-content">
                <div class="brand-logo-row">
                    <div class="logo-box"><i class="bi bi-shop"></i></div>
                    <div class="logo-text">
                        Kantin Online
                        <small>SMK MUHAMMADIYAH 4 YOGYAKARTA</small>
                    </div>
                </div>

                <h2>Pesan makan siang tanpa antre panjang.</h2>
                <p>Pilih menu, bayar, dan ambil pesanan langsung saat istirahat. Semua dari genggaman tangan.</p>

                <ul class="brand-feature-list">
                    <li><i class="bi bi-lightning-charge-fill"></i> Pesan cepat, tanpa antre di kantin</li>
                    <li><i class="bi bi-receipt-cutoff"></i> Pantau status pesanan secara langsung</li>
                    <li><i class="bi bi-shield-check"></i> Aman &amp; terpantau oleh admin sekolah</li>
                </ul>
            </div>
        </div>

        <!-- RIGHT: FORM LOGIN -->
        <div class="form-panel">
            <div class="form-inner">

                <span class="welcome-tag"><i class="bi bi-hand-thumbs-up-fill"></i> Selamat datang kembali</span>
                <h3>Masuk ke Akunmu</h3>
                <div class="form-sub">Masukkan username dan password untuk melanjutkan.</div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 rounded-3 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?= session()->getFlashdata('error') ?></span>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success py-2 rounded-3 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span><?= session()->getFlashdata('success') ?></span>
                    </div>
                <?php endif; ?>

                <form action="/login/proses" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:12px 0 0 12px;">
                                <i class="bi bi-person text-success"></i>
                            </span>
                            <input type="text" name="username" class="form-control border-start-0"
                                   style="border-radius:0 12px 12px 0;" placeholder="Masukkan username"
                                   required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius:12px 0 0 12px;">
                                <i class="bi bi-lock text-success"></i>
                            </span>
                            <input type="password" name="password" id="password"
                                   class="form-control border-start-0 border-end-0"
                                   placeholder="Masukkan password" required>
                            <button type="button" class="btn btn-toggle-pw" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>
                        <a href="/lupa-password" class="small text-success text-decoration-none">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn btn-success btn-login w-100 text-white">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>

                <div class="footer-note">
                    &copy; <?= date('Y') ?> Kantin Online &middot; SMK Muhammadiyah 4 Yogyakarta
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const pw = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pw.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>