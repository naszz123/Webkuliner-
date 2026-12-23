<section class="hero" aria-labelledby="judul-hero">
    <div class="container hero__inner">
        <div class="hero__copy">
            <p class="hero__kicker">Masakan rumahan, dimasak saat dipesan</p>
            <h1 class="hero__title" id="judul-hero">
                <span class="hero__title-brand"><?= e($namaUsaha) ?></span>
                <span class="hero__title-line">Pilih menu, lihat harganya, pesan sekarang</span>
            </h1>
            <p class="hero__lead">Ambil sendiri di tempat atau kami antar ke rumah. Pembayaran dilakukan di kasir, tanpa biaya tambahan.</p>
            <a class="btn btn--primary btn--lg" href="#menu">Lihat Menu <?= icon('arrow-down') ?></a>
        </div>
        <div class="hero__media">
            <img class="hero__img" src="<?= e($heroUrl) ?>" alt="Hidangan di <?= e($namaUsaha) ?>" width="1200" height="900" fetchpriority="high" data-hero-img>
            <div class="hero__fallback" data-hero-fallback hidden><span>Gambar tidak tersedia</span></div>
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
            <div class="menu-tools" data-menu-tools>
                <div class="field menu-search">
                    <label for="cari-produk">Cari produk</label>
                    <div class="menu-search__box">
                        <?= icon('search') ?>
                        <input type="search" id="cari-produk" data-menu-search placeholder="Cari nama atau deskripsi menu" autocomplete="off">
                    </div>
                </div>

                <div class="menu-katalog" role="group" aria-label="Katalog produk">
                    <span class="menu-katalog__label">Katalog</span>
                    <button class="btn btn--outline btn--sm menu-katalog__btn" type="button" data-menu-kategori="semua" aria-pressed="true">Semua</button>
                    <button class="btn btn--outline btn--sm menu-katalog__btn" type="button" data-menu-kategori="makanan" aria-pressed="false">Makanan</button>
                    <button class="btn btn--outline btn--sm menu-katalog__btn" type="button" data-menu-kategori="minuman" aria-pressed="false">Minuman</button>
                </div>

                <p class="menu-count" data-menu-count aria-live="polite"></p>
            </div>

            <div data-menu-slides>
                <?php $totalSlide = (int) ceil(count($produk) / 5); ?>
                <?php foreach (array_chunk($produk, 5) as $indeksSlide => $slideProduk): ?>
                    <div class="menu-slide" data-menu-slide aria-label="Slide <?= $indeksSlide + 1 ?> dari <?= $totalSlide ?>">
                        <ul class="menu-list">
                            <?php foreach ($slideProduk as $p): ?>
                                <?php
                                $kategoriProduk = ($p['kategori'] ?? 'makanan') === 'minuman' ? 'minuman' : 'makanan';
                                $labelKategori = $kategoriProduk === 'minuman' ? 'Minuman' : 'Makanan';
                                $teksCari = mb_strtolower($p['nama'] . ' ' . $p['deskripsi'] . ' ' . $labelKategori);
                                ?>
                                <li class="menu-item" data-menu-item data-kategori="<?= $kategoriProduk ?>" data-cari="<?= e($teksCari) ?>">
                                    <div class="menu-item__media">
                                        <img src="<?= media_produk_url($p['foto']) ?>" alt="Foto <?= e($p['nama']) ?>" width="1200" height="900" loading="lazy">
                                    </div>
                                    <div class="menu-item__body">
                                        <p class="menu-item__kategori"><?= $labelKategori ?></p>
                                        <h3 class="menu-item__name"><?= e($p['nama']) ?></h3>
                                        <p class="menu-item__price"><?= rupiah($p['harga']) ?></p>
                                        <p class="menu-item__desc"><?= e($p['deskripsi']) ?></p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="panel empty-state" data-menu-empty hidden>
                <h3>Tidak ada produk yang cocok</h3>
                <p>Ubah kata pencarian atau pilih katalog lain untuk melihat produk.</p>
                <button class="btn btn--outline" type="button" data-menu-reset>Tampilkan semua produk</button>
            </div>

            <div class="menu-nav" data-menu-nav hidden>
                <button class="btn btn--outline btn--sm" type="button" data-menu-prev disabled><?= icon('chevron-left') ?> Sebelumnya</button>
                <p class="menu-nav__status" data-menu-status aria-live="polite"></p>
                <button class="btn btn--outline btn--sm" type="button" data-menu-next>Berikutnya <?= icon('chevron-right') ?></button>
            </div>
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
