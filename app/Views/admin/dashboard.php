<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Dashboard Admin') ?> | E-RANDIS</title>
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --navy: #123754;
            --navy-deep: #0a2237;
            --gold: #d8a83f;
            --bg: #eef2f6;
            --text: #17212b;
            --muted: #66758a;
            --line: #dce3eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
        }

        .app {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px 1fr;
        }

        .sidebar {
            color: #fff;
            background: var(--navy-deep);
            border-right: 4px solid var(--gold);
            padding: 22px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .brand img {
            width: 46px;
            height: 54px;
            object-fit: contain;
        }

        .brand strong {
            display: block;
            font-size: 1.15rem;
        }

        .brand span {
            display: block;
            margin-top: 3px;
            color: rgba(255, 255, 255, 0.68);
            font-size: 0.78rem;
        }

        .nav {
            display: grid;
            gap: 8px;
            margin-top: 22px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            padding: 0 12px;
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 800;
        }

        .nav a.active,
        .nav a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.14);
        }

        .main {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 0 28px;
            background: #fff;
            border-bottom: 1px solid var(--line);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }

        .topbar h1 {
            margin: 0;
            color: var(--navy);
            font-size: 1.25rem;
        }

        .admin-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--navy);
            font-weight: 800;
        }

        .logout {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 0 12px;
            color: #fff;
            background: var(--navy);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 800;
        }

        .content {
            padding: 28px;
        }

        .welcome {
            padding: 24px;
            color: #fff;
            background:
                linear-gradient(120deg, rgba(18, 55, 84, 0.98), rgba(18, 55, 84, 0.82)),
                url("/assets/img/background-donggala.jpg") center / cover no-repeat;
            border-radius: 8px;
            box-shadow: 0 18px 42px rgba(18, 55, 84, 0.2);
        }

        .welcome h2 {
            margin: 0;
            font-size: clamp(1.5rem, 3vw, 2.2rem);
        }

        .welcome p {
            max-width: 760px;
            margin: 10px 0 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.55;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-top: 22px;
        }

        .stat-card {
            min-height: 132px;
            padding: 18px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            color: var(--navy);
            background: rgba(216, 168, 63, 0.18);
            border-radius: 8px;
            font-size: 1.35rem;
        }

        .stat-value {
            margin-top: 18px;
            color: var(--navy);
            font-size: 2rem;
            font-weight: 900;
        }

        .stat-label {
            margin-top: 4px;
            color: var(--muted);
            font-weight: 800;
        }

        .work-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.8fr);
            gap: 18px;
            margin-top: 22px;
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }

        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 58px;
            padding: 0 18px;
            border-bottom: 1px solid var(--line);
        }

        .panel-head strong {
            color: var(--navy);
            font-size: 1rem;
        }

        .panel-body {
            padding: 18px;
        }

        .quick-search {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
        }

        .quick-search input {
            height: 46px;
            padding: 0 14px;
            border: 1px solid #d7dee7;
            border-radius: 8px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .quick-search button,
        .primary-link {
            min-height: 46px;
            padding: 0 16px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            background: var(--navy);
            text-decoration: none;
            font-weight: 900;
        }

        .empty-state {
            margin-top: 18px;
            padding: 26px;
            text-align: center;
            color: var(--muted);
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            line-height: 1.5;
        }

        .todo-list {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .todo-list li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px;
            border-radius: 8px;
            background: #f8fafc;
        }

        .todo-list i {
            color: var(--gold);
            font-size: 1.15rem;
        }

        @media (max-width: 980px) {
            .app {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .stats,
            .work-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px;
            }

            .content {
                padding: 18px;
            }

            .stats,
            .work-grid,
            .quick-search {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">
                <img src="/assets/img/logo-donggala.png" alt="Logo Kabupaten Donggala">
                <div>
                    <strong>E-RANDIS</strong>
                    <span>Kabupaten Donggala</span>
                </div>
            </div>

            <nav class="nav">
                <a class="active" href="/admin/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="/admin/kendaraan"><i class="bi bi-scooter"></i> Kendaraan Dinas</a>
                <a href="#"><i class="bi bi-person-vcard"></i> Pemegang</a>
                <a href="#"><i class="bi bi-qr-code"></i> QR Kendaraan</a>
                <a href="#"><i class="bi bi-building"></i> Unit Kerja</a>
            </nav>
        </aside>

        <main class="main">
            <header class="topbar">
                <h1>Dashboard Admin</h1>
                <div class="admin-pill">
                    <span><?= esc(session()->get('admin_name')) ?></span>
                    <a class="logout" href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </header>

            <section class="content">
                <div class="welcome">
                    <h2>Selamat datang di Admin E-RANDIS</h2>
                    <p>Dashboard ini akan menjadi pusat pengelolaan data kendaraan dinas, pemegang kendaraan, QR Code, dan monitoring aset bergerak Pemerintah Kabupaten Donggala.</p>
                </div>

                <div class="stats">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-scooter"></i></div>
                        <div class="stat-value"><?= esc($stats['total_kendaraan']) ?></div>
                        <div class="stat-label">Total Kendaraan</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                        <div class="stat-value"><?= esc($stats['kendaraan_aktif']) ?></div>
                        <div class="stat-label">Kendaraan Aktif</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-people"></i></div>
                        <div class="stat-value"><?= esc($stats['pemegang_aktif']) ?></div>
                        <div class="stat-label">Pemegang Aktif</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                        <div class="stat-value"><?= esc($stats['perlu_update']) ?></div>
                        <div class="stat-label">Perlu Update</div>
                    </div>
                </div>

                <div class="work-grid">
                    <section class="panel">
                        <div class="panel-head">
                            <strong>Cek Cepat Nomor Polisi</strong>
                        </div>
                        <div class="panel-body">
                            <form class="quick-search">
                                <input placeholder="Contoh: DN 1234 A">
                                <button type="button">Cari</button>
                            </form>
                            <div class="empty-state">
                                Data kendaraan sudah dapat dibuat melalui menu Kendaraan Dinas.
                            </div>
                        </div>
                    </section>

                    <section class="panel">
                        <div class="panel-head">
                            <strong>Tahap Berikutnya</strong>
                        </div>
                        <div class="panel-body">
                            <ul class="todo-list">
                                <li><i class="bi bi-1-circle"></i><span>Buat tabel kendaraan dinas dan pemegang.</span></li>
                                <li><i class="bi bi-2-circle"></i><span>Buat CRUD data kendaraan, unit kerja, dan status.</span></li>
                                <li><i class="bi bi-3-circle"></i><span>Generate QR Code per kendaraan untuk cek publik.</span></li>
                            </ul>
                        </div>
                    </section>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
