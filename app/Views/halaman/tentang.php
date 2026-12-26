<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Tentang Kami<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<div class="page-title">
    <h1>Tentang Kami</h1>
    <p>Your Space, Your Stories.</p>
</div>

<section class="card about-intro">
    <h2>Ruang untuk Pembaca dan Setiap Ceritanya</h2>

    <p>
        Di LITERIA, buku bukan sekadar barang yang dijual. Setiap halamannya membawa cerita,
        dan setiap cerita layak sampai ke tangan yang tepat. Kami hadir sebagai ruang bertemunya
        orang-orang yang jatuh cinta pada buku.
    </p>

    <p>
        Jelajahi katalog sesuka hati tanpa perlu masuk akun. Temukan novel yang menemani akhir pekan,
        komik yang mengundang tawa, bacaan anak yang menumbuhkan rasa ingin tahu, hingga buku pendidikan
        untuk menambah wawasan.
    </p>

    <p class="about-tagline">Your Space, Your Stories.</p>

    <p>
        Punya buku yang ingin dikenalkan kepada lebih banyak pembaca? Daftar, pasang buku Anda,
        lalu biarkan ia menemukan pembaca barunya.
    </p>

    <div class="about-actions">
        <a class="btn btn-primary" href="<?= site_url('katalog') ?>">Jelajahi Buku <i class="bi bi-arrow-right"></i></a>
        <a class="btn btn-outline" href="<?= site_url('buku-saya/tambah') ?>">Mulai Menjual</a>
    </div>
</section>

<section class="section">
    <div class="section-head"><h2>Mengapa LITERIA</h2></div>
    <div class="about-grid">
        <div class="card about-item">
            <i class="bi bi-door-open"></i>
            <h3>Terbuka untuk Semua</h3>
            <p>Lihat seluruh koleksi, harga, dan deskripsi buku kapan saja tanpa perlu masuk akun.</p>
        </div>
        <div class="card about-item">
            <i class="bi bi-collection"></i>
            <h3>Pilihan yang Beragam</h3>
            <p>Dari novel dan komik hingga buku anak serta bacaan pendidikan, selalu ada yang cocok untuk setiap selera.</p>
        </div>
        <div class="card about-item">
            <i class="bi bi-shop"></i>
            <h3>Jual dengan Mudah</h3>
            <p>Unggah sampul, atur harga dan stok, lalu kelola semua buku Anda dari satu dashboard.</p>
        </div>
        <div class="card about-item">
            <i class="bi bi-shield-check"></i>
            <h3>Data Anda Terjaga</h3>
            <p>Kata sandi disimpan terenkripsi, dan data Anda hanya dapat diubah oleh Anda sendiri.</p>
        </div>
    </div>
</section>

<?= $this->endSection() ?>