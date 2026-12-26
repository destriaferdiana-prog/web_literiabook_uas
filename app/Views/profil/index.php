<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Profil Saya<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="page-head">
    <div class="dash-title">
        <h1>Profil Saya</h1>
        <p>Data akun Anda di LITERIA.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('profil/edit') ?>"><i class="bi bi-pencil-square"></i> Edit Profil</a>
</div>

<div class="profil-wrap">
    <section class="card">
        <div class="profil-head">
            <?php if (! empty($akun['foto'])): ?>
                <img class="avatar profil-foto" src="<?= base_url('uploads/profil/' . $akun['foto']) ?>" alt="Foto profil">
            <?php else: ?>
                <span class="avatar profil-foto"><?= esc(strtoupper(mb_substr(trim($akun['nama']), 0, 1))) ?></span>
            <?php endif; ?>
            <div>
                <h2><?= esc($akun['nama']) ?></h2>
                <span class="badge"><?= esc($akun['role']) ?></span>
            </div>
        </div>

        <table class="spec-table">
            <tbody>
                <tr><th>Nama Lengkap</th><td><?= esc($akun['nama']) ?></td></tr>
                <tr><th>Email</th><td><?= esc($akun['email']) ?></td></tr>
                <tr><th>Nomor Telepon</th><td><?= ! empty($akun['telepon']) ? esc($akun['telepon']) : '-' ?></td></tr>
                <tr><th>Alamat</th><td><?= ! empty($akun['alamat']) ? esc($akun['alamat']) : '-' ?></td></tr>
                <tr><th>Role</th><td><?= esc($akun['role']) ?></td></tr>
                <tr><th>Bergabung sejak</th><td><?= esc(date('d M Y', strtotime($akun['created_at']))) ?></td></tr>
            </tbody>
        </table>
    </section>
</div>
<?= $this->endSection() ?>