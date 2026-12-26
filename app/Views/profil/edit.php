<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Edit Profil<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="dash-title">
    <h1>Edit Profil</h1>
    <p>Perbarui data diri, foto, dan password akun Anda.</p>
</div>

<div class="profil-wrap">
    <section class="card">
        <h2 class="card-title">Data Diri</h2>

        <div class="profil-meta">
            <span class="badge"><?= esc($akun['role']) ?></span>
            <span>Bergabung sejak <?= esc(date('d M Y', strtotime($akun['created_at']))) ?></span>
        </div>

        <form id="formProfil" action="<?= site_url('profil/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Foto Profil <small>(JPG/PNG/WebP, maks. 1 MB)</small></label>
                <div class="photo-field">
                    <div class="photo-preview" id="fotoPreview">
                        <?php if (! empty($akun['foto'])): ?>
                            <img src="<?= base_url('uploads/profil/' . $akun['foto']) ?>" alt="Foto profil">
                        <?php else: ?>
                            <i class="bi bi-person"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                        <div class="form-hint">Kosongkan jika tidak ingin mengganti foto.</div>
                        <div class="form-hint" id="fotoError" style="color:var(--danger);"></div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input class="form-control" type="text" id="nama" name="nama"
                       value="<?= esc(old('nama', $akun['nama'])) ?>" minlength="3" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" minlength="5" maxlength="255" required><?= esc(old('alamat', $akun['alamat'] ?? '')) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input class="form-control" type="email" id="email" name="email"
                           value="<?= esc(old('email', $akun['email'])) ?>" maxlength="120" required>
                </div>
                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input class="form-control" type="tel" id="telepon" name="telepon"
                           value="<?= esc(old('telepon', $akun['telepon'] ?? '')) ?>"
                           placeholder="081234567890" pattern="(\+62|62|0)8[0-9]{8,12}" title="Contoh: 081234567890" required>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a class="btn btn-outline" href="<?= site_url('profil') ?>">Batal</a>
            </div>
        </form>

        <?php
        $errPw = array_intersect_key(
            (array) session()->getFlashdata('errors'),
            array_flip(['password_lama', 'password_baru', 'password_baru_confirm'])
        );
        ?>
        <details class="pw-box" <?= $errPw !== [] ? 'open' : '' ?>>
            <summary><i class="bi bi-key"></i> Ganti password</summary>
            <p class="form-hint" style="margin-top:10px;">Lupa password lama? Hubungi admin lewat halaman Kontak untuk direset.</p>

            <form id="formPassword" action="<?= site_url('profil/password') ?>" method="post">
                <?= csrf_field() ?>

                <div class="pw-grid">
                    <div class="form-group">
                        <label for="password_lama">Password lama</label>
                        <div class="input-icon">
                            <input class="form-control" type="password" id="password_lama" name="password_lama" autocomplete="current-password" required>
                            <button class="toggle-pw" type="button" data-target="password_lama" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_baru">Password baru <small>(min. 8 karakter)</small></label>
                        <div class="input-icon">
                            <input class="form-control" type="password" id="password_baru" name="password_baru" minlength="8" maxlength="72" autocomplete="new-password" required>
                            <button class="toggle-pw" type="button" data-target="password_baru" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_baru_confirm">Konfirmasi password baru</label>
                        <div class="input-icon">
                            <input class="form-control" type="password" id="password_baru_confirm" name="password_baru_confirm" minlength="8" maxlength="72" autocomplete="new-password" required>
                            <button class="toggle-pw" type="button" data-target="password_baru_confirm" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                </div>

                <div class="form-hint" id="pwError" style="color:var(--danger); margin-bottom:10px;"></div>
                <button class="btn btn-outline btn-sm" type="submit">Simpan password</button>
            </form>
        </details>
    </section>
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
    var awal      = boxFoto.innerHTML; // tampilan foto saat ini, dipakai untuk mengembalikan preview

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

    // Password baru dan konfirmasi harus sama
    document.getElementById('formPassword').addEventListener('submit', function (e) {
        var ok = document.getElementById('password_baru').value === document.getElementById('password_baru_confirm').value;
        document.getElementById('pwError').textContent = ok ? '' : 'Konfirmasi password tidak sama dengan password baru.';
        if (!ok) { e.preventDefault(); }
    });
</script>
<?= $this->endSection() ?>