<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Beranda<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<section class="hero">
    <div class="hero-text">
        <span class="hero-eyebrow">LITERIA &middot; Bookstore &amp; Digital Reading</span>
        <h1>Temukan Cerita, Temukan Dunia Baru</h1>
        <p>Jelajahi koleksi buku baru dan bekas dari para penjual, atau jual buku Anda sendiri. Your Space, Your Stories.</p>
        <a class="btn btn-primary" href="<?= site_url('katalog') ?>">Jelajahi Buku <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="hero-covers">
        <?php foreach (array_slice($terbaru, 0, 3) as $i => $b): ?>
            <a class="hero-cover hero-cover-<?= $i ?>" href="<?= site_url('buku/' . $b['id']) ?>">
                <?= cover_html($b) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" id="kategori">
    <div class="section-head"><h2>Kategori Buku</h2></div>
    <div class="chips">
        <?php foreach ($kategori as $k): ?>
            <a class="chip" href="<?= site_url('katalog') . '?kategori=' . urlencode($k['slug']) ?>">
                <?= esc($k['nama_kategori']) ?> <small>(<?= (int) $k['jumlah'] ?>)</small>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php if (empty($terbaru)): ?>
    <div class="card empty">Belum ada buku. Jadilah yang pertama menjual buku di LITERIA.</div>
<?php else: ?>

    <section class="section">
        <div class="section-head">
            <h2>Harga Terbaik</h2>
            <a class="btn btn-outline btn-sm" href="<?= site_url('katalog') . '?urut=termurah' ?>">
                Lihat semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="book-grid">
            <?php foreach ($termurah as $b): ?>
                <?= view('partials/kartu_buku', ['b' => $b], ['saveData' => false]) ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>Buku Terbaru</h2>
            <a class="btn btn-outline btn-sm" href="<?= site_url('katalog') ?>">
                Lihat semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="book-grid">
            <?php foreach ($terbaru as $b): ?>
                <?= view('partials/kartu_buku', ['b' => $b], ['saveData' => false]) ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <div class="section-head"><h2>Rekomendasi untuk Anda</h2></div>
        <div class="book-grid">
            <?php foreach ($rekomendasi as $b): ?>
                <?= view('partials/kartu_buku', ['b' => $b], ['saveData' => false]) ?>
            <?php endforeach; ?>
        </div>
    </section>

<?php endif; ?>

<?= $this->endSection() ?>