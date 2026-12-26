<?php
$namaUser = (string) session()->get('nama');
$roleUser = (string) session()->get('role');
$fotoUser = session()->get('foto');
$inisial  = strtoupper(mb_substr(trim($namaUser) !== '' ? trim($namaUser) : 'U', 0, 1));

// Menu sidebar sesuai role
if ($roleUser === 'admin') {
    $menu = [
        ['Dashboard Global', 'dashboard',       'bi-speedometer2'],
        ['Kelola User',      'admin/pengguna',  'bi-people'],
        ['Kelola Produk',    'admin/produk',    'bi-box-seam'],
        ['Katalog Buku',     'katalog',         'bi-grid'],
    ];
} else {
    $menu = [
        ['Dashboard',    'dashboard',          'bi-speedometer2'],
        ['Katalog Buku', 'katalog',            'bi-grid'],
        ['Profil Saya',  'profil',             'bi-person'],
        ['Buku Saya',    'buku-saya',          'bi-journal-bookmark'],
        ['Tambah Buku',  'buku-saya/tambah',   'bi-plus-circle'],
    ];
}

// Menu aktif = menu dengan alamat paling panjang yang cocok dengan URL saat ini
$path  = trim(service('request')->getUri()->getPath(), '/');
$aktif = '';
foreach ($menu as $m) {
    if (($path === $m[1] || str_starts_with($path, $m[1] . '/')) && strlen($m[1]) > strlen($aktif)) {
        $aktif = $m[1];
    }
}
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
    <link rel="stylesheet" href="<?= base_url('assets/literia.css') ?>">
<body class="dash">

<div class="dash-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= site_url('/') ?>">
            <i class="bi bi-book-half"></i><span>LITERIA</span>
        </a>

        <div class="side-user">
            <?php if (! empty($fotoUser)): ?>
                <img class="avatar avatar-lg" src="<?= base_url('uploads/profil/' . $fotoUser) ?>" alt="Foto profil">
            <?php else: ?>
                <span class="avatar avatar-lg"><?= esc($inisial) ?></span>
            <?php endif; ?>
            <div class="side-user-info">
                <strong><?= esc($namaUser) ?></strong>
                <span class="badge"><?= esc($roleUser) ?></span>
            </div>
        </div>

        <nav class="side-menu">
            <?php foreach ($menu as $m): ?>
                <a href="<?= site_url($m[1]) ?>" class="<?= $m[1] === $aktif ? 'active' : '' ?>">
                    <i class="bi <?= $m[2] ?>"></i> <?= esc($m[0]) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="side-bottom">
            <a href="<?= site_url('/') ?>"><i class="bi bi-house"></i> Lihat Website</a>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </aside>

    <div class="side-overlay" id="sideOverlay"></div>

    <div class="dash-main">
        <div class="dash-topbar">
            <button class="nav-toggle-dash" id="sideToggle" type="button" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="brand-mini">LITERIA</span>
        </div>

        <main class="dash-content">
            <div class="flash-fixed" id="flash">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                        <?php endif; ?>

                <?= view('partials/errors') ?>
            </div>

            <?= $this->renderSection('isi') ?>
        </main>
    </div>
</div>

<script>
    // Sidebar versi HP/tablet: buka dan tutup
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sideOverlay');
    function toggleSidebar(buka) {
        sidebar.classList.toggle('open', buka);
        overlay.classList.toggle('show', buka);
    }
    document.getElementById('sideToggle').addEventListener('click', function () { toggleSidebar(true); });
    overlay.addEventListener('click', function () { toggleSidebar(false); });
    // Notifikasi: klik untuk menutup, pesan sukses hilang sendiri setelah 6 detik
    document.querySelectorAll('#flash > div').forEach(function (el) {
        el.addEventListener('click', function () { el.remove(); });
        if (el.classList.contains('alert-success')) {
            setTimeout(function () { el.remove(); }, 6000);
        }
    });
</script>
<script src="<?= base_url('assets/literia.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>