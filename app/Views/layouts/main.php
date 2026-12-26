<?php
$sudahLogin = (bool) session()->get('logged_in');
$namaUser   = (string) session()->get('nama');
$roleUser   = (string) session()->get('role');
$fotoUser   = session()->get('foto');
$inisial    = strtoupper(mb_substr(trim($namaUser) !== '' ? trim($namaUser) : 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('judul') ?> | LITERIA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/literia.css?v=3') ?>">
</head>
<body>

<header class="site-header">
    <div class="container nav-inner">
        <a class="brand" href="<?= site_url('/') ?>">
            <i class="bi bi-book-half"></i><span>LITERIA</span>
        </a>

        <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="nav-collapse" id="navCollapse">
            <form class="nav-search" action="<?= site_url('katalog') ?>" method="get">
                <i class="bi bi-search"></i>
                <input type="text" name="q" placeholder="Cari judul buku atau penulis">
            </form>

            <nav class="nav-links">
                <a href="<?= site_url('/') ?>">Beranda</a>
                <a href="<?= site_url('katalog') ?>">Katalog Buku</a>
                <a href="<?= site_url('galeri') ?>">Galeri</a>
                <a href="<?= site_url('tentang-kami') ?>">Tentang Kami</a>
                <a href="<?= site_url('kontak') ?>">Kontak</a>
            </nav>

            <div class="nav-actions">
                <?php if ($sudahLogin): ?>
                    <div class="user-menu" id="userMenu">
                        <button class="user-btn" id="userBtn" type="button">
                            <?php if (! empty($fotoUser)): ?>
                                <img class="avatar" src="<?= base_url('uploads/profil/' . $fotoUser) ?>" alt="Foto profil">
                            <?php else: ?>
                                <span class="avatar"><?= esc($inisial) ?></span>
                            <?php endif; ?>
                            <span class="user-name"><?= esc($namaUser) ?></span>
                            <i class="bi bi-chevron-down"></i>
                        </button>

                        <div class="dropdown">
                            <div class="role-info">Masuk sebagai <?= esc($roleUser) ?></div>
                            <a href="<?= site_url('dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
                            <?php if ($roleUser === 'admin'): ?>
                                <a href="<?= site_url('admin/pengguna') ?>"><i class="bi bi-people"></i> Kelola Pengguna</a>
                            <?php else: ?>
                                <a href="<?= site_url('profil') ?>"><i class="bi bi-person"></i> Profil Saya</a>
                                <a href="<?= site_url('buku-saya') ?>"><i class="bi bi-journal-bookmark"></i> Buku Saya</a>
                            <?php endif; ?>
                            <form action="<?= site_url('logout') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a class="btn btn-outline" href="<?= site_url('login') ?>">Login</a>
                    <a class="btn btn-primary" href="<?= site_url('register') ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<main class="container page">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('isi') ?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="footer-brand">LITERIA</div>
            <p>Your Space, Your Stories.</p>
            <p>Toko buku online dan ruang baca digital.</p>
        </div>
        <div>
            <h4>Jelajahi</h4>
            <a href="<?= site_url('/') ?>">Beranda</a>
            <a href="<?= site_url('katalog') ?>">Katalog Buku</a>
            <a href="<?= site_url('galeri') ?>">Galeri</a>
            <a href="<?= site_url('tentang-kami') ?>">Tentang Kami</a>
            <a href="<?= site_url('kontak') ?>">Kontak</a>
        </div>
        <div>
            <h4>Akun</h4>
            <?php if ($sudahLogin): ?>
                <a href="<?= site_url('dashboard') ?>">Dashboard</a>
            <?php else: ?>
                <a href="<?= site_url('login') ?>">Login</a>
                <a href="<?= site_url('register') ?>">Register</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="footer-bottom">&copy; <?= date('Y') ?> LITERIA</div>
</footer>

<script>
    // Tombol menu halaman yang sedang dibuka dibuat menyala
    var bersih = function (p) { return p.replace('/index.php', '').replace(/\/+$/, '') || '/'; };
    var sekarang = bersih(location.pathname);

    document.querySelectorAll('.nav-links a, .nav-actions a.btn').forEach(function (a) {
        var tujuan = bersih(a.pathname);
        if (sekarang === tujuan || (tujuan !== '/' && sekarang.indexOf(tujuan + '/') === 0)) {
            a.classList.add('on');
        }
    });
    // Menu hamburger (HP/tablet)
    document.getElementById('navToggle').addEventListener('click', function () {
        document.getElementById('navCollapse').classList.toggle('open');
    });

    // Dropdown profil
    var userMenu = document.getElementById('userMenu');
    if (userMenu) {
        document.getElementById('userBtn').addEventListener('click', function (e) {
            e.stopPropagation();
            userMenu.classList.toggle('open');
        });
        document.addEventListener('click', function (e) {
            if (!userMenu.contains(e.target)) { userMenu.classList.remove('open'); }
        });
    }
</script>
<script src="<?= base_url('assets/literia.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>