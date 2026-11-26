<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Daftar Produk<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<style>
    .produk-wrapper {
        max-width: 780px;
    }
    .produk-wrapper h1 {
        margin: 0 0 18px 0;
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
    }
    .alert-sukses {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
        padding: 10px 14px;
        border-radius: 6px;
        margin-bottom: 14px;
        font-size: 14px;
    }
    .produk-table {
        width: 100%;
        border-collapse: collapse;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .produk-table thead th {
        background-color: #0f172a;
        color: #ffffff;
        text-align: left;
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 600;
    }
    .produk-table tbody td {
        padding: 10px 14px;
        font-size: 14px;
        color: #1e293b;
        border-top: 1px solid #e2e8f0;
    }
    .btn-hapus {
        background-color: #dc2626;
        color: #ffffff;
        border: none;
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 4px;
        cursor: pointer;
    }
    .btn-hapus:hover {
        background-color: #b91c1c;
    }
</style>

<div class="produk-wrapper">
    <h1>Daftar Produk</h1>

    <?php if (session()->getFlashdata('pesan')): ?>
        <div class="alert-sukses">
            <?= esc(session()->getFlashdata('pesan')) ?>
        </div>
    <?php endif; ?>

    <table class="produk-table">
        <thead>
            <tr>
                <th style="width: 70px;">No</th>
                <th>Nama</th>
                <th style="width: 160px;">Harga</th>
                <th style="width: 140px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! empty($produk)): ?>
                <?php foreach ($produk as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($item['nama']) ?></td>
                        <td><?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                        <td>
                            <?php if (($role ?? 'user') === 'admin'): ?>
                                <form action="<?= site_url('produk/hapus/' . $index) ?>" method="post" style="display:inline;" onsubmit="return confirm('Yakin hapus produk ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Belum ada data produk.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>