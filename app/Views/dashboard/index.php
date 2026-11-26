<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<?php $role = session()->get('role') ?? 'user'; ?>
<style>
    .dash-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 22px 24px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .dash-card h1 {
        margin: 0 0 12px 0;
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
    }
    .dash-card p {
        margin: 0 0 12px 0;
        font-size: 15px;
        color: #1e293b;
    }
    .role-badge {
        display: inline-block;
        background-color: #6366f1;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .dash-card a {
        color: #1d4ed8;
        text-decoration: underline;
    }
</style>

<div class="dash-card">
    <h1>Dashboard</h1>
    <p>
        Halo, <strong><?= esc(session()->get('nama')) ?></strong>.
        Role Anda: <span class="role-badge"><?= esc($role) ?></span>
    </p>

    <?php if ($role === 'admin'): ?>
        <p>
            Sebagai admin, Anda dapat <a href="<?= site_url('admin/pengguna') ?>">mengelola pengguna</a>.
        </p>
    <?php else: ?>
        <p>
            Anda dapat melihat <a href="<?= site_url('produk') ?>">daftar produk</a>.
        </p>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>