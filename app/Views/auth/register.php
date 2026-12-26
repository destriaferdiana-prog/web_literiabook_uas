<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Register<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="auth-box auth-box-wide">
    <div class="auth-head">
        <i class="bi bi-person-plus"></i>
        <h1>Buat Akun LITERIA</h1>
        <p>Daftar untuk membeli dan menjual buku.</p>
    </div>

    <?= view('partials/errors') ?>

    <div class="card">
        <form id="formRegister" action="<?= site_url('register') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label>Foto Profil <small>(opsional, JPG/PNG/WebP, maks. 2 MB)</small></label>
                <div class="photo-field">
                    <div class="photo-preview" id="fotoPreview"><i class="bi bi-person"></i></div>
                    <div>
                        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                        <div class="form-hint" id="fotoError" style="color:var(--danger);"></div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input class="form-control" type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" minlength="3" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" minlength="5" maxlength="255" required><?= esc(old('alamat')) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= esc(old('email')) ?>" maxlength="120" placeholder="nama@gmail.com" required>
                </div>
                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input class="form-control" type="tel" id="telepon" name="telepon" value="<?= esc(old('telepon')) ?>"
                           placeholder="081234567890" pattern="(\+62|62|0)8[0-9]{8,12}" title="Contoh: 081234567890" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password <small>(min. 8 karakter)</small></label>
                    <div class="input-icon">
                        <input class="form-control" type="password" id="password" name="password" minlength="8" maxlength="72" required>
                        <button class="toggle-pw" type="button" data-target="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password_confirm">Konfirmasi Password</label>
                    <div class="input-icon">
                        <input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="8" maxlength="72" required>
                        <button class="toggle-pw" type="button" data-target="password_confirm" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
            </div>
            <div class="form-hint" id="pwError" style="color:var(--danger); margin:-8px 0 14px;"></div>

            <div class="form-group">
                <label for="captcha">CAPTCHA</label>
                <div class="captcha-box">
                    <span class="captcha-q"><?= esc($captchaSoal) ?></span>
                    <input class="form-control" type="text" id="captcha" name="captcha" placeholder="Isi Kode" autocomplete="off" required>
                    <a href="<?= site_url('register') ?>" title="Ganti kode"><i class="bi bi-arrow-repeat"></i> Kode baru</a>
                </div>
                <div class="form-hint">Ketik 5 huruf yang tampil di atas (perhatikan huruf besar dan kecil) untuk membuktikan Anda bukan robot.</div>
            </div>

            <button class="btn btn-primary btn-block" type="submit">Buat Akun</button>
        </form>
    </div>
    <p class="auth-switch">Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a></p>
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
    var kosong    = '<i class="bi bi-person"></i>';

    inputFoto.addEventListener('change', function () {
        errFoto.textContent = '';
        var f = this.files[0];

        if (!f) { boxFoto.innerHTML = kosong; return; }

        if (['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1) {
            errFoto.textContent = 'Format harus JPG, PNG, atau WebP.';
            this.value = ''; boxFoto.innerHTML = kosong; return;
        }
        if (f.size > 2 * 1024 * 1024) {
            errFoto.textContent = 'Ukuran foto maksimal 2 MB.';
            this.value = ''; boxFoto.innerHTML = kosong; return;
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
    document.getElementById('formRegister').addEventListener('submit', function (e) {
        var ok = document.getElementById('password').value === document.getElementById('password_confirm').value;
        document.getElementById('pwError').textContent = ok ? '' : 'Konfirmasi password tidak sama dengan password.';
        if (!ok) { e.preventDefault(); }
    });
</script>
<?= $this->endSection() ?>