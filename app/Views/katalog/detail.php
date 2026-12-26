<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?><?= esc($buku['nama_buku']) ?><?= $this->endSection() ?>

<?= $this->section('isi') ?>

<nav class="breadcrumb">
    <a href="<?= site_url('/') ?>">Beranda</a> <i class="bi bi-chevron-right"></i>
    <a href="<?= site_url('katalog') ?>">Katalog</a> <i class="bi bi-chevron-right"></i>
    <a href="<?= site_url('katalog') . '?kategori=' . urlencode($buku['kategori_slug']) ?>"><?= esc($buku['nama_kategori']) ?></a>
</nav>

<div class="detail">
    <div class="detail-cover"><?= cover_html($buku) ?></div>

    <div class="detail-info">
        <h1><?= esc($buku['nama_buku']) ?></h1>
        <div class="detail-author">Oleh <strong><?= esc($buku['penulis']) ?></strong></div>

        <div class="price-big"><?= rupiah($buku['harga']) ?></div>

        <table class="spec-table">
            <tbody>
                <tr><th>Penulis</th><td><?= esc($buku['penulis']) ?></td></tr>
                <tr>
                    <th>Kategori</th>
                    <td><a href="<?= site_url('katalog') . '?kategori=' . urlencode($buku['kategori_slug']) ?>"><?= esc($buku['nama_kategori']) ?></a></td>
                </tr>
                <tr><th>Kondisi</th><td><span class="badge"><?= $buku['kondisi'] === 'bekas' ? 'Bekas' : 'Baru' ?></span></td></tr>
                <tr>
                    <th>Stok</th>
                    <td>
                        <?php if ((int) $buku['stok'] > 0): ?>
                            <?= (int) $buku['stok'] ?> buku
                        <?php else: ?>
                            <span class="book-soldout">Stok habis</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="seller-box">
            <small>Dijual oleh</small>
            <strong><i class="bi bi-shop"></i> <?= esc($buku['penjual']) ?></strong>
        </div>

        <h3>Deskripsi</h3>
        <p class="detail-desc">
            <?= ! empty($buku['deskripsi']) ? nl2br(esc($buku['deskripsi'])) : 'Belum ada deskripsi untuk buku ini.' ?>
        </p>

        <?php
        $pesanBeli = "Halo {$buku['penjual']}, saya tertarik membeli buku:\n"
            . "- Judul: {$buku['nama_buku']}\n"
            . "- Harga: " . rupiah($buku['harga']) . "\n"
            . "- Link: " . site_url('buku/' . $buku['id']) . "\n\n"
            . "Apakah stok masih tersedia?";
        $urlWaPenjual = url_wa($buku['penjual_telepon'] ?? '', $pesanBeli);
        ?>

        <div class="detail-actions">
            <?php if ((int) $buku['stok'] < 1): ?>
                <button class="btn btn-wa" type="button" disabled><i class="bi bi-x-circle"></i> Stok Habis</button>
            <?php elseif ($urlWaPenjual !== ''): ?>
                <a class="btn btn-wa" href="<?= esc($urlWaPenjual, 'attr') ?>" target="_blank" rel="noopener">
                    <i class="bi bi-whatsapp"></i> Beli via WhatsApp
                </a>
            <?php else: ?>
                <span class="wa-empty">Penjual belum mencantumkan nomor WhatsApp.</span>
            <?php endif; ?>
            <a class="btn btn-outline" href="<?= site_url('katalog') ?>"><i class="bi bi-arrow-left"></i> Kembali ke katalog</a>
        </div>
    </div>
</div>

<?php if (! empty($terkait)): ?>
    <section class="section" style="margin-top:40px;">
        <div class="section-head"><h2>Buku Terkait</h2></div>
        <div class="book-grid">
            <?php foreach ($terkait as $b): ?>
                <?= view('partials/kartu_buku', ['b' => $b], ['saveData' => false]) ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?= $this->endSection() ?>