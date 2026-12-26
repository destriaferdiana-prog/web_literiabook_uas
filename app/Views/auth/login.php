<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Login<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="auth-box">
    <div class="auth-head">
        <i class="bi bi-book-half"></i>
        <h1>Selamat Datang Kembali</h1>
        <p>Masuk ke akun LITERIA Anda.</p>
    </div>

    <?= view('partials/errors') ?>

    <div class="card">
        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email"
                       value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon">
                    <input class="form-control" type="password" id="password" name="password" required>
                    <button class="toggle-pw" type="button" data-target="password" aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="captcha">CAPTCHA</label>
                <div class="captcha-box">
                    <span class="captcha-q"><?= esc($captchaSoal) ?></span>
                    <input class="form-control" type="text" id="captcha" name="captcha" placeholder="Isi Kode" autocomplete="off" required>
                    <a href="<?= site_url('login') ?>" title="Ganti kode"><i class="bi bi-arrow-repeat"></i> Kode baru</a>
                </div>
                <div class="form-hint">Ketik 5 huruf yang tampil di atas (perhatikan huruf besar dan kecil).</div>
            </div>

            <button class="btn btn-primary btn-block" type="submit">Login</button>
        </form>
    </div>
    <p class="auth-switch">Belum punya akun? <a href="<?= site_url('register') ?>">Register</a></p>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Tombol tampilkan/sembunyikan password
    document.querySelectorAll('.toggle-pw').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var icon  = btn.querySelector('i');
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            icon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
<?= $this->endSection() ?>