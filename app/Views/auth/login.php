<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | E-RANDIS</title>
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --navy: #123754;
            --gold: #d8a83f;
            --muted: #64748b;
            --danger: #b91c1c;
            --success: #166534;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            color: #17212b;
            font-family: Arial, Helvetica, sans-serif;
            background:
                linear-gradient(135deg, rgba(6, 20, 34, 0.94), rgba(18, 55, 84, 0.8)),
                url("/assets/img/background-donggala.jpg") center / cover no-repeat fixed;
        }

        .login-shell {
            width: min(100%, 980px);
            display: grid;
            grid-template-columns: minmax(0, 1fr) 420px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 28px 80px rgba(0, 0, 0, 0.34);
        }

        .login-info {
            padding: 42px;
            color: #fff;
            background: linear-gradient(160deg, rgba(18, 55, 84, 0.96), rgba(8, 31, 52, 0.94));
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 48px;
        }

        .brand img {
            width: 58px;
            height: 66px;
            object-fit: contain;
        }

        .brand strong {
            display: block;
            font-size: 1.3rem;
            letter-spacing: 0.02em;
        }

        .brand span {
            display: block;
            margin-top: 4px;
            color: rgba(255, 255, 255, 0.72);
            font-size: 0.9rem;
        }

        .login-info h1 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.04;
            text-transform: uppercase;
        }

        .login-info p {
            max-width: 480px;
            margin: 18px 0 0;
            color: rgba(255, 255, 255, 0.78);
            line-height: 1.55;
        }

        .login-card {
            padding: 42px;
            background: #fff;
        }

        .login-card h2 {
            margin: 0 0 8px;
            color: var(--navy);
            font-size: 1.65rem;
        }

        .login-card .subtitle {
            margin: 0 0 28px;
            color: var(--muted);
            line-height: 1.45;
        }

        .alert {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 0.92rem;
            line-height: 1.4;
        }

        .alert-danger {
            color: var(--danger);
            background: #fee2e2;
        }

        .alert-success {
            color: var(--success);
            background: #dcfce7;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            font-weight: 800;
            color: #253342;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #7b8794;
        }

        .field input {
            width: 100%;
            height: 48px;
            padding: 0 14px 0 42px;
            border: 1px solid #d7dee7;
            border-radius: 8px;
            font-size: 1rem;
            outline: 3px solid transparent;
        }

        .field input:focus {
            border-color: var(--gold);
            outline-color: rgba(216, 168, 63, 0.22);
        }

        .login-button {
            width: 100%;
            height: 50px;
            margin-top: 8px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            background: var(--navy);
            font-weight: 900;
            cursor: pointer;
        }

        .login-button:hover {
            background: #0b2942;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            color: var(--navy);
            text-decoration: none;
            font-weight: 800;
        }

        @media (max-width: 840px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-info {
                padding: 30px;
            }

            .brand {
                margin-bottom: 28px;
            }

            .login-card {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="login-info">
            <div class="brand">
                <img src="/assets/img/logo-donggala.png" alt="Logo Kabupaten Donggala">
                <div>
                    <strong>E-RANDIS</strong>
                    <span>Pemerintah Kabupaten Donggala</span>
                </div>
            </div>
            <h1>Panel Admin Kendaraan Dinas</h1>
            <p>Kelola data kendaraan dinas, pemegang, unit kerja, status penggunaan, dan riwayat pembaruan aset daerah.</p>
        </section>

        <section class="login-card">
            <h2>Login Admin</h2>
            <p class="subtitle">Masukkan akun admin untuk mengakses dashboard E-RANDIS.</p>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <?php $errors = session()->getFlashdata('errors') ?? []; ?>
            <?php if (! empty($errors)) : ?>
                <div class="alert alert-danger">
                    <?= esc(implode(' ', $errors)) ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="post">
                <div class="field">
                    <label for="username">Username / Email</label>
                    <div class="input-wrap">
                        <i class="bi bi-person"></i>
                        <input id="username" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>
                </div>

                <button class="login-button" type="submit">Masuk Dashboard</button>
            </form>

            <a class="back-link" href="/">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Landing Page
            </a>
        </section>
    </main>
</body>
</html>
