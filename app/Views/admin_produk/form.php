<?= $this->extend('layouts/dashboard') ?>

<?php
$edit  = $produk !== null;
$p     = $produk ?? [];
$judul = $edit ? 'Edit Buku' : 'Tambah Buku';
$aksi  = $edit ? site_url('admin/produk/' . $p['id'] . '/update') : site_url('admin/produk/simpan');
?>

<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="dash-title">
    <h1><?= esc($judul) ?></h1>
    <p><?= $edit ? 'Perbarui data buku ' . esc($p['nama_buku']) . '.' : 'Tambahkan buku atas nama penjual yang dipilih.' ?></p>
</div>

<div class="card form-card">
    <form id="formProduk" action="<?= $aksi ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="form-group">
            <label>Sampul Buku <small>(wajib untuk buku baru, JPG/PNG/WebP, maks. 1 MB)</small></label>
            <div class="photo-field">
                <div class="cover-preview" id="sampulPreview">
                    <?php if ($edit && ! empty($p['gambar'])): ?>
                        <img src="<?= url_sampul($p['gambar']) ?>" alt="Sampul">
                    <?php else: ?>
                        <i class="bi bi-book"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <input type="file" id="sampul" name="sampul" accept="image/jpeg,image/png,image/webp" <?= isset($edit) && ! $edit ? "required" : "" ?>>
                    <?php if ($edit): ?>
                        <div class="form-hint">Kosongkan jika tidak ingin mengganti sampul.</div>
                    <?php endif; ?>
                    <div class="form-hint" id="sampulError" style="color:var(--danger);"></div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="nama_buku">Nama Buku</label>
            <input class="form-control" type="text" id="nama_buku" name="nama_buku"
                   value="<?= esc(old('nama_buku', $p['nama_buku'] ?? '')) ?>" minlength="3" maxlength="150" required>
        </div>

        <div class="form-group">
            <label for="penulis">Penulis</label>
            <input class="form-control" type="text" id="penulis" name="penulis"
                   value="<?= esc(old('penulis', $p['penulis'] ?? '')) ?>" minlength="2" maxlength="100" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="user_id">Penjual</label>
                <?php $pilihPenjual = (string) old('user_id', $p['user_id'] ?? ''); ?>
                <select class="form-control" id="user_id" name="user_id" required>
                    <option value="">-- Pilih penjual --</option>
                    <?php foreach ($penjual as $row): ?>
                        <option value="<?= (int) $row['id'] ?>" <?= $pilihPenjual === (string) $row['id'] ? 'selected' : '' ?>>
                            <?= esc($row['nama']) ?> (<?= esc($row['email']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="category_id">Kategori</label>
                <?php $pilihKategori = (string) old('category_id', $p['category_id'] ?? ''); ?>
                <select class="form-control" id="category_id" name="category_id" required>
                    <option value="">-- Pilih kategori --</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= (int) $k['id'] ?>" <?= $pilihKategori === (string) $k['id'] ? 'selected' : '' ?>>
                            <?= esc($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kondisi">Kondisi</label>
                <?php $pilihKondisi = (string) old('kondisi', $p['kondisi'] ?? 'baru'); ?>
                <select class="form-control" id="kondisi" name="kondisi" required>
                    <option value="baru" <?= $pilihKondisi === 'baru' ? 'selected' : '' ?>>baru</option>
                    <option value="bekas" <?= $pilihKondisi === 'bekas' ? 'selected' : '' ?>>bekas</option>
                </select>
            </div>
            <div class="form-group">
                <label for="stok">Stok</label>
                <input class="form-control" type="number" id="stok" name="stok" min="0" step="1"
                       value="<?= esc(old('stok', $p['stok'] ?? '1')) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input class="form-control" type="number" id="harga" name="harga" min="1" step="1"
                   value="<?= esc(old('harga', $p['harga'] ?? '')) ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi <small>(opsional)</small></label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" maxlength="2000"><?= esc(old('deskripsi', $p['deskripsi'] ?? '')) ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Buku' ?></button>
            <a class="btn btn-outline" href="<?= site_url('admin/produk') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Preview sampul + cek format dan ukuran di sisi browser
    var inputFile = document.getElementById('sampul');
    var boxFile   = document.getElementById('sampulPreview');
    var errFile   = document.getElementById('sampulError');
    var awal      = boxFile.innerHTML;

    inputFile.addEventListener('change', function () {
        errFile.textContent = '';
        var f = this.files[0];

        if (!f) { boxFile.innerHTML = awal; return; }

        if (['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1) {
            errFile.textContent = 'Format harus JPG, PNG, atau WebP.';
            this.value = ''; boxFile.innerHTML = awal; return;
        }
        if (f.size > 1024 * 1024) {
            errFile.textContent = 'Ukuran sampul maksimal 1 MB.';
            this.value = ''; boxFile.innerHTML = awal; return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            boxFile.innerHTML = '';
            var img = document.createElement('img');
            img.src = e.target.result;
            boxFile.appendChild(img);
        };
        reader.readAsDataURL(f);
    });
</script>
<?= $this->endSection() ?>