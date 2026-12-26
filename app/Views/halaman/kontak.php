<?= $this->extend('layouts/main') ?>

<?php
// Nomor WA diambil dari akun admin di database; jika kosong pakai nomor fallback di bawah
$waFallback = '08563547751';
$waAdmin    = ! empty($admin['telepon']) ? (string) $admin['telepon'] : $waFallback;

$kontak = [
    'email'    => 'halo@literia.test',
    'telepon'  => $waAdmin,
    'whatsapp' => $waAdmin,
    'alamat'   => 'Nganjuk, Jawa Timur, Indonesia',
    'jam'      => 'Senin - Sabtu, 08.00 - 16.00 WIB',
];

$urlWaAdmin = url_wa($kontak['whatsapp'], 'Halo Admin LITERIA, saya ingin bertanya.');
?>

<?= $this->section('judul') ?>Kontak<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<div class="page-title">
    <h1>Kontak</h1>
    <p>Ada pertanyaan, saran, atau lupa password? Hubungi kami lewat informasi di bawah ini.</p>
</div>

<div class="contact-grid">
    <section class="card">
        <h2 class="card-title">Informasi Kontak</h2>
        <table class="spec-table">
            <tbody>
                <tr>
                    <th>Email</th>
                    <td><a href="mailto:<?= esc($kontak['email'], 'attr') ?>"><?= esc($kontak['email']) ?></a></td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td><?= esc($kontak['telepon']) ?></td>
                </tr>
                <tr>
                    <th>WhatsApp</th>
                    <td>
                        <?php if ($urlWaAdmin !== ''): ?>
                            <a href="<?= esc($urlWaAdmin, 'attr') ?>" target="_blank" rel="noopener">
                                <i class="bi bi-whatsapp"></i> <?= esc($kontak['whatsapp']) ?>
                            </a>
                        <?php else: ?>
                            <?= esc($kontak['whatsapp']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= esc($kontak['alamat']) ?></td>
                </tr>
                <tr>
                    <th>Jam Layanan</th>
                    <td><?= esc($kontak['jam']) ?></td>
                </tr>
            </tbody>
        </table>

        <?php if ($urlWaAdmin !== ''): ?>
            <a class="btn btn-wa btn-block" href="<?= esc($urlWaAdmin, 'attr') ?>" target="_blank" rel="noopener">
                <i class="bi bi-whatsapp"></i> Chat WhatsApp Admin
            </a>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2 class="card-title">Pertanyaan Umum</h2>
        <details class="faq" open>
            <summary>Apakah saya harus login untuk melihat buku?</summary>
            <p>Tidak. Beranda, katalog, dan detail buku dapat dibuka siapa saja tanpa login.</p>
        </details>
        <details class="faq">
            <summary>Bagaimana cara menjual buku?</summary>
            <p>Daftar akun, login, lalu buka menu Buku Saya dan pilih Tambah Buku.</p>
        </details>
        <details class="faq">
            <summary>Saya lupa password. Apa yang harus dilakukan?</summary>
            <p>Hubungi admin lewat kontak di samping. Admin akan mereset password Anda, lalu Anda dapat menggantinya sendiri di menu Profil Saya setelah login.</p>
        </details>
        <details class="faq">
            <summary>Apakah data saya aman?</summary>
            <p>Password disimpan dalam bentuk terenkripsi, dan setiap pengguna hanya dapat mengubah data miliknya sendiri.</p>
        </details>
    </section>
</div>

<?= $this->endSection() ?>