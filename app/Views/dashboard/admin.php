<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('judul') ?>Dashboard Global<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<div class="dash-title">
    <h1>Dashboard Global</h1>
    <p>Pantauan seluruh data website LITERIA.</p>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <i class="bi bi-people"></i>
        <div><strong><?= (int) $stat['user'] ?></strong><span>Total pengguna</span></div>
    </div>
    <div class="stat-card">
        <i class="bi bi-box-seam"></i>
        <div><strong><?= (int) $stat['produk'] ?></strong><span>Total produk</span></div>
    </div>
    <div class="stat-card">
        <i class="bi bi-tags"></i>
        <div><strong><?= (int) $stat['kategori'] ?></strong><span>Total kategori</span></div>
    </div>
    <div class="stat-card">
        <i class="bi bi-boxes"></i>
        <div><strong><?= number_format((int) $stat['stok'], 0, ',', '.') ?></strong><span>Total stok buku</span></div>
    </div>
    <div class="stat-card">
        <i class="bi bi-cash-stack"></i>
        <div><strong><?= rupiah($stat['nilai']) ?></strong><span>Nilai inventaris</span></div>
    </div>
    <div class="stat-card">
        <i class="bi bi-shop"></i>
        <div><strong><?= (int) $stat['penjual'] ?></strong><span>Penjual aktif</span></div>
    </div>
    <div class="stat-card">
        <i class="bi bi-person-plus"></i>
        <div><strong><?= (int) $stat['user_baru'] ?></strong><span>User baru (7 hari)</span></div>
    </div>
</div>

<div class="two-col">
    <section class="card">
        <h2 class="card-title">Buku per Kategori</h2>
        <div class="chart-box"><canvas id="grafikKategori"></canvas></div>
    </section>

    <section class="card">
        <h2 class="card-title">Pengguna Baru (14 hari terakhir)</h2>
        <div class="chart-box"><canvas id="grafikPengguna"></canvas></div>
    </section>
</div>

<div class="two-col">
    <section>
        <div class="section-head">
            <h2>Pengguna Terbaru</h2>
            <a href="<?= site_url('admin/pengguna') ?>">Kelola</a>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Daftar</th></tr></thead>
                <tbody>
                    <?php foreach ($userTerbaru as $u): ?>
                        <tr>
                            <td><?= esc($u['nama']) ?></td>
                            <td><?= esc($u['email']) ?></td>
                            <td><span class="badge"><?= esc($u['role']) ?></span></td>
                            <td><?= esc(date('d M Y', strtotime($u['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <div class="section-head">
            <h2>Produk Terbaru</h2>
            <a href="<?= site_url('admin/produk') ?>">Kelola</a>
        </div>
        <?php if (empty($produkTerbaru)): ?>
            <div class="card empty">Belum ada produk.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Buku</th><th>Penjual</th><th>Harga</th><th>Stok</th></tr></thead>
                    <tbody>
                        <?php foreach ($produkTerbaru as $p): ?>
                            <tr>
                                <td><a href="<?= site_url('buku/' . $p['id']) ?>"><?= esc($p['nama_buku']) ?></a></td>
                                <td><?= esc($p['penjual']) ?></td>
                                <td><?= rupiah($p['harga']) ?></td>
                                <td><?= (int) $p['stok'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<div class="two-col">
    <section>
        <div class="section-head">
            <h2>Stok Menipis</h2>
            <span class="muted">stok 5 atau kurang</span>
        </div>
        <?php if (empty($stokMenipis)): ?>
            <div class="card empty">Semua stok aman.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Buku</th><th>Penjual</th><th>Stok</th></tr></thead>
                    <tbody>
                        <?php foreach ($stokMenipis as $s): ?>
                            <tr>
                                <td><a href="<?= site_url('buku/' . $s['id']) ?>"><?= esc($s['nama_buku']) ?></a></td>
                                <td><?= esc($s['penjual']) ?></td>
                                <td>
                                    <?php if ((int) $s['stok'] === 0): ?>
                                        <span class="badge badge-low">Habis</span>
                                    <?php else: ?>
                                        <span class="badge badge-low"><?= (int) $s['stok'] ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section>
        <div class="section-head">
            <h2>Penjual Teratas</h2>
            <span class="muted">berdasarkan jumlah buku</span>
        </div>
        <?php if (empty($topPenjual)): ?>
            <div class="card empty">Belum ada penjual.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Penjual</th><th>Jumlah Buku</th><th>Total Stok</th></tr></thead>
                    <tbody>
                        <?php foreach ($topPenjual as $t): ?>
                            <tr>
                                <td><?= esc($t['nama']) ?></td>
                                <td><?= (int) $t['jumlah_buku'] ?></td>
                                <td><?= (int) $t['total_stok'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Data grafik dari server (karakter berbahaya di-escape agar aman di dalam <script>)
    var grafik = <?= json_encode($grafik, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    var warna  = ['#D98FA7', '#C47790', '#EBC3D0', '#E0A83A', '#8FB9A8', '#9DB4D9', '#B79ACB', '#E8DCCB'];

    Chart.defaults.font.family = '"Inter", system-ui, sans-serif';
    Chart.defaults.color = '#6F666B';

    // Buku per kategori (batang mendatar)
    new Chart(document.getElementById('grafikKategori'), {
        type: 'bar',
        data: {
            labels: grafik.kategori.label,
            datasets: [{ label: 'Jumlah buku', data: grafik.kategori.data, backgroundColor: warna, borderRadius: 6 }]
        },
        options: {
            indexAxis: 'y',
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    // Pengguna baru per hari (garis)
    new Chart(document.getElementById('grafikPengguna'), {
        type: 'line',
        data: {
            labels: grafik.hari.label,
            datasets: [{
                label: 'Pengguna baru',
                data: grafik.hari.data,
                borderColor: '#C47790',
                backgroundColor: 'rgba(217, 143, 167, .2)',
                fill: true,
                tension: 0.3,
                pointRadius: 3
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
</script>
<?= $this->endSection() ?>