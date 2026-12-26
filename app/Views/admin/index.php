<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Kelola Pengguna<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<?php
$saya  = (int) session()->get('user_id');
$mulai = ($pager->getCurrentPage() - 1) * $pager->getPerPage();
?>
<div class="page-head">
    <div class="dash-title">
        <h1>Kelola Pengguna</h1>
        <p>Daftar seluruh akun di LITERIA.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/pengguna/tambah') ?>"><i class="bi bi-person-plus"></i> Tambah Pengguna</a>
</div>

<form class="search-bar" method="get" action="<?= site_url('admin/pengguna') ?>">
    <input class="form-control" type="search" name="q" value="<?= esc($cari) ?>" placeholder="Cari nama atau email...">
    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
    <?php if ($cari !== ''): ?>
        <a class="btn btn-outline" href="<?= site_url('admin/pengguna') ?>">Reset</a>
    <?php endif; ?>
</form>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th style="width:52px;">No</th>
                <th style="width:64px;">Foto</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Phone</th>
                <th style="width:160px;">Role</th>
                <th style="width:270px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! empty($users)): ?>
                <?php foreach ($users as $i => $row): ?>
                    <?php $diriSendiri = (int) $row['id'] === $saya; ?>
                    <tr>
                        <td><?= $mulai + $i + 1 ?></td>
                        <td>
                            <?php if (! empty($row['foto'])): ?>
                                <img class="avatar" src="<?= base_url('uploads/profil/' . $row['foto']) ?>" alt="">
                            <?php else: ?>
                                <span class="avatar"><?= esc(strtoupper(mb_substr(trim($row['nama']), 0, 1))) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= esc($row['nama']) ?>
                            <?php if ($diriSendiri): ?><span class="tag-self">(Anda)</span><?php endif; ?>
                        </td>
                        <td class="cell-clip" title="<?= esc((string) ($row['alamat'] ?? ''), 'attr') ?>"><?= ! empty($row['alamat']) ? esc($row['alamat']) : '-' ?></td>
                        <td class="col-email"><?= esc($row['email']) ?></td>
                        <td class="col-phone"><?= ! empty($row['telepon']) ? esc($row['telepon']) : '-' ?></td>
                        <td>
                            <?php if ($diriSendiri): ?>
                                <span class="badge"><?= esc($row['role']) ?></span>
                            <?php else: ?>
                                <form action="<?= site_url('admin/pengguna/' . $row['id'] . '/role') ?>" method="post" class="inline-form">
                                    <?= csrf_field() ?>
                                    <select class="form-control form-control-sm" name="role">
                                        <option value="admin" <?= $row['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                        <option value="user" <?= $row['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="aksi">
                                <a class="btn btn-outline btn-sm" href="<?= site_url('admin/pengguna/' . $row['id'] . '/edit') ?>">Edit</a>
                                <a class="btn btn-outline btn-sm" href="<?= site_url('admin/pengguna/' . $row['id'] . '/password') ?>"><i class="bi bi-key"></i> Reset password</a>
                                <?php if (! $diriSendiri): ?>
                                    <form action="<?= site_url('admin/pengguna/' . $row['id'] . '/hapus') ?>" method="post"
                                          onsubmit="return confirm('Hapus pengguna ini? Tindakan ini tidak bisa dibatalkan.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-hapus btn-sm">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8">Tidak ada pengguna yang cocok.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($pager->getPageCount() > 1): ?>
    <?= $pager->links() ?>
<?php endif; ?>
<?= $this->endSection() ?>