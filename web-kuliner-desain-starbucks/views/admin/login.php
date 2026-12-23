<div class="auth-card">
    <a class="brand auth-brand" href="<?= url('/') ?>" aria-label="Kuliner, kembali ke beranda">
        <?= logo_mark() ?>
        <span>Kuliner</span>
    </a>
    <h1>Masuk ke Panel Admin</h1>
    <p class="auth-lead">Gunakan email dan password admin untuk melihat pesanan, produk, ulasan, dan transaksi.</p>

    <?php if (!empty($errors)): ?>
        <?php require VIEW_PATH . '/partials/errors.php'; ?>
    <?php endif; ?>

    <form class="auth-form" method="post" action="<?= url('/admin/login') ?>">
        <?= csrf_field() ?>
        <div class="field<?= isset($errors['umum']) ? ' has-error' : '' ?>">
            <label for="email">Email admin</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="username" required autofocus <?= isset($errors['umum']) ? 'aria-invalid="true"' : '' ?>>
        </div>
        <div class="field<?= isset($errors['umum']) ? ' has-error' : '' ?>">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required <?= isset($errors['umum']) ? 'aria-invalid="true"' : '' ?>>
        </div>
        <button class="btn btn--primary btn--block" type="submit">Masuk</button>
    </form>

    <a class="btn btn--outline btn--block auth-back" href="<?= url('/') ?>"><?= icon('arrow-left') ?> Kembali ke website</a>
</div>
