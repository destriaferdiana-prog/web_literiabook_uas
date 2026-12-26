<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Katalog Buku<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<div class="page-title">
    <h1>Katalog Buku</h1>
    <p>Temukan buku favorit Anda dari seluruh penjual.</p>
</div>

<section class="section" id="kategori">
    <div class="chips">
        <a class="chip <?= $f['kategori'] === '' ? 'active' : '' ?>" href="<?= site_url('katalog') ?>">Semua</a>
        <?php foreach ($kategori as $k): ?>
            <a class="chip <?= $f['kategori'] === $k['slug'] ? 'active' : '' ?>"
               href="<?= site_url('katalog') . '?kategori=' . urlencode($k['slug']) ?>">
                <?= esc($k['nama_kategori']) ?> <small>(<?= (int) $k['jumlah'] ?>)</small>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<form class="card filter-bar" method="get" action="<?= site_url('katalog') ?>">
    <div class="form-group">
        <label for="q">Cari buku</label>
        <input class="form-control" type="text" id="q" name="q" value="<?= esc($f['q']) ?>" placeholder="Judul atau penulis">
    </div>
    <div class="form-group">
        <label for="kategori_f">Kategori</label>
        <select class="form-control" id="kategori_f" name="kategori">
            <option value="">Semua</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= esc($k['slug']) ?>" <?= $f['kategori'] === $k['slug'] ? 'selected' : '' ?>>
                    <?= esc($k['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="harga_min">Harga min (Rp)</label>
        <input class="form-control" type="number" min="0" id="harga_min" name="harga_min" value="<?= esc($f['harga_min']) ?>">
    </div>
    <div class="form-group">
        <label for="harga_max">Harga maks (Rp)</label>
        <input class="form-control" type="number" min="0" id="harga_max" name="harga_max" value="<?= esc($f['harga_max']) ?>">
    </div>
    <div class="form-group">
        <label for="urut">Urutkan</label>
        <select class="form-control" id="urut" name="urut">
            <option value="" <?= $f['urut'] === '' ? 'selected' : '' ?>>Terbaru</option>
            <option value="termurah" <?= $f['urut'] === 'termurah' ? 'selected' : '' ?>>Harga termurah</option>
            <option value="termahal" <?= $f['urut'] === 'termahal' ? 'selected' : '' ?>>Harga termahal</option>
        </select>
    </div>
    <div class="filter-actions">
        <button class="btn btn-primary" type="submit"><i class="bi bi-funnel"></i> Terapkan</button>
        <a class="btn btn-outline" href="<?= site_url('katalog') ?>">Reset</a>
    </div>
</form>

<p class="result-info">Menampilkan <strong><?= (int) $total ?></strong> buku</p>

<?php if (empty($produk)): ?>
    <div class="card empty">Tidak ada buku yang cocok dengan pencarian Anda.</div>
<?php else: ?>
    <div class="book-grid">
        <?php foreach ($produk as $b): ?>
            <?= view('partials/kartu_buku', ['b' => $b], ['saveData' => false]) ?>
        <?php endforeach; ?>
    </div>

    <?= $pager->links() ?>
<?php endif; ?>

<?= $this->endSection() ?>