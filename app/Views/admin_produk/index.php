<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Kelola Produk<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<?php $mulai = ($pager->getCurrentPage() - 1) * $pager->getPerPage(); ?>
<div class="page-head">
    <div class="dash-title">
        <h1>Kelola Produk</h1>
        <p>Seluruh buku dari semua penjual di LITERIA.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/produk/tambah') ?>"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
</div>

<form class="search-bar" method="get" action="<?= site_url('admin/produk') ?>">
    <input class="form-control" type="search" name="q" value="<?= esc($cari) ?>" placeholder="Cari judul atau penulis...">
    <select class="form-control" name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= (int) $k['id'] ?>" <?= $filter === (int) $k['id'] ? 'selected' : '' ?>>
                <?= esc($k['nama_kategori']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
    <?php if ($cari !== '' || $filter > 0): ?>
        <a class="btn btn-outline" href="<?= site_url('admin/produk') ?>">Reset</a>
    <?php endif; ?>
</form>

<p class="result-info"><?= (int) $pager->getTotal() ?> buku ditemukan.</p>

<?php if (empty($produk)): ?>
    <div class="card empty">Belum ada buku yang cocok.</div>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th style="width:70px;">Foto Buku</th>
                    <th>Nama Buku</th>
                    <th>Penulis</th>
                    <th>Penjual</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produk as $i => $b): ?>
                    <tr>
                        <td><?= $mulai + $i + 1 ?></td>
                        <td>
                            <?php if (! empty($b['gambar'])): ?>
                                <img class="cover-thumb" src="<?= url_sampul($b['gambar']) ?>" alt="Sampul">
                            <?php else: ?>
                                <span class="cover-thumb cover-empty"><i class="bi bi-book"></i></span>
                            <?php endif; ?>
                        </td>
                        <td><a href="<?= site_url('buku/' . $b['id']) ?>"><?= esc($b['nama_buku']) ?></a></td>
                        <td><?= esc($b['penulis']) ?></td>
                        <td><?= esc($b['penjual']) ?></td>
                        <td><?= esc($b['nama_kategori']) ?></td>
                        <td><?= rupiah($b['harga']) ?></td>
                        <td>
                            <?php if ((int) $b['stok'] <= 5): ?>
                                <span class="badge badge-low"><?= (int) $b['stok'] === 0 ? 'Habis' : (int) $b['stok'] ?></span>
                            <?php else: ?>
                                <?= (int) $b['stok'] ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="aksi">
                                <a class="btn btn-outline btn-sm" href="<?= site_url('admin/produk/' . $b['id'] . '/edit') ?>">Edit</a>
                                <form action="<?= site_url('admin/produk/' . $b['id'] . '/hapus') ?>" method="post"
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

    <?php if ($pager->getPageCount() > 1): ?>
        <?= $pager->links() ?>
    <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>