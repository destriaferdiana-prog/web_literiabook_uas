<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Daftar Akun<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<style>
    .auth-wrapper {
        max-width: 440px;
    }
    .auth-wrapper h1 {
        margin: 0 0 18px 0;
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
    }
    .alert-error {
        background-color: #fde2e4;
        color: #9b1c1c;
        border: 1px solid #f8b4b4;
        padding: 14px 18px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    .error-list {
        margin: 0;
        padding-left: 18px;
    }
    .error-list li {
        margin-bottom: 4px;
    }
    .error-list li:last-child {
        margin-bottom: 0;
    }
    .auth-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 22px 24px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .form-group {
        margin-bottom: 14px;
    }
    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
    }
    .form-group input {
        width: 100%;
        padding: 9px 12px;
        font-size: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        background-color: #ffffff;
    }
    .form-group input:focus {
        outline: none;
        border-color: #0f766e;
    }
    .btn-daftar {
        background-color: #0f766e;
        color: #ffffff;
        border: none;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 4px;
        cursor: pointer;
    }
    .btn-daftar:hover {
        background-color: #115e59;
    }
    .auth-hint {
        margin-top: 16px;
        font-size: 14px;
        color: #1e293b;
    }
    .auth-hint a {
        color: #1d4ed8;
        text-decoration: underline;
    }
</style>

<div class="auth-wrapper">
    <h1>Daftar Akun</h1>

    <?php $errors = session()->getFlashdata('errors') ?? ($validation ?? null); ?>
    <?php if (! empty($errors)): ?>
        <div class="alert-error">
            <ul class="error-list">
                <?php if (is_array($errors)): ?>
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?= $errors->listErrors() ?>
                <?php endif; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="auth-card">
        <form action="/register" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password (min. 8 karakter)</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirm">Ulangi Password</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit" class="btn-daftar">Daftar</button>
        </form>
    </div>

    <p class="auth-hint">
        Sudah punya akun? <a href="/login">Login</a>
    </p>
</div>
<?= $this->endSection() ?>