<?php
$flash = take_flash();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Admin Kuliner') ?></title>
    <meta name="robots" content="<?= e($robots ?? 'noindex, nofollow') ?>">
    <meta name="theme-color" content="#241A15">
    <link rel="icon" href="<?= e($ikonUrl ?? asset('assets/img/favicon.svg')) ?>" type="<?= e($ikonTipe ?? 'image/svg+xml') ?>">
    <link rel="preload" href="<?= asset('assets/fonts/bricolage-grotesque-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset('assets/fonts/inter-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="auth-page">
    <main id="konten" class="auth-main">
        <?php if ($flash !== null): ?>
            <div class="auth-flash">
                <?php require VIEW_PATH . '/partials/flash.php'; ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</body>
</html>
