<section class="hero" aria-labelledby="judul-hero">
    <img class="hero__img" src="<?= e($heroUrl) ?>" alt="Suasana dan hidangan di <?= e($namaUsaha) ?>" width="1920" height="1200" fetchpriority="high" data-hero-img>
    <div class="hero__shade" aria-hidden="true"></div>
    <div class="hero__fallback" data-hero-fallback hidden><span>Gambar tidak tersedia</span></div>
    <div class="container hero__inner">
        <div class="hero__copy">
            <h1 class="hero__title" id="judul-hero">
                <span class="hero__title-brand"><?= e($namaUsaha) ?>:</span>
                <span class="hero__title-line">Pilih Menu, Lihat Harganya, Pesan Sekarang</span>
            </h1>
            <p class="hero__lead">Masakan rumahan yang dimasak saat dipesan. Ambil sendiri di tempat atau kami antar ke rumah, pembayaran di kasir.</p>
            <a class="btn btn--primary btn--lg" href="#menu">Lihat Menu <?= icon('arrow-down') ?></a>
        </div>
    </div>
</section>

<section class="section" id="menu" aria-labelledby="judul-menu">
    <div class="container">
        <div class="section-head">
            <h2 id="judul-menu">Menu</h2>
            <p>Menu andalan yang dimasak saat dipesan. Harga sudah sesuai porsi di foto.</p>
        </div>

        <?php if ($produk === []): ?>
            <div class="panel empty-state">
                <h3>Belum ada menu yang ditampilkan saat ini.</h3>
                <p>Daftar menu sedang diperbarui oleh pengelola. Muat ulang halaman untuk melihat menu terbaru.</p>
                <a class="btn btn--outline" href="<?= url('/') ?>">Muat Ulang</a>
            </div>
        <?php else: ?>
            <ul class="menu-list">
                <?php foreach ($produk as $p): ?>
                    <li class="menu-item">
                        <div class="menu-item__media">
                            <img src="<?= media_produk_url($p['foto']) ?>" alt="Foto <?= e($p['nama']) ?>" width="1200" height="900" loading="lazy">
                        </div>
                        <div class="menu-item__body">
                            <h3 class="menu-item__name"><?= e($p['nama']) ?></h3>
                            <p class="menu-item__price"><?= rupiah($p['harga']) ?></p>
                            <p class="menu-item__desc"><?= e($p['deskripsi']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div class="menu-cta">
            <div>
                <h3>Siap memesan?</h3>
                <p>Pilih menu, tentukan jumlah, lalu ambil di tempat atau minta diantar.</p>
            </div>
            <a class="btn btn--primary" href="<?= url('/pesan') ?>">Pesan Sekarang <?= icon('arrow-right') ?></a>
        </div>
    </div>
</section>
