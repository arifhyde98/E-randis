<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | E-RANDIS</title>
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --navy:#123754; --deep:#0a2237; --gold:#d8a83f; --bg:#eef2f6; --line:#dce3eb; --muted:#66758a; --danger:#b91c1c; }
        * { box-sizing:border-box; }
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
        .logout, .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:40px; padding:0 14px; border:0; border-radius:8px; color:#fff; background:var(--navy); text-decoration:none; font-weight:900; cursor:pointer; }
        .btn-secondary { color:var(--navy); background:#fff; border:1px solid var(--line); }
        .content { padding:28px; }
        .panel { max-width:980px; background:#fff; border:1px solid var(--line); border-radius:8px; box-shadow:0 12px 28px rgba(15,23,42,.06); overflow:hidden; }
        .panel-head { padding:18px 22px; border-bottom:1px solid var(--line); }
        .panel-head strong { display:block; color:var(--navy); font-size:1.1rem; }
        .panel-head span { display:block; margin-top:4px; color:var(--muted); font-size:.92rem; }
        .form-body { padding:22px; }
        .grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px; }
        .field.full { grid-column:1 / -1; }
        label { display:block; margin-bottom:7px; color:#253342; font-weight:800; }
        input, select, textarea { width:100%; border:1px solid #d7dee7; border-radius:8px; color:#17212b; font:inherit; outline:3px solid transparent; }
        input, select { height:46px; padding:0 12px; }
        textarea { min-height:104px; padding:12px; resize:vertical; }
        input:focus, select:focus, textarea:focus { border-color:var(--gold); outline-color:rgba(216,168,63,.22); }
        .errors { margin-bottom:16px; padding:12px 14px; border-radius:8px; color:var(--danger); background:#fee2e2; line-height:1.5; }
        .actions { display:flex; justify-content:flex-end; gap:10px; margin-top:22px; padding-top:18px; border-top:1px solid var(--line); }
        .admin-pill { display:flex; align-items:center; gap:10px; color:var(--navy); font-weight:800; }
        @media (max-width:900px) { .app { grid-template-columns:1fr; } .sidebar { display:none; } }
        @media (max-width:640px) { .topbar { align-items:flex-start; flex-direction:column; padding:18px; } .content { padding:18px; } .grid { grid-template-columns:1fr; } .actions { flex-direction:column-reverse; } }
    </style>
</head>
<body>
    <?php
        $value = static fn (string $key, string $default = ''): string => (string) old($key, $kendaraan[$key] ?? $default);
        $kondisiValue = $value('kondisi', 'Baik');
        $statusValue = $value('status', 'Tersedia');
    ?>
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
                <h1><?= esc($title) ?></h1>
                <div class="admin-pill">
                    <span><?= esc(session()->get('admin_name')) ?></span>
                    <a class="logout" href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </header>

            <section class="content">
                <form class="panel" action="<?= esc($action) ?>" method="<?= esc($method) ?>">
                    <div class="panel-head">
                        <strong>Identitas Kendaraan</strong>
                        <span>Isi data kendaraan dinas. Nomor polisi wajib unik karena dipakai untuk pencarian publik.</span>
                    </div>
                    <div class="form-body">
                        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                        <?php if (! empty($errors)) : ?>
                            <div class="errors">
                                <?php foreach ($errors as $error) : ?>
                                    <div><?= esc($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="grid">
                            <div class="field">
                                <label for="nomor_polisi">Nomor Polisi</label>
                                <input id="nomor_polisi" name="nomor_polisi" value="<?= esc($value('nomor_polisi')) ?>" placeholder="Contoh: DN 1234 A" required>
                            </div>
                            <div class="field">
                                <label for="jenis">Jenis Kendaraan</label>
                                <select id="jenis" name="jenis" required>
                                    <?php foreach (['Sepeda Motor', 'Mobil', 'Truk', 'Bus', 'Lainnya'] as $option) : ?>
                                        <option value="<?= esc($option) ?>" <?= $value('jenis', 'Sepeda Motor') === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="merk">Merk</label>
                                <input id="merk" name="merk" value="<?= esc($value('merk')) ?>" placeholder="Contoh: Yamaha" required>
                            </div>
                            <div class="field">
                                <label for="tipe">Tipe</label>
                                <input id="tipe" name="tipe" value="<?= esc($value('tipe')) ?>" placeholder="Contoh: NMAX">
                            </div>
                            <div class="field">
                                <label for="tahun">Tahun</label>
                                <input id="tahun" name="tahun" type="number" min="1900" max="2100" value="<?= esc($value('tahun')) ?>" placeholder="2024">
                            </div>
                            <div class="field">
                                <label for="warna">Warna</label>
                                <input id="warna" name="warna" value="<?= esc($value('warna')) ?>" placeholder="Hitam">
                            </div>
                            <div class="field">
                                <label for="nomor_rangka">Nomor Rangka</label>
                                <input id="nomor_rangka" name="nomor_rangka" value="<?= esc($value('nomor_rangka')) ?>">
                            </div>
                            <div class="field">
                                <label for="nomor_mesin">Nomor Mesin</label>
                                <input id="nomor_mesin" name="nomor_mesin" value="<?= esc($value('nomor_mesin')) ?>">
                            </div>
                            <div class="field">
                                <label for="kondisi">Kondisi</label>
                                <select id="kondisi" name="kondisi" required>
                                    <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $option) : ?>
                                        <option value="<?= esc($option) ?>" <?= $kondisiValue === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="status">Status</label>
                                <select id="status" name="status" required>
                                    <?php foreach (['Tersedia', 'Dipakai', 'Perbaikan', 'Tidak Aktif'] as $option) : ?>
                                        <option value="<?= esc($option) ?>" <?= $statusValue === $option ? 'selected' : '' ?>><?= esc($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field full">
                                <label for="keterangan">Keterangan</label>
                                <textarea id="keterangan" name="keterangan" placeholder="Catatan tambahan kendaraan"><?= esc($value('keterangan')) ?></textarea>
                            </div>
                        </div>

                        <div class="actions">
                            <a class="btn btn-secondary" href="/admin/kendaraan">Batal</a>
                            <button class="btn" type="submit"><i class="bi bi-save"></i> Simpan</button>
                        </div>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
