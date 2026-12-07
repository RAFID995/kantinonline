<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun - Super Admin</title>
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
            --input-bg: #fff;
            --input-border: #cdbbd8;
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
            --input-bg: #31283a;
            --input-border: #5a4a64;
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
            transition: background-color .2s ease;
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
        .content-body { padding: 2rem; }

        .panel {
            position: relative;
            overflow: hidden;
            background: var(--bg-card);
            border-radius: 16px;
            padding: 1.8rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            max-width: 640px;
            transition: background .2s ease;
        }
        .panel::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, #7b1fa2, #ab47bc);
        }
        .panel-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1.4rem;
            display: flex; align-items: center; gap: 8px;
            color: var(--text-main);
        }
        .panel-title i { color: #7b1fa2; }
        [data-theme="dark"] .panel-title i { color: #c77dff; }

        .form-label {
            font-weight: 600;
            font-size: .88rem;
            color: var(--text-main);
            display: flex; align-items: center; gap: 6px;
        }
        .form-label i { color: #7b1fa2; font-size: .95rem; }
        [data-theme="dark"] .form-label i { color: #c77dff; }

        .form-control, .form-select {
            border-radius: 10px;
            padding: .65rem .9rem;
            border: 1.5px solid var(--input-border);
            background: var(--input-bg);
            color: var(--text-main);
        }
        .form-control:focus, .form-select:focus {
            border-color: #7b1fa2;
            box-shadow: 0 0 0 .2rem rgba(123,31,162,.2);
            background: var(--input-bg);
            color: var(--text-main);
        }

        .password-hint {
            font-size: .78rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        .role-options {
            display: flex;
            gap: .8rem;
        }
        .role-option {
            flex: 1;
            position: relative;
        }
        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
            margin: 0;
            top: 0; left: 0;
        }
        .role-option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .4rem;
            border: 2px solid var(--input-border);
            border-radius: 12px;
            padding: 1rem .8rem;
            cursor: pointer;
            transition: all .15s ease;
            font-weight: 600;
            font-size: .88rem;
            color: var(--text-muted);
            background: var(--input-bg);
        }
        .role-option label i { font-size: 1.4rem; color: #adb5bd; transition: color .15s ease; }
        .role-option input[type="radio"]:checked + label {
            border-color: #7b1fa2;
            background: #f3e5f8;
            color: #7b1fa2;
        }
        [data-theme="dark"] .role-option input[type="radio"]:checked + label {
            background: #3d2552;
            color: #c77dff;
        }
        .role-option input[type="radio"]:checked + label i { color: #7b1fa2; }
        [data-theme="dark"] .role-option input[type="radio"]:checked + label i { color: #c77dff; }

        .password-wrapper { position: relative; }
        .password-wrapper .toggle-password {
            position: absolute;
            right: 14px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
        }

        .user-badge-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f3e5f8;
            border: 1.5px solid #d6b3e6;
            border-left: 5px solid #7b1fa2;
            border-radius: 12px;
            padding: .9rem 1.1rem;
            margin-bottom: 1.4rem;
            transition: background .2s ease;
        }
        [data-theme="dark"] .user-badge-info { background: #3d2552; border-color: #5a4a64; border-left-color: #c77dff; }
        .user-badge-info .avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7b1fa2, #ab47bc);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .user-badge-info .name { font-weight: 700; color: #4a0f52; font-size: .95rem; }
        [data-theme="dark"] .user-badge-info .name { color: #e9d2f0; }
        .user-badge-info .sub { font-size: .78rem; color: #8e3fa8; }
        [data-theme="dark"] .user-badge-info .sub { color: #c77dff; }

        .btn-simpan {
            background: linear-gradient(135deg, #7b1fa2, #ab47bc);
            border: none;
            border-radius: 10px;
            padding: .6rem 1.4rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(123,31,162,.3);
        }
        .btn-simpan:hover { opacity: .92; }
        .btn-outline-secondary {
            border-radius: 10px;
            padding: .6rem 1.4rem;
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
            <i class="bi bi-shield-lock-fill"></i>
            <div>
                Super Admin
                <div style="font-size:.65rem; font-weight:400; opacity:.8;">Kantin Online</div>
            </div>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="/superadmin/dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="nav-link active" href="/superadmin/users"><i class="bi bi-people-fill"></i> Kelola Akun</a>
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
                    <h5 class="page-title">Edit Akun</h5>
                    <div class="page-subtitle d-none d-sm-block">Perbarui data akun pengguna</div>
                </div>
            </div>
            <a href="/superadmin/users" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left"></i> <span class="d-none d-sm-inline">Kembali</span>
            </a>
        </div>

        <div class="content-body">
            <div class="panel">
                <div class="panel-title"><i class="bi bi-pencil-square"></i> Form Edit Akun</div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 rounded-3 mb-3">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <div class="user-badge-info">
                    <div class="avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
                    <div>
                        <div class="name"><?= esc($user['nama']) ?></div>
                        <div class="sub">@<?= esc($user['username']) ?> • <?= ucfirst($user['role']) ?></div>
                    </div>
                </div>

                <form action="/superadmin/users/update/<?= $user['id'] ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-person-fill"></i> Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= esc($user['nama']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-at"></i> Username</label>
                        <input type="text" name="username" class="form-control" value="<?= esc($user['username']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-key-fill"></i> Password Baru
                            <span class="password-hint">(kosongkan jika tidak diganti)</span>
                        </label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="inputPassword" class="form-control" placeholder="••••••••">
                            <button type="button" class="toggle-password" id="togglePassword">
                                <i class="bi bi-eye-fill" id="iconTogglePassword"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"><i class="bi bi-person-badge-fill"></i> Role Akun</label>
                        <div class="role-options">
                            <div class="role-option">
                                <input type="radio" name="role" id="roleAdmin" value="admin" <?= $user['role'] == 'admin' ? 'checked' : '' ?>>
                                <label for="roleAdmin">
                                    <i class="bi bi-person-badge-fill"></i>
                                    Admin Kantin
                                </label>
                            </div>
                            <div class="role-option">
                                <input type="radio" name="role" id="roleSiswa" value="siswa" <?= $user['role'] == 'siswa' ? 'checked' : '' ?>>
                                <label for="roleSiswa">
                                    <i class="bi bi-mortarboard-fill"></i>
                                    Siswa
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-simpan text-white">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                        <a href="/superadmin/users" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </form>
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

        // Toggle show/hide password
        const inputPassword = document.getElementById('inputPassword');
        const togglePassword = document.getElementById('togglePassword');
        const iconTogglePassword = document.getElementById('iconTogglePassword');
        togglePassword.addEventListener('click', function () {
            const isPassword = inputPassword.type === 'password';
            inputPassword.type = isPassword ? 'text' : 'password';
            iconTogglePassword.classList.toggle('bi-eye-fill', !isPassword);
            iconTogglePassword.classList.toggle('bi-eye-slash-fill', isPassword);
        });

        // ===== DARK MODE: terapkan tema tersimpan dari halaman lain =====
        const savedTheme = localStorage.getItem('superadmin_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</body>
</html>