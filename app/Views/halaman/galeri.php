<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Galeri<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<div class="page-title">
    <h1>Galeri LITERIA</h1>
    <p>Koleksi sampul buku pilihan berdasarkan kategori.</p>
</div>

<?php if (empty($galeri)): ?>
    <div class="card empty">Belum ada gambar di galeri.</div>
<?php else: ?>
    <?php foreach ($galeri as $grup): ?>
        <section class="section">
            <div class="section-head gallery-head">
                <h2><?= esc($grup['kategori']) ?></h2>
                <a class="btn btn-outline btn-sm" href="<?= site_url('katalog') ?>">
                    Lihat Katalog <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="gallery-grid">
                <?php foreach ($grup['items'] as $item): ?>
                    <figure class="gallery-card">
                        <div class="gallery-img">
                            <img src="<?= esc($item['src']) ?>" alt="<?= esc($item['judul']) ?>" loading="lazy">
                        </div>
                        <figcaption><?= esc($item['judul']) ?></figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>