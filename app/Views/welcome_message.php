<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-RANDIS | Monitoring Kendaraan Dinas</title>
    <meta name="description" content="E-RANDIS membantu mengecek pemegang kendaraan dinas secara cepat berdasarkan nomor polisi.">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --navy: #123754;
            --navy-deep: #0a2237;
            --gold: #d8a83f;
            --gold-dark: #b98722;
            --paper: #ffffff;
            --ink: #17212b;
            --muted: #6b7785;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            background: #edf2f5;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
            background:
                linear-gradient(90deg, rgba(6, 20, 34, 0.94) 0%, rgba(13, 43, 66, 0.84) 45%, rgba(13, 43, 66, 0.42) 100%),
                url("/assets/img/background-donggala.jpg") center / cover no-repeat fixed;
        }

        .site-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 4px solid var(--gold);
            box-shadow: 0 10px 28px rgba(8, 28, 44, 0.16);
        }

        .topbar-inner {
            width: min(1180px, calc(100% - 32px));
            min-height: 76px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .brand-logo {
            width: 48px;
            height: 56px;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 3px 8px rgba(0, 0, 0, 0.16));
        }

        .brand-text {
            min-width: 0;
        }

        .agency {
            margin: 0;
            font-size: clamp(0.82rem, 1.5vw, 1rem);
            font-weight: 800;
            letter-spacing: 0.01em;
            color: #1b2a36;
            text-transform: uppercase;
        }

        .system-name {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 700;
        }

        .login-link {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            color: var(--navy);
            text-decoration: none;
            font-weight: 800;
            border: 1px solid rgba(18, 55, 84, 0.22);
            border-radius: 8px;
            background: #fff;
        }

        .hero {
            flex: 1;
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(360px, 470px);
            align-items: center;
            gap: 42px;
            padding: 56px 0 34px;
        }

        .hero-copy {
            color: #fff;
            text-shadow: 0 3px 14px rgba(0, 0, 0, 0.35);
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 8px 12px;
            color: #17344d;
            background: rgba(255, 255, 255, 0.88);
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 800;
            text-shadow: none;
        }

        .hero-title {
            max-width: 690px;
            margin: 0;
            font-size: clamp(2.45rem, 7vw, 5rem);
            line-height: 0.98;
            font-weight: 900;
            text-transform: uppercase;
        }

        .hero-subtitle {
            max-width: 620px;
            margin: 22px 0 0;
            font-size: clamp(1.05rem, 2.4vw, 1.45rem);
            line-height: 1.45;
            color: rgba(255, 255, 255, 0.9);
        }

        .feature-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            max-width: 540px;
            margin-top: 34px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 58px;
            padding: 12px 14px;
            color: #17344d;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 8px;
            box-shadow: 0 16px 34px rgba(0, 0, 0, 0.16);
            text-shadow: none;
            font-weight: 800;
        }

        .feature-item i {
            color: var(--gold-dark);
            font-size: 1.5rem;
        }

        .search-panel {
            background: rgba(216, 168, 63, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.34);
            border-radius: 8px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.34);
            overflow: hidden;
        }

        .panel-head {
            padding: 18px 20px 8px;
            color: #fff;
            font-size: 1.08rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        .plate-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            padding: 0 20px 20px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            color: #53606d;
            font-size: 1.3rem;
        }

        .plate-input {
            width: 100%;
            height: 56px;
            padding: 0 48px 0 16px;
            border: 0;
            border-radius: 8px;
            color: #26313d;
            background: #fff;
            font-size: 1.05rem;
            font-weight: 800;
            text-transform: uppercase;
            outline: 3px solid transparent;
        }

        .plate-input:focus {
            outline-color: rgba(18, 55, 84, 0.25);
        }

        .search-button {
            height: 56px;
            padding: 0 20px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            background: #245b9b;
            font-weight: 900;
            cursor: pointer;
            box-shadow: inset 0 -3px 0 rgba(0, 0, 0, 0.18);
        }

        .scan-row {
            display: grid;
            grid-template-columns: 96px 1fr;
            align-items: center;
            gap: 16px;
            padding: 18px 20px 20px;
            color: #fff;
            background: rgba(18, 55, 84, 0.18);
        }

        .qr-box {
            width: 96px;
            height: 96px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-template-rows: repeat(5, 1fr);
            gap: 5px;
            padding: 8px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.2);
        }

        .qr-box span {
            background: #111;
            border-radius: 2px;
        }

        .qr-box span:nth-child(2),
        .qr-box span:nth-child(4),
        .qr-box span:nth-child(8),
        .qr-box span:nth-child(11),
        .qr-box span:nth-child(14),
        .qr-box span:nth-child(18),
        .qr-box span:nth-child(22) {
            background: transparent;
        }

        .scan-text strong {
            display: block;
            margin-bottom: 6px;
            font-size: 0.98rem;
        }

        .scan-text span {
            display: block;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.4;
        }

        .result-card {
            display: none;
            margin-top: 18px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 8px;
            box-shadow: 0 22px 54px rgba(0, 0, 0, 0.28);
        }

        .result-card.is-visible {
            display: block;
        }

        .result-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            color: var(--navy);
            font-weight: 900;
        }

        .status-pill {
            padding: 6px 10px;
            color: #166534;
            background: #dcfce7;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 900;
        }

        .status-pill.not-found {
            color: #991b1b;
            background: #fee2e2;
        }

        .result-grid {
            display: grid;
            gap: 9px;
            margin: 0;
        }

        .result-line {
            display: grid;
            grid-template-columns: 108px 12px 1fr;
            gap: 4px;
            align-items: start;
            font-size: 0.98rem;
            line-height: 1.35;
        }

        .result-line dt {
            color: var(--muted);
            font-weight: 700;
        }

        .result-line dd {
            margin: 0;
            font-weight: 900;
        }

        .result-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e7ebef;
        }

        .holder-photo {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            color: #fff;
            background: linear-gradient(135deg, var(--navy), #3777ae);
            border-radius: 50%;
            font-size: 1.45rem;
        }

        .page-footer {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 16px 0 22px;
            display: flex;
            justify-content: space-between;
            gap: 16px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 0.85rem;
        }

        @media (max-width: 920px) {
            body {
                background:
                    linear-gradient(180deg, rgba(6, 20, 34, 0.92) 0%, rgba(13, 43, 66, 0.88) 58%, rgba(13, 43, 66, 0.76) 100%),
                    url("/assets/img/background-donggala.jpg") center / cover no-repeat fixed;
            }

            .hero {
                grid-template-columns: 1fr;
                padding-top: 38px;
            }

            .feature-row {
                max-width: none;
            }
        }

        @media (max-width: 640px) {
            .topbar-inner {
                width: min(100% - 24px, 1180px);
                min-height: 72px;
            }

            .login-link {
                display: none;
            }

            .brand-logo {
                width: 42px;
                height: 50px;
            }

            .hero {
                width: min(100% - 24px, 1180px);
                gap: 26px;
                padding-top: 28px;
            }

            .feature-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .plate-form {
                grid-template-columns: 1fr;
            }

            .search-button {
                width: 100%;
            }

            .scan-row {
                grid-template-columns: 82px 1fr;
            }

            .qr-box {
                width: 82px;
                height: 82px;
            }

            .page-footer {
                width: min(100% - 24px, 1180px);
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="site-shell">
        <header class="topbar">
            <div class="topbar-inner">
                <div class="brand">
                    <div class="brand-logo">
                        <img src="/assets/img/logo-donggala.png" alt="Logo Kabupaten Donggala">
                    </div>
                    <div class="brand-text">
                        <p class="agency">Pemerintah Kabupaten Donggala | E-RANDIS</p>
                        <p class="system-name">Sistem Monitoring Pemegang Kendaraan Dinas</p>
                    </div>
                </div>
                <a class="login-link" href="/login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login Petugas
                </a>
            </div>
        </header>

        <main class="hero">
            <section class="hero-copy" aria-labelledby="hero-title">
                <div class="hero-kicker">
                    <i class="bi bi-search"></i>
                    Cek cepat nomor polisi kendaraan dinas
                </div>
                <h1 class="hero-title" id="hero-title">Cek Pemegang Kendaraan Dinas Instan</h1>
                <p class="hero-subtitle">
                    Transparansi penggunaan aset daerah Kabupaten Donggala melalui pencarian nomor polisi dan QR Code kendaraan.
                </p>

                <div class="feature-row" aria-label="Keunggulan E-RANDIS">
                    <div class="feature-item">
                        <i class="bi bi-stopwatch"></i>
                        <span>Cepat</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-bullseye"></i>
                        <span>Akurat</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-file-earmark-check"></i>
                        <span>Transparan</span>
                    </div>
                </div>
            </section>

            <section aria-label="Pencarian kendaraan dinas">
                <div class="search-panel">
                    <div class="panel-head">Masukkan Nomor Polisi</div>
                    <form class="plate-form" id="plateForm">
                        <div class="input-wrap">
                            <input class="plate-input" id="plateInput" name="plate" value="DN 1234 A" placeholder="Contoh: DN 1234 A" autocomplete="off">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </div>
                        <button class="search-button" type="submit">Cari Sekarang</button>
                    </form>
                    <div class="scan-row">
                        <div class="qr-box" aria-label="Contoh QR Code">
                            <?php for ($i = 0; $i < 25; $i++) : ?>
                                <span></span>
                            <?php endfor; ?>
                        </div>
                        <div class="scan-text">
                            <strong>Atau pindai QR Code pada unit kendaraan.</strong>
                            <span>Setiap kendaraan dapat ditempeli QR untuk membuka data pemegang secara langsung.</span>
                        </div>
                    </div>
                </div>

                <article class="result-card" id="resultCard">
                    <div class="result-title">
                        <span id="resultTitle">Data Pemegang Kendaraan</span>
                        <span class="status-pill" id="resultStatus">Aktif</span>
                    </div>
                    <dl class="result-grid">
                        <div class="result-line">
                            <dt>No. Polisi</dt>
                            <span>:</span>
                            <dd id="resultPlate">DN 1234 A</dd>
                        </div>
                        <div class="result-line">
                            <dt>Jenis</dt>
                            <span>:</span>
                            <dd id="resultJenis">-</dd>
                        </div>
                        <div class="result-line">
                            <dt>Merk/Tipe</dt>
                            <span>:</span>
                            <dd id="resultMerkTipe">-</dd>
                        </div>
                        <div class="result-line">
                            <dt>Pemegang</dt>
                            <span>:</span>
                            <dd id="resultPemegang">-</dd>
                        </div>
                        <div class="result-line">
                            <dt>Unit Kerja</dt>
                            <span>:</span>
                            <dd id="resultUnitKerja">-</dd>
                        </div>
                    </dl>
                    <div class="result-footer">
                        <span id="resultFooter">Cari nomor polisi untuk melihat data.</span>
                        <span class="holder-photo" aria-hidden="true"><i class="bi bi-person-fill"></i></span>
                    </div>
                </article>
            </section>
        </main>

        <footer class="page-footer">
            <span>Partner integrasi: SIPD | SIMBADA | QR Randis</span>
            <span>&copy; <?= date('Y') ?> E-RANDIS</span>
        </footer>
    </div>

    <script>
        const plateForm = document.getElementById('plateForm');
        const plateInput = document.getElementById('plateInput');
        const resultPlate = document.getElementById('resultPlate');
        const resultCard = document.getElementById('resultCard');
        const resultTitle = document.getElementById('resultTitle');
        const resultStatus = document.getElementById('resultStatus');
        const resultJenis = document.getElementById('resultJenis');
        const resultMerkTipe = document.getElementById('resultMerkTipe');
        const resultPemegang = document.getElementById('resultPemegang');
        const resultUnitKerja = document.getElementById('resultUnitKerja');
        const resultFooter = document.getElementById('resultFooter');

        const showResult = () => {
            resultCard.classList.add('is-visible');
            resultCard.animate([
                { transform: 'translateY(8px)', opacity: 0.7 },
                { transform: 'translateY(0)', opacity: 1 }
            ], { duration: 260, easing: 'ease-out' });
        };

        plateForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const plate = plateInput.value.trim().toUpperCase() || 'DN 1234 A';
            resultPlate.textContent = plate;
            resultTitle.textContent = 'Mencari Data Kendaraan';
            resultStatus.textContent = 'Proses';
            resultStatus.classList.remove('not-found');
            resultJenis.textContent = '-';
            resultMerkTipe.textContent = '-';
            resultPemegang.textContent = '-';
            resultUnitKerja.textContent = '-';
            resultFooter.textContent = 'Mohon tunggu sebentar...';
            showResult();

            try {
                const response = await fetch(`/cek-kendaraan?plate=${encodeURIComponent(plate)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const payload = await response.json();

                if (!payload.found) {
                    resultTitle.textContent = 'Data Tidak Ditemukan';
                    resultStatus.textContent = 'Tidak Ada';
                    resultStatus.classList.add('not-found');
                    resultJenis.textContent = '-';
                    resultMerkTipe.textContent = '-';
                    resultPemegang.textContent = '-';
                    resultUnitKerja.textContent = '-';
                    resultFooter.textContent = payload.message || 'Nomor polisi tidak ditemukan.';
                    return;
                }

                const data = payload.data;
                resultTitle.textContent = 'Data Pemegang Kendaraan';
                resultStatus.textContent = data.status || 'Aktif';
                resultStatus.classList.remove('not-found');
                resultPlate.textContent = data.nomor_polisi || plate;
                resultJenis.textContent = data.jenis || '-';
                resultMerkTipe.textContent = data.merk_tipe || '-';
                resultPemegang.textContent = data.pemegang || 'Belum ditetapkan';
                resultUnitKerja.textContent = data.unit_kerja || '-';
                resultFooter.textContent = data.updated_at ? `Terakhir diperbarui: ${data.updated_at}` : 'Data ditemukan di database.';
            } catch (error) {
                resultTitle.textContent = 'Gagal Mencari Data';
                resultStatus.textContent = 'Error';
                resultStatus.classList.add('not-found');
                resultFooter.textContent = 'Terjadi gangguan saat menghubungi server.';
            }
        });
    </script>
</body>
</html>
