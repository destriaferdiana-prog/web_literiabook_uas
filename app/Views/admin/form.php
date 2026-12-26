<?= $this->extend('layouts/dashboard') ?>

<?php
$edit  = $akun !== null;
$judul = $edit ? 'Edit Pengguna' : 'Tambah Pengguna';
$aksi  = $edit ? site_url('admin/pengguna/' . $akun['id'] . '/update') : site_url('admin/pengguna/simpan');
?>

<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="dash-title">
    <h1><?= esc($judul) ?></h1>
    <p><?= $edit ? 'Perbarui data akun ' . esc($akun['nama']) . '.' : 'Buat akun baru untuk pengguna LITERIA.' ?></p>
</div>

<div class="card form-card">
    <form id="formPengguna" action="<?= $aksi ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="form-group">
            <label>Foto Profil <small>(opsional, JPG/PNG/WebP, maks. 1 MB)</small></label>
            <div class="photo-field">
                <div class="photo-preview" id="fotoPreview">
                    <?php if ($edit && ! empty($akun['foto'])): ?>
                        <img src="<?= base_url('uploads/profil/' . $akun['foto']) ?>" alt="Foto profil">
                    <?php else: ?>
                        <i class="bi bi-person"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                    <?php if ($edit): ?>
                        <div class="form-hint">Kosongkan jika tidak ingin mengganti foto.</div>
                    <?php endif; ?>
                    <div class="form-hint" id="fotoError" style="color:var(--danger);"></div>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input class="form-control" type="text" id="nama" name="nama"
                   value="<?= esc(old('nama', $akun['nama'] ?? '')) ?>" minlength="3" maxlength="100" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" minlength="5" maxlength="255" required><?= esc(old('alamat', $akun['alamat'] ?? '')) ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email"
                       value="<?= esc(old('email', $akun['email'] ?? '')) ?>" maxlength="120" required>
            </div>
            <div class="form-group">
                <label for="telepon">Nomor Telepon</label>
                <input class="form-control" type="tel" id="telepon" name="telepon"
                       value="<?= esc(old('telepon', $akun['telepon'] ?? '')) ?>"
                       placeholder="081234567890" pattern="(\+62|62|0)8[0-9]{8,12}" title="Contoh: 081234567890" required>
            </div>
        </div>

        <?php if ($edit): ?>
            <div class="form-group">
                <label>Role</label>
                <div><span class="badge"><?= esc($akun['role']) ?></span></div>
                <div class="form-hint">Role diubah lewat tabel di halaman Kelola Pengguna.</div>
            </div>
        <?php else: ?>
            <div class="form-group">
                <label for="role">Role</label>
                <?php $pilihRole = (string) old('role', 'user'); ?>
                <select class="form-control" id="role" name="role" required>
                    <option value="user" <?= $pilihRole === 'user' ? 'selected' : '' ?>>user</option>
                    <option value="admin" <?= $pilihRole === 'admin' ? 'selected' : '' ?>>admin</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="form-row">
            <div class="form-group">
                <label for="password"><?= $edit ? 'Password Baru' : 'Password' ?> <small>(<?= $edit ? 'kosongkan jika tidak diganti, ' : '' ?>min. 8 karakter)</small></label>
                <div class="input-icon">
                    <input class="form-control" type="password" id="password" name="password" minlength="8" maxlength="72"
                           autocomplete="new-password" <?= $edit ? '' : 'required' ?>>
                    <button class="toggle-pw" type="button" data-target="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <div class="form-group">
                <label for="password_confirm">Konfirmasi Password</label>
                <div class="input-icon">
                    <input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="8" maxlength="72"
                           autocomplete="new-password" <?= $edit ? '' : 'required' ?>>
                    <button class="toggle-pw" type="button" data-target="password_confirm" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                </div>
            </div>
        </div>
        <div class="form-hint" id="pwError" style="color:var(--danger); margin:-8px 0 14px;"></div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Pengguna' ?></button>
            <a class="btn btn-outline" href="<?= site_url('admin/pengguna') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Tampilkan/sembunyikan password
    document.querySelectorAll('.toggle-pw').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var icon  = btn.querySelector('i');
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            icon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    // Preview foto + cek format dan ukuran di sisi browser
    var inputFoto = document.getElementById('foto');
    var boxFoto   = document.getElementById('fotoPreview');
    var errFoto   = document.getElementById('fotoError');
    var awal      = boxFoto.innerHTML;

    inputFoto.addEventListener('change', function () {
        errFoto.textContent = '';
        var f = this.files[0];

        if (!f) { boxFoto.innerHTML = awal; return; }

        if (['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1) {
            errFoto.textContent = 'Format harus JPG, PNG, atau WebP.';
            this.value = ''; boxFoto.innerHTML = awal; return;
        }
        if (f.size > 1024 * 1024) {
            errFoto.textContent = 'Ukuran foto maksimal 1 MB.';
            this.value = ''; boxFoto.innerHTML = awal; return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            boxFoto.innerHTML = '';
            var img = document.createElement('img');
            img.src = e.target.result;
            boxFoto.appendChild(img);
        };
        reader.readAsDataURL(f);
    });

    // Password dan konfirmasi harus sama
    document.getElementById('formPengguna').addEventListener('submit', function (e) {
        var ok = document.getElementById('password').value === document.getElementById('password_confirm').value;
        document.getElementById('pwError').textContent = ok ? '' : 'Konfirmasi password tidak sama dengan password.';
        if (!ok) { e.preventDefault(); }
    });
</script>
<?= $this->endSection() ?>