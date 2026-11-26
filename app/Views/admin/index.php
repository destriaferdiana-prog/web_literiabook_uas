<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Kelola Pengguna<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<style>
    .pengguna-wrapper {
        max-width: 860px;
    }
    .pengguna-wrapper h1 {
        margin: 0 0 18px 0;
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
    }
    .pengguna-table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .pengguna-table thead th {
        background-color: #0f172a;
        color: #ffffff;
        text-align: left;
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 600;
    }
    .pengguna-table tbody td {
        padding: 10px 14px;
        font-size: 14px;
        color: #1e293b;
        border-top: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .badge-role {
        display: inline-block;
        background-color: #6366f1;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 999px;
    }
    .form-role {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }
    .form-role select {
        padding: 4px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        font-size: 13px;
        background-color: #ffffff;
    }
    .btn-simpan {
        background-color: #ffffff;
        color: #0f172a;
        border: 1px solid #94a3b8;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 4px;
        cursor: pointer;
    }
    .btn-simpan:hover {
        background-color: #f1f5f9;
    }
</style>

<div class="pengguna-wrapper">
    <h1>Kelola Pengguna</h1>

    <table class="pengguna-table">
        <thead>
            <tr>
                <th style="width: 60px;">ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th style="width: 110px;">Role</th>
                <th style="width: 170px;">Ubah Role</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! empty($users)): ?>
                <?php foreach ($users as $row): ?>
                    <?php
                    $idRow    = $row['id'] ?? '';
                    $namaRow  = $row['nama'] ?? '';
                    $emailRow = $row['email'] ?? '';
                    $roleRow  = $row['role'] ?? 'user';
                    ?>
                    <tr>
                        <td><?= esc($idRow) ?></td>
                        <td><?= esc($namaRow) ?></td>
                        <td><?= esc($emailRow) ?></td>
                        <td><span class="badge-role"><?= esc($roleRow) ?></span></td>
                        <td>
                            <form action="<?= site_url('admin/pengguna/' . $idRow . '/role') ?>" method="post" class="form-role">
                                <?= csrf_field() ?>
                                <select name="role">
                                    <option value="admin" <?= $roleRow === 'admin' ? 'selected' : '' ?>>admin</option>
                                    <option value="user" <?= $roleRow === 'user' ? 'selected' : '' ?>>user</option>
                                </select>
                                <button type="submit" class="btn-simpan">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Belum ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>