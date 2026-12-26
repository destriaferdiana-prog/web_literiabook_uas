<?= $this->extend('layouts/dashboard') ?>

<?php
$edit  = $buku !== null;
$judul = $edit ? 'Edit Buku' : 'Tambah Buku';
$aksi  = $edit ? site_url('buku-saya/' . $buku['id'] . '/update') : site_url('buku-saya/simpan');
?>

<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="dash-title">
    <h1><?= esc($judul) ?></h1>
    <p><?= $edit ? 'Perbarui data buku Anda.' : 'Isi data buku yang ingin Anda jual.' ?></p>
</div>

<div class="card form-card">
    <form id="formBuku" action="<?= $aksi ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="form-group">
            <label>Sampul Buku <small>(wajib untuk buku baru, JPG/PNG/WebP, maks. 1 MB)</small></label>
            <div class="photo-field">
                <div class="cover-preview" id="sampulPreview">
                    <?php if ($edit && ! empty($buku['gambar'])): ?>
                        <img src="<?= url_sampul($buku['gambar']) ?>" alt="Sampul">
                    <?php else: ?>
                        <i class="bi bi-book"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <input type="file" id="sampul" name="sampul" accept="image/jpeg,image/png,image/webp" <?= $edit ? "" : "required" ?>>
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
                   value="<?= esc(old('nama_buku', $buku['nama_buku'] ?? '')) ?>" minlength="3" maxlength="150" required>
        </div>

        <div class="form-group">
            <label for="penulis">Penulis</label>
            <input class="form-control" type="text" id="penulis" name="penulis"
                   value="<?= esc(old('penulis', $buku['penulis'] ?? '')) ?>" minlength="2" maxlength="100" required>
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <?php $pilih = (string) old('category_id', $buku['category_id'] ?? ''); ?>
            <select class="form-control" id="category_id" name="category_id" required>
                <option value="">-- Pilih kategori --</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= $pilih === (string) $k['id'] ? 'selected' : '' ?>>
                        <?= esc($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input class="form-control" type="number" id="harga" name="harga" min="1" step="1"
                       value="<?= esc(old('harga', $buku['harga'] ?? '')) ?>" required>
            </div>
            <div class="form-group">
                <label for="stok">Stok</label>
                <input class="form-control" type="number" id="stok" name="stok" min="0" step="1"
                       value="<?= esc(old('stok', $buku['stok'] ?? '1')) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi <small>(opsional)</small></label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" maxlength="2000"><?= esc(old('deskripsi', $buku['deskripsi'] ?? '')) ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Buku' ?></button>
            <a class="btn btn-outline" href="<?= site_url('buku-saya') ?>">Batal</a>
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
    var awal      = boxFile.innerHTML; // tampilan saat ini, dipakai untuk mengembalikan preview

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