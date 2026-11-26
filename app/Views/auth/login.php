<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Login<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<style>
    .login-wrapper {
        max-width: 440px;
    }
    .login-wrapper h1 {
        margin: 0 0 18px 0;
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
    }
    .login-card {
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
    .btn-masuk {
        background-color: #0f766e;
        color: #ffffff;
        border: none;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 4px;
        cursor: pointer;
    }
    .btn-masuk:hover {
        background-color: #115e59;
    }
    .register-hint {
        margin-top: 16px;
        font-size: 14px;
        color: #1e293b;
    }
    .register-hint a {
        color: #1d4ed8;
        text-decoration: underline;
    }
</style>

<div class="login-wrapper">
    <h1>Login</h1>

    <div class="login-card">
        <form action="/login" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-masuk">Masuk</button>
        </form>
    </div>

    <p class="register-hint">
        Belum punya akun? <a href="/register">Daftar</a>
    </p>
</div>
<?= $this->endSection() ?>