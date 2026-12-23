<?php
$adminNav = [
    'dashboard' => ['label' => 'Dashboard', 'href' => '/admin', 'icon' => 'dashboard'],
    'produk' => ['label' => 'Produk', 'href' => '/admin/produk', 'icon' => 'package'],
    'pesanan' => ['label' => 'Pesanan', 'href' => '/admin/pesanan', 'icon' => 'bag'],
    'ulasan' => ['label' => 'Ulasan', 'href' => '/admin/ulasan', 'icon' => 'message'],
    'transaksi' => ['label' => 'Transaksi', 'href' => '/admin/transaksi', 'icon' => 'receipt'],
    'kodepromo' => ['label' => 'Kode Promo', 'href' => '/admin/kode-promo', 'icon' => 'percent'],
    'pengaturan' => ['label' => 'Pengaturan', 'href' => '/admin/pengaturan', 'icon' => 'settings'],
];
$flash = take_flash();
$activeAdmin = $activeAdmin ?? '';
$newOrdersCount = (int) ($newOrdersCount ?? 0);
$adminPageTitle = $adminPageTitle ?? ($adminNav[$activeAdmin]['label'] ?? 'Panel Admin');
$ikonUrl = pengaturan_ikon_url();
$ikonTipe = pengaturan_ikon_tipe();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Admin Kuliner') ?></title>
    <meta name="robots" content="<?= e($robots ?? 'noindex, nofollow') ?>">
    <meta name="theme-color" content="#241A15">
    <link rel="icon" href="<?= e($ikonUrl) ?>" type="<?= e($ikonTipe) ?>">
    <?php if ($ikonTipe === 'image/png'): ?>
        <link rel="apple-touch-icon" href="<?= e($ikonUrl) ?>">
    <?php endif; ?>
    <link rel="preload" href="<?= asset('assets/fonts/bricolage-grotesque-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('assets/fonts/inter-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="admin-body">
    <a class="skip-link" href="#konten">Lewati ke konten</a>

    <div class="admin-shell" data-admin-shell>
        <aside class="admin-sidebar" id="sidebar-admin" aria-label="Navigasi admin">
            <div class="admin-sidebar__head">
                <a class="brand brand--light" href="<?= url('/admin') ?>" aria-label="Dashboard, ke halaman utama admin">
                    <?= logo_mark() ?>
                    <span>Dashboard</span>
                </a>
                <button class="icon-btn icon-btn--sidebar" type="button" data-sidebar-close aria-label="Tutup menu admin">
                    <?= icon('x') ?>
                </button>
            </div>

            <nav class="admin-nav" aria-label="Menu admin">
                <ul>
                    <?php foreach ($adminNav as $kunci => $item): ?>
                        <li>
                            <a class="admin-nav__link<?= $activeAdmin === $kunci ? ' is-active' : '' ?>"
                               href="<?= url($item['href']) ?>"
                               <?= $activeAdmin === $kunci ? 'aria-current="page"' : '' ?>>
                                <?= icon($item['icon']) ?>
                                <span><?= e($item['label']) ?></span>
                                <?php if ($kunci === 'pesanan' && $newOrdersCount > 0): ?>
                                    <span class="admin-nav__count" aria-label="<?= $newOrdersCount ?> pesanan baru"><?= $newOrdersCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="admin-sidebar__foot">
                <p class="admin-email" title="<?= e(admin_email()) ?>"><?= e(admin_email()) ?></p>
                <form method="post" action="<?= url('/admin/logout') ?>">
                    <?= csrf_field() ?>
                    <button class="admin-nav__link admin-logout" type="submit">
                        <?= icon('logout') ?>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-overlay" data-sidebar-overlay hidden></div>

        <div class="admin-content">
            <header class="admin-topbar">
                <button class="icon-btn admin-topbar__menu" type="button" data-sidebar-open aria-controls="sidebar-admin" aria-expanded="false" aria-label="Buka menu admin">
                    <?= icon('menu') ?>
                </button>
                <p class="admin-topbar__label"><?= e($adminPageTitle) ?></p>
                <div class="admin-topbar__actions">
                    <a class="admin-topbar__settings<?= $activeAdmin === 'pengaturan' ? ' is-active' : '' ?>" href="<?= url('/admin/pengaturan') ?>" aria-label="Pengaturan usaha" title="Pengaturan usaha">
                        <?= icon('settings') ?>
                    </a>
                    <a class="admin-topbar__notif" href="<?= url('/admin/pesanan') ?>" aria-label="<?= $newOrdersCount ?> pesanan baru belum dilihat">
                        <?= icon('bag') ?>
                        <span>Pesanan baru</span>
                        <strong><?= $newOrdersCount ?></strong>
                    </a>
                </div>
            </header>

            <main id="konten" class="admin-main">
                <?php if ($flash !== null): ?>
                    <?php require VIEW_PATH . '/partials/flash.php'; ?>
                <?php endif; ?>
                <?= $content ?>
            </main>
        </div>
    </div>

    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
