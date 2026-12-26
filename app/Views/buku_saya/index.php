<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Buku Saya<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="page-head">
    <div class="dash-title">
        <h1>Buku Saya</h1>
        <p>Buku yang Anda jual di LITERIA.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('buku-saya/tambah') ?>"><i class="bi bi-plus-circle"></i> Tambah Buku</a>
</div>

<?php if (empty($buku)): ?>
    <div class="card empty">
        Anda belum menjual buku.
        <div style="margin-top:12px;">
            <a class="btn btn-primary" href="<?= site_url('buku-saya/tambah') ?>"><i class="bi bi-plus-circle"></i> Tambah Buku Pertama</a>
        </div>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:70px;">Sampul</th>
                    <th>Nama Buku</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($buku as $b): ?>
                    <tr>
                        <td>
                            <?php if (! empty($b['gambar'])): ?>
                                <img class="cover-thumb" src="<?= url_sampul($b['gambar']) ?>" alt="Sampul">
                            <?php else: ?>
                                <span class="cover-thumb cover-empty"><i class="bi bi-book"></i></span>
                            <?php endif; ?>
                        </td>
                        <td><a href="<?= site_url('buku/' . $b['id']) ?>"><?= esc($b['nama_buku']) ?></a></td>
                        <td><?= esc($b['nama_kategori']) ?></td>
                        <td><?= rupiah($b['harga']) ?></td>
                        <td><?= (int) $b['stok'] ?></td>
                        <td>
                            <div class="aksi">
                                <a class="btn btn-outline btn-sm" href="<?= site_url('buku-saya/' . $b['id'] . '/edit') ?>">Edit</a>
                                <form action="<?= site_url('buku-saya/' . $b['id'] . '/hapus') ?>" method="post"
                                      onsubmit="return confirm('Hapus buku ini? Tindakan ini tidak bisa dibatalkan.');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-hapus btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>