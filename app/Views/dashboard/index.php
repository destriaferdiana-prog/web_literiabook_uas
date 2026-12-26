<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="dash-title">
    <h1>Dashboard</h1>
    <p>Ringkasan akun dan aktivitas penjualan buku Anda.</p>
</div>

<div class="card profile-card">
    <?php if (! empty($akun['foto'])): ?>
        <img class="avatar avatar-xl" src="<?= base_url('uploads/profil/' . $akun['foto']) ?>" alt="Foto profil">
    <?php else: ?>
        <span class="avatar avatar-xl"><?= esc(strtoupper(mb_substr(trim($akun['nama']), 0, 1))) ?></span>
    <?php endif; ?>

    <div class="profile-info">
        <h2><?= esc($akun['nama']) ?></h2>
        <div><i class="bi bi-envelope"></i> <?= esc($akun['email']) ?></div>
        <div><span class="badge"><?= esc($akun['role']) ?></span>
            <small class="muted">Bergabung sejak <?= esc(date('d M Y', strtotime($akun['created_at']))) ?></small>
        </div>
    </div>

    <a class="btn btn-outline" href="<?= site_url('profil') ?>"><i class="bi bi-pencil-square"></i> Profil Saya</a>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <i class="bi bi-journal-bookmark"></i>
        <div><strong><?= (int) $buku['jumlah_buku'] ?></strong><span>Buku dijual</span></div>
    </div>
    <div class="stat-card">
        <i class="bi bi-boxes"></i>
        <div><strong><?= (int) $buku['total_stok'] ?></strong><span>Total stok</span></div>
    </div>
</div>

<section class="section">
    <div class="section-head">
        <h2>Buku Terbaru Saya</h2>
        <a href="<?= site_url('buku-saya') ?>">Lihat semua</a>
    </div>

    <?php if (empty($terbaru)): ?>
        <div class="card empty">
            Anda belum menjual buku.
            <div style="margin-top:12px;">
                <a class="btn btn-primary" href="<?= site_url('buku-saya/tambah') ?>"><i class="bi bi-plus-circle"></i> Tambah Buku</a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Nama Buku</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Ditambahkan</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($terbaru as $b): ?>
                        <tr>
                            <td><a href="<?= site_url('buku/' . $b['id']) ?>"><?= esc($b['nama_buku']) ?></a></td>
                            <td><?= esc($b['nama_kategori']) ?></td>
                            <td><?= rupiah($b['harga']) ?></td>
                            <td><?= (int) $b['stok'] ?></td>
                            <td><?= esc(date('d M Y', strtotime($b['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>