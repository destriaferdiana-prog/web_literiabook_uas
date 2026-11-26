<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('judul') ?></title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        nav {
            background-color: #0f2438;
            color: #ffffff;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        nav strong {
            font-size: 16px;
            font-weight: 700;
        }
        nav a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 14px;
        }
        nav a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .kanan {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        .konten {
            max-width: 720px;
            margin: 32px auto;
            padding: 0 20px;
        }
        .alert-error {
            background-color: #fde2e4;
            color: #9b1c1c;
            border: 1px solid #f8b4b4;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background-color: #def7ec;
            color: #03543f;
            border: 1px solid #84e1bc;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav>
        <strong>Katalog Produk</strong>
        <?php if (session()->get('logged_in')): ?>
            <a href="/dashboard">Dashboard</a>
            <a href="<?= site_url('produk') ?>">Produk</a>
            <?php if (session()->get('role') === 'admin'): ?>
                <a href="/admin/pengguna">Kelola Pengguna</a>
            <?php endif; ?>
            <span class="kanan">
                <span><?= esc(session()->get('nama')) ?> (<?= esc(session()->get('role')) ?>)</span>
                <form action="/logout" method="post" style="display:inline; margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit">Logout</button>
                </form>
            </span>
        <?php endif; ?>
    </nav>

    <main class="konten">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <?= $this->renderSection('isi') ?>
    </main>
</body>
</html>