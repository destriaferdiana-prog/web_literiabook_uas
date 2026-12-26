<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Reset Password<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="dash-title">
    <h1>Reset Password</h1>
    <p>Atur password baru untuk <strong><?= esc($akun['nama']) ?></strong> (<?= esc($akun['email']) ?>).</p>
</div>

<div class="card form-card">
    <form id="formReset" action="<?= site_url('admin/pengguna/' . $akun['id'] . '/password') ?>" method="post" autocomplete="off">
        <?= csrf_field() ?>

        <div class="pw-tools">
            <button type="button" class="btn btn-outline btn-sm" id="btnAcak"><i class="bi bi-magic"></i> Buat password acak</button>
            <span class="form-hint">Catat password ini, lalu berikan kepada pengguna. Pengguna dapat menggantinya di menu Profil Saya.</span>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">Password baru <small>(min. 8 karakter)</small></label>
                <div class="input-icon">
                    <input class="form-control" type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                    <button class="toggle-pw" type="button" data-target="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                </div>
            </div>
            <div class="form-group">
                <label for="password_confirm">Konfirmasi password</label>
                <div class="input-icon">
                    <input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="8" maxlength="72" autocomplete="new-password" required>
                    <button class="toggle-pw" type="button" data-target="password_confirm" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                </div>
            </div>
        </div>
        <div class="form-hint" id="pwError" style="color:var(--danger); margin-bottom:10px;"></div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan Password Baru</button>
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

    // Buat password acak 10 karakter (tanpa huruf yang mirip angka)
    document.getElementById('btnAcak').addEventListener('click', function () {
        var huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        var acak  = new Uint32Array(10);
        crypto.getRandomValues(acak);
        var hasil = '';
        for (var i = 0; i < acak.length; i++) { hasil += huruf.charAt(acak[i] % huruf.length); }

        ['password', 'password_confirm'].forEach(function (id) {
            var el = document.getElementById(id);
            el.value = hasil;
            el.type  = 'text';
        });
        document.getElementById('pwError').textContent = '';
    });

    // Password dan konfirmasi harus sama
    document.getElementById('formReset').addEventListener('submit', function (e) {
        var ok = document.getElementById('password').value === document.getElementById('password_confirm').value;
        document.getElementById('pwError').textContent = ok ? '' : 'Konfirmasi password tidak sama dengan password.';
        if (!ok) { e.preventDefault(); }
    });
</script>
<?= $this->endSection() ?>