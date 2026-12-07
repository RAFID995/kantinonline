<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun - Super Admin</title>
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
            --table-head-bg: #f3e5f8;
            --table-row-hover: #faf3fd;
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
            --table-head-bg: #31283a;
            --table-row-hover: #31283a;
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
            background: linear-gradient(90deg, #7b1fa2, #ab47bc);
        }

        .btn-tambah {
            background: linear-gradient(135deg, #7b1fa2, #ab47bc);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(123,31,162,.3);
        }

        /* ===== SUMMARY MINI ===== */
        .mini-stats {
            display: flex;
            gap: .8rem;
            flex-wrap: wrap;
            margin-bottom: 1.4rem;
        }
        .mini-stat {
            position: relative;
            overflow: hidden;
            flex: 1;
            min-width: 160px;
            background: var(--bg-card);
            border-radius: 14px;
            padding: 1rem 1.2rem;
            box-shadow: var(--shadow-card);
            border: 1.5px solid var(--border-color);
            border-left: 5px solid var(--accent, #7b1fa2);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: background .2s ease;
        }
        .mini-stat.c-purple { --accent: #7b1fa2; }
        .mini-stat.c-blue   { --accent: #0d6efd; }
        .mini-stat.c-green  { --accent: #198754; }
        .mini-stat .icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .mini-stat .icon.purple { background: #f3e5f8; color: #7b1fa2; }
        .mini-stat .icon.blue   { background: #cfe2ff; color: #0d6efd; }
        .mini-stat .icon.green  { background: #d1f2e5; color: #198754; }
        [data-theme="dark"] .mini-stat .icon.purple { background: #3d2552; }
        [data-theme="dark"] .mini-stat .icon.blue   { background: #1f3552; }
        [data-theme="dark"] .mini-stat .icon.green  { background: #24402f; }
        .mini-stat .val { font-weight: 700; font-size: 1.2rem; color: var(--text-main); line-height: 1.1; }
        .mini-stat .lbl { font-size: .76rem; color: var(--text-muted); }

        /* ===== SEARCH BOX ===== */
        .search-box {
            position: relative;
            max-width: 320px;
        }
        .search-box i {
            position: absolute;
            left: 14px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted);
        }
        .search-box input {
            border-radius: 10px;
            padding: .55rem .9rem .55rem 2.4rem;
            border: 1.5px solid var(--input-border);
            font-size: .88rem;
            background: var(--input-bg);
            color: var(--text-main);
        }
        .search-box input:focus {
            border-color: #7b1fa2;
            box-shadow: 0 0 0 .2rem rgba(123,31,162,.2);
            background: var(--input-bg);
            color: var(--text-main);
        }

        /* ===== FILTER TABS ===== */
        .filter-tabs {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
        }
        .filter-tab {
            border: 1.5px solid var(--input-border);
            background: var(--bg-card);
            color: var(--text-muted);
            padding: .4rem .9rem;
            border-radius: 30px;
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s ease;
        }
        .filter-tab:hover { border-color: #7b1fa2; }
        .filter-tab.active {
            background: linear-gradient(135deg, #7b1fa2, #ab47bc);
            border-color: transparent;
            color: #fff;
        }

        /* Table */
        .table {
            color: var(--text-main);
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-main);
            --bs-table-border-color: var(--border-color);
        }
        [data-theme="dark"] .table {
            --bs-table-bg: var(--bg-card);
            --bs-table-color: var(--text-main);
            --bs-table-striped-bg: #31283a;
            --bs-table-hover-bg: var(--table-row-hover);
            --bs-table-hover-color: var(--text-main);
        }
        .table thead th {
            background: var(--table-head-bg);
            color: #7b1fa2;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .4px;
            border: none;
            padding: .85rem 1rem;
        }
        [data-theme="dark"] .table thead th { color: #c77dff; }
        .table tbody td {
            vertical-align: middle;
            padding: .85rem 1rem;
            font-size: .92rem;
            border-color: var(--border-color);
            color: var(--text-main);
        }
        .table tbody tr { border-bottom: 1px solid var(--border-color); }
        .table tbody tr:hover { background: var(--table-row-hover); }

        .badge-role-admin { background: #cfe2ff; color: #0d6efd; }
        .badge-role-siswa { background: #d1f2e5; color: #198754; }
        [data-theme="dark"] .badge-role-admin { background: #1f3552; color: #6ea8fe; }
        [data-theme="dark"] .badge-role-siswa { background: #24402f; color: #20c997; }
        .badge-role {
            font-weight: 600;
            border-radius: 8px;
            padding: .4rem .7rem;
            font-size: .78rem;
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: #f3e5f8;
            color: #7b1fa2;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: .85rem;
            flex-shrink: 0;
        }
        [data-theme="dark"] .user-avatar { background: #3d2552; color: #c77dff; }

        .btn-icon-sm {
            border-radius: 8px;
            padding: .4rem .65rem;
            font-size: .85rem;
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--text-muted);
            border: 2px dashed var(--border-color);
            border-radius: 14px;
        }
        .empty-state i { font-size: 2.2rem; margin-bottom: .5rem; display: block; }
        .no-search-result {
            display: none;
            text-align: center;
            padding: 2rem 1rem;
            color: var(--text-muted);
        }

        /* ===== PAGINATION ===== */
        .pagination .page-link {
            color: #7b1fa2;
            border-radius: 8px;
            margin: 0 2px;
            border: 1.5px solid var(--input-border);
            background: var(--bg-card);
        }
        .pagination .page-item.active .page-link {
            background: #7b1fa2;
            border-color: #7b1fa2;
            color: #fff;
        }
        .pagination .page-item.disabled .page-link {
            color: var(--text-muted);
            background: var(--bg-card);
        }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 0 0 30px rgba(0,0,0,.25); }
            .sidebar-overlay.show { display: block; }
            .main-content { margin-left: 0; }
            .btn-toggle-sidebar { display: flex; }
            .content-body { padding: 1.2rem; }
            .topbar { padding: 1rem 1.2rem; flex-wrap: wrap; }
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
                    <h5 class="page-title">Kelola Akun</h5>
                    <div class="page-subtitle d-none d-sm-block">Kelola akun Admin Kantin & Siswa</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="/superadmin/users/create" class="btn btn-tambah btn-sm text-white px-3">
                    <i class="bi bi-plus-lg me-1"></i> <span class="d-none d-sm-inline">Tambah Akun</span>
                </a>
                <a href="/superadmin/dashboard" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> <span class="d-none d-sm-inline">Kembali</span>
                </a>
            </div>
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

            <!-- MINI STATS (dihitung dari SELURUH data user, dikirim dari controller) -->
            <div class="mini-stats">
                <div class="mini-stat c-purple">
                    <div class="icon purple"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="val"><?= $totalAkun ?></div>
                        <div class="lbl">Total Akun</div>
                    </div>
                </div>
                <div class="mini-stat c-blue">
                    <div class="icon blue"><i class="bi bi-person-badge-fill"></i></div>
                    <div>
                        <div class="val"><?= $totalAdminRow ?></div>
                        <div class="lbl">Admin Kantin</div>
                    </div>
                </div>
                <div class="mini-stat c-green">
                    <div class="icon green"><i class="bi bi-mortarboard-fill"></i></div>
                    <div>
                        <div class="val"><?= $totalSiswaRow ?></div>
                        <div class="lbl">Siswa</div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <?php if (empty($users)): ?>
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        Belum ada akun admin/siswa. Klik "Tambah Akun" untuk menambahkan.
                    </div>
                <?php else: ?>

                <!-- SEARCH + FILTER -->
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchUser" class="form-control" placeholder="Cari nama atau username...">
                    </div>
                    <div class="filter-tabs">
                        <div class="filter-tab active" data-filter="semua">Semua</div>
                        <div class="filter-tab" data-filter="admin">Admin</div>
                        <div class="filter-tab" data-filter="siswa">Siswa</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0" id="tabelUsers">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th class="text-center" style="width:140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr class="row-user" data-nama="<?= strtolower(esc($u['nama'] . ' ' . $u['username'])) ?>" data-role="<?= esc($u['role']) ?>">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar"><?= strtoupper(substr($u['nama'], 0, 1)) ?></div>
                                        <span class="fw-semibold"><?= esc($u['nama']) ?></span>
                                    </div>
                                </td>
                                <td><?= esc($u['username']) ?></td>
                                <td>
                                    <span class="badge-role badge-role-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="/superadmin/users/edit/<?= $u['id'] ?>" class="btn btn-outline-warning btn-icon-sm" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="/superadmin/users/delete/<?= $u['id'] ?>" method="post" onsubmit="return confirm('Yakin hapus akun ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-icon-sm" title="Hapus">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="no-search-result" id="noSearchResult">
                        <i class="bi bi-search" style="font-size:2rem; display:block; margin-bottom:.5rem;"></i>
                        Akun tidak ditemukan.
                    </div>
                </div>

                <!-- PAGINATION -->
                <?php if ($pager->getPageCount() > 1): ?>
                <nav class="mt-3">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?= $pager->getCurrentPage() > 1 ? '' : 'disabled' ?>">
                            <a class="page-link" href="<?= $pager->getPreviousPageURI() ?>">&laquo;</a>
                        </li>
                        <?php for ($i = 1; $i <= $pager->getPageCount(); $i++): ?>
                            <li class="page-item <?= $i == $pager->getCurrentPage() ? 'active' : '' ?>">
                                <a class="page-link" href="<?= $pager->getPageURI($i) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $pager->getCurrentPage() < $pager->getPageCount() ? '' : 'disabled' ?>">
                            <a class="page-link" href="<?= $pager->getNextPageURI() ?>">&raquo;</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>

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

        // Live search + filter role
        const searchInput = document.getElementById('searchUser');
        const filterTabs = document.querySelectorAll('.filter-tab');
        const rows = document.querySelectorAll('.row-user');
        const noSearchResult = document.getElementById('noSearchResult');
        let currentFilter = 'semua';

        function applyFilter() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(row => {
                const matchKeyword = row.dataset.nama.includes(keyword);
                const matchRole = (currentFilter === 'semua') || (row.dataset.role === currentFilter);
                const match = matchKeyword && matchRole;
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            if (noSearchResult) {
                noSearchResult.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilter);
        }

        filterTabs.forEach(tab => {
            tab.addEventListener('click', function () {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                currentFilter = this.dataset.filter;
                applyFilter();
            });
        });

        // ===== DARK MODE: terapkan tema tersimpan dari halaman lain =====
        const savedTheme = localStorage.getItem('superadmin_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>
</body>
</html>