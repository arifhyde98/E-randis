<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | E-RANDIS</title>
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --navy:#123754; --deep:#0a2237; --gold:#d8a83f; --bg:#eef2f6; --line:#dce3eb; --muted:#66758a; --danger:#b91c1c; --success:#166534; }
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; background:var(--bg); color:#17212b; font-family:Arial, Helvetica, sans-serif; }
        .app { min-height:100vh; display:grid; grid-template-columns:260px 1fr; }
        .sidebar { padding:22px 18px; color:#fff; background:var(--deep); border-right:4px solid var(--gold); }
        .brand { display:flex; gap:12px; align-items:center; padding-bottom:22px; border-bottom:1px solid rgba(255,255,255,.14); }
        .brand img { width:46px; height:54px; object-fit:contain; }
        .brand strong { display:block; font-size:1.15rem; }
        .brand span { display:block; margin-top:3px; color:rgba(255,255,255,.68); font-size:.78rem; }
        .nav { display:grid; gap:8px; margin-top:22px; }
        .nav a { min-height:44px; display:flex; align-items:center; gap:10px; padding:0 12px; color:rgba(255,255,255,.82); text-decoration:none; border-radius:8px; font-weight:800; }
        .nav a.active, .nav a:hover { color:#fff; background:rgba(255,255,255,.14); }
        .main { min-width:0; }
        .topbar { min-height:70px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:0 28px; background:#fff; border-bottom:1px solid var(--line); box-shadow:0 10px 24px rgba(15,23,42,.06); }
        .topbar h1 { margin:0; color:var(--navy); font-size:1.25rem; }
        .admin-pill { display:flex; align-items:center; gap:10px; color:var(--navy); font-weight:800; }
        .logout, .btn-primary { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:38px; padding:0 12px; color:#fff; background:var(--navy); border:0; border-radius:8px; text-decoration:none; font-weight:900; cursor:pointer; }
        .content { padding:28px; }
        .toolbar { display:flex; align-items:center; justify-content:space-between; gap:14px; margin-bottom:16px; }
        .search { display:flex; gap:10px; min-width:min(100%, 480px); }
        .search input { flex:1; height:42px; padding:0 14px; border:1px solid #d7dee7; border-radius:8px; font-weight:700; }
        .panel { background:#fff; border:1px solid var(--line); border-radius:8px; box-shadow:0 12px 28px rgba(15,23,42,.06); overflow:hidden; }
        .alert { margin-bottom:16px; padding:12px 14px; border-radius:8px; line-height:1.4; }
        .alert-success { color:var(--success); background:#dcfce7; }
        .alert-danger { color:var(--danger); background:#fee2e2; }
        .table-wrap { overflow:auto; }
        table { width:100%; border-collapse:collapse; min-width:980px; }
        th, td { padding:13px 14px; border-bottom:1px solid var(--line); text-align:left; vertical-align:top; }
        th { color:var(--muted); background:#f8fafc; font-size:.78rem; text-transform:uppercase; letter-spacing:.04em; }
        td strong { color:var(--navy); }
        .badge { display:inline-flex; align-items:center; min-height:26px; padding:0 9px; border-radius:999px; background:#e0f2fe; color:#075985; font-size:.78rem; font-weight:900; }
        .badge.warn { background:#fef3c7; color:#92400e; }
        .badge.danger { background:#fee2e2; color:#991b1b; }
        .actions { display:flex; gap:8px; }
        .btn-icon { width:34px; height:34px; display:grid; place-items:center; border:1px solid var(--line); border-radius:8px; background:#fff; color:var(--navy); text-decoration:none; cursor:pointer; }
        .btn-icon.danger { color:var(--danger); }
        .empty { padding:34px; text-align:center; color:var(--muted); line-height:1.5; }
        @media (max-width: 900px) { .app { grid-template-columns:1fr; } .sidebar { display:none; } .toolbar { align-items:stretch; flex-direction:column; } }
        @media (max-width: 640px) { .topbar { align-items:flex-start; flex-direction:column; padding:18px; } .content { padding:18px; } .search { flex-direction:column; } }
    </style>
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">
                <img src="/assets/img/logo-donggala.png" alt="Logo Kabupaten Donggala">
                <div><strong>E-RANDIS</strong><span>Kabupaten Donggala</span></div>
            </div>
            <nav class="nav">
                <a href="/admin/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a class="active" href="/admin/kendaraan"><i class="bi bi-scooter"></i> Kendaraan Dinas</a>
                <a href="#"><i class="bi bi-person-vcard"></i> Pemegang</a>
                <a href="#"><i class="bi bi-qr-code"></i> QR Kendaraan</a>
                <a href="#"><i class="bi bi-building"></i> Unit Kerja</a>
            </nav>
        </aside>

        <main class="main">
            <header class="topbar">
                <h1>Data Kendaraan Dinas</h1>
                <div class="admin-pill">
                    <span><?= esc(session()->get('admin_name')) ?></span>
                    <a class="logout" href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </header>

            <section class="content">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>

                <div class="toolbar">
                    <form class="search" method="get" action="/admin/kendaraan">
                        <input name="q" value="<?= esc($keyword) ?>" placeholder="Cari plat, jenis, merk, tipe, status">
                        <button class="btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                    </form>
                    <a class="btn-primary" href="/admin/kendaraan/create"><i class="bi bi-plus-lg"></i> Tambah Kendaraan</a>
                </div>

                <div class="panel">
                    <?php if (empty($kendaraan)) : ?>
                        <div class="empty">Belum ada data kendaraan dinas. Klik tombol Tambah Kendaraan untuk membuat data pertama.</div>
                    <?php else : ?>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No. Polisi</th>
                                        <th>Jenis</th>
                                        <th>Merk / Tipe</th>
                                        <th>Tahun</th>
                                        <th>Warna</th>
                                        <th>Kondisi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kendaraan as $row) : ?>
                                        <?php
                                            $statusClass = $row['status'] === 'Perbaikan' ? 'warn' : (($row['status'] === 'Tidak Aktif') ? 'danger' : '');
                                            $kondisiClass = $row['kondisi'] === 'Rusak Ringan' ? 'warn' : (($row['kondisi'] === 'Rusak Berat') ? 'danger' : '');
                                        ?>
                                        <tr>
                                            <td><strong><?= esc($row['nomor_polisi']) ?></strong></td>
                                            <td><?= esc($row['jenis']) ?></td>
                                            <td><?= esc($row['merk']) ?><?= $row['tipe'] ? ' / ' . esc($row['tipe']) : '' ?></td>
                                            <td><?= esc($row['tahun'] ?: '-') ?></td>
                                            <td><?= esc($row['warna'] ?: '-') ?></td>
                                            <td><span class="badge <?= esc($kondisiClass) ?>"><?= esc($row['kondisi']) ?></span></td>
                                            <td><span class="badge <?= esc($statusClass) ?>"><?= esc($row['status']) ?></span></td>
                                            <td>
                                                <div class="actions">
                                                    <a class="btn-icon" href="/admin/kendaraan/<?= esc($row['id']) ?>/edit" title="Edit"><i class="bi bi-pencil"></i></a>
                                                    <form action="/admin/kendaraan/<?= esc($row['id']) ?>/delete" method="post" onsubmit="return confirm('Hapus data kendaraan <?= esc($row['nomor_polisi']) ?>?')">
                                                        <button class="btn-icon danger" type="submit" title="Hapus"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
