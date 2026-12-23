<?php
$nav = [
    'beranda' => ['label' => 'Beranda', 'href' => '/'],
    'tentang' => ['label' => 'Tentang Kami', 'href' => '/#tentang-kami'],
    'pesan' => ['label' => 'Pesan', 'href' => '/pesan'],
    'ulasan' => ['label' => 'Ulasan', 'href' => '/#ulasan'],
    'kontak' => ['label' => 'Kontak', 'href' => '/#kontak'],
];
$pengaturan = pengaturan_semua();
$namaUsaha = $pengaturan['nama_usaha'] !== '' ? $pengaturan['nama_usaha'] : 'Kuliner';
$flash = take_flash();
$active = $active ?? '';
$robots = $robots ?? 'index, follow';
$ikonUrl = pengaturan_ikon_url();
$ikonTipe = pengaturan_ikon_tipe();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Kuliner') ?></title>
    <meta name="description" content="<?= e($metaDescription ?? '') ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($namaUsaha) ?>">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="<?= e($title ?? 'Kuliner') ?>">
    <meta property="og:description" content="<?= e($metaDescription ?? '') ?>">
    <?php if (!empty($ogImage)): ?>
        <meta property="og:image" content="<?= e($ogImage) ?>">
    <?php endif; ?>
    <meta name="theme-color" content="#006241">
    <link rel="icon" href="<?= e($ikonUrl) ?>" type="<?= e($ikonTipe) ?>">
    <?php if ($ikonTipe === 'image/png'): ?>
        <link rel="apple-touch-icon" href="<?= e($ikonUrl) ?>">
    <?php endif; ?>
    <link rel="preload" href="<?= asset('assets/fonts/inter-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="site">
    <a class="skip-link" href="#konten">Lewati ke konten</a>

    <header class="site-header">
        <div class="container site-header__inner">
            <a class="brand" href="<?= url('/') ?>" aria-label="<?= e($namaUsaha) ?>, kembali ke beranda">
                <?= logo_mark() ?>
                <span><?= e($namaUsaha) ?></span>
            </a>
            <button class="site-menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-site-menu-toggle>
                <span class="site-menu-toggle__open"><?= icon('menu') ?></span>
                <span class="site-menu-toggle__close"><?= icon('x') ?></span>
                <span data-site-menu-label>Menu</span>
            </button>
            <nav class="site-nav-wrap" id="site-nav" aria-label="Navigasi utama" data-site-menu>
                <ul class="site-nav">
                    <?php foreach ($nav as $kunci => $item): ?>
                        <li>
                            <a class="site-nav__link<?= $active === $kunci ? ' is-active' : '' ?>"
                               href="<?= url($item['href']) ?>"
                               <?= $active === $kunci ? 'aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main id="konten" class="site-main">
        <?php if ($flash !== null): ?>
            <div class="container flash-wrap">
                <?php require VIEW_PATH . '/partials/flash.php'; ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <footer class="site-footer" id="kontak">
        <?php
        $mapsLink = '';
        if ($pengaturan['maps_embed'] !== '') {
            $mapsQuery = (string) parse_url($pengaturan['maps_embed'], PHP_URL_QUERY);
            parse_str($mapsQuery, $mapsParams);
            $mapsTujuan = isset($mapsParams['q']) && is_string($mapsParams['q']) ? trim($mapsParams['q']) : '';
            $mapsLink = $mapsTujuan !== ''
                ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($mapsTujuan)
                : $pengaturan['maps_embed'];
        }
        ?>
        <div class="container footer-grid">
            <div class="footer-info">
                <a class="brand brand--light" href="<?= url('/') ?>" aria-label="<?= e($namaUsaha) ?>, kembali ke beranda">
                    <?= logo_mark() ?>
                    <span><?= e($namaUsaha) ?></span>
                </a>
                <p class="footer-tagline"><?= e($pengaturan['tagline']) ?></p>
                <div class="footer-contact">
                    <p class="footer-address">
                        <?= icon('map-pin') ?>
                        <span><?= e($pengaturan['alamat']) ?></span>
                    </p>
                    <?php if ($pengaturan['telepon'] !== ''): ?>
                        <p class="footer-address">
                            <?= icon('phone') ?>
                            <span><?= e($pengaturan['telepon']) ?></span>
                        </p>
                    <?php endif; ?>
                    <?php if ($pengaturan['email_usaha'] !== ''): ?>
                        <p class="footer-address">
                            <?= icon('mail') ?>
                            <span><?= e($pengaturan['email_usaha']) ?></span>
                        </p>
                    <?php endif; ?>
                </div>
                <?php if ($pengaturan['instagram'] !== '' || $pengaturan['facebook'] !== '' || $pengaturan['tiktok'] !== ''): ?>
                    <div class="footer-social">
                        <?php if ($pengaturan['instagram'] !== ''): ?>
                            <a class="social-link" href="<?= e($pengaturan['instagram']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram <?= e($namaUsaha) ?>">
                                <?= icon('instagram') ?>
                            </a>
                        <?php endif; ?>
                        <?php if ($pengaturan['facebook'] !== ''): ?>
                            <a class="social-link" href="<?= e($pengaturan['facebook']) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook <?= e($namaUsaha) ?>">
                                <?= icon('facebook') ?>
                            </a>
                        <?php endif; ?>
                        <?php if ($pengaturan['tiktok'] !== ''): ?>
                            <a class="social-link" href="<?= e($pengaturan['tiktok']) ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok <?= e($namaUsaha) ?>">
                                <?= icon('tiktok') ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="footer-map">
                <h2 class="footer-map__title">Lokasi kami</h2>
                <?php if ($mapsLink !== ''): ?>
                    <a class="btn btn--outline footer-map__link" href="<?= e($mapsLink) ?>" target="_blank" rel="noopener noreferrer">
                        <?= icon('map-pin') ?> Buka di Maps
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e($namaUsaha) ?></p>
            <p>Pembayaran dilakukan di kasir saat pengambilan atau pengantaran.</p>
        </div>
    </footer>

    <?php
    $waDigits = preg_replace('/\D+/', '', $pengaturan['telepon']);
    if (is_string($waDigits) && str_starts_with($waDigits, '0')) {
        $waDigits = '62' . substr($waDigits, 1);
    }
    ?>
    <?php if (is_string($waDigits) && $waDigits !== ''): ?>
        <a class="wa-float" href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp" title="Chat WhatsApp">
            <?= icon('whatsapp') ?>
        </a>
    <?php endif; ?>

    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
