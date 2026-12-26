<?php $url = site_url('buku/' . $b['id']); ?>
<article class="book-card">
    <a class="book-cover" href="<?= $url ?>"><?= cover_html($b) ?></a>
    <div class="book-body">
        <span class="book-cat"><?= esc($b['nama_kategori']) ?></span>
        <h3 class="book-title"><a href="<?= $url ?>"><?= esc($b['nama_buku']) ?></a></h3>
        <div class="book-author"><?= esc($b['penulis']) ?></div>
        <div class="book-price"><?= rupiah($b['harga']) ?></div>
        <?php if ((int) $b['stok'] < 1): ?>
            <div class="book-soldout">Stok habis</div>
        <?php endif; ?>
        <a class="btn btn-outline btn-sm btn-block" href="<?= $url ?>">Detail Buku</a>
    </div>
</article>