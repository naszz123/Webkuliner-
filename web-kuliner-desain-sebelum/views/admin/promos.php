<div class="admin-head">
    <div>
        <h1>Kode Promo</h1>
        <p class="admin-head__desc">Buat kode diskon persen untuk pembeli. Kode aktif bisa dipakai di form pesan, kode nonaktif tidak berlaku.</p>
    </div>
</div>

<?php if (!$tabelAda): ?>
    <div class="panel empty-state">
        <h2>Tabel kode promo belum tersedia</h2>
        <p>Jalankan pembaruan skema database dari <span class="mono">database/schema.sql</span> terlebih dahulu, lalu muat ulang halaman ini.</p>
    </div>
<?php else: ?>
    <form class="panel admin-form promo-form" method="post" action="<?= url('/admin/kode-promo/tambah') ?>">
        <?= csrf_field() ?>

        <?php if (!empty($errors)): ?>
            <?php require VIEW_PATH . '/partials/errors.php'; ?>
        <?php endif; ?>

        <div class="field-grid">
            <div class="field<?= isset($errors['kode']) ? ' has-error' : '' ?>">
                <label for="kode">Kode promo</label>
                <input type="text" id="kode" name="kode" value="<?= e($old['kode']) ?>" maxlength="30" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="Contoh: HEMAT10" required <?= isset($errors['kode']) ? 'aria-invalid="true" aria-describedby="err-kode-promo-admin"' : '' ?>>
                <p class="field-hint">3 sampai 30 karakter: huruf, angka, tanda hubung, atau garis bawah.</p>
                <?php if (isset($errors['kode'])): ?>
                    <p class="field-error" id="err-kode-promo-admin"><?= icon('alert') ?> <?= e($errors['kode']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['persen']) ? ' has-error' : '' ?>">
                <label for="persen">Diskon (%)</label>
                <input type="number" id="persen" name="persen" value="<?= e($old['persen']) ?>" min="1" max="100" step="1" inputmode="numeric" placeholder="10" required <?= isset($errors['persen']) ? 'aria-invalid="true" aria-describedby="err-persen-promo"' : '' ?>>
                <p class="field-hint">Angka 1 sampai 100.</p>
                <?php if (isset($errors['persen'])): ?>
                    <p class="field-error" id="err-persen-promo"><?= icon('alert') ?> <?= e($errors['persen']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <label class="promo-check">
            <input type="checkbox" name="aktif" value="1" <?= ($old['aktif'] ?? '1') === '1' ? 'checked' : '' ?>>
            <span>Aktifkan kode ini langsung</span>
        </label>

        <div class="form-actions">
            <button class="btn btn--primary" type="submit"><?= icon('plus') ?> Buat Kode Promo</button>
        </div>
    </form>

    <?php if ($promos === []): ?>
        <div class="panel empty-state">
            <h2>Belum ada kode promo</h2>
            <p>Buat kode promo pertama dengan formulir di atas, misalnya HEMAT10 untuk diskon 10 persen.</p>
        </div>
    <?php else: ?>
        <ul class="data-panel promo-list">
            <?php foreach ($promos as $promo): ?>
                <li class="promo-row">
                    <div class="promo-row__main">
                        <p class="promo-row__code"><?= e($promo['kode']) ?></p>
                        <p class="promo-row__meta">Diskon <?= (int) $promo['persen'] ?>% &middot; dibuat <?= e(tanggal($promo['created_at'])) ?></p>
                    </div>
                    <span class="badge badge--<?= (int) $promo['aktif'] === 1 ? 'selesai' : 'netral' ?>"><?= (int) $promo['aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?></span>
                    <form class="promo-row__toggle" method="post" action="<?= url('/admin/kode-promo/' . (int) $promo['id'] . '/status') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="aktif" value="<?= (int) $promo['aktif'] === 1 ? '0' : '1' ?>">
                        <?php if ((int) $promo['aktif'] === 1): ?>
                            <button class="btn btn--outline btn--sm" type="submit">Nonaktifkan</button>
                        <?php else: ?>
                            <button class="btn btn--primary btn--sm" type="submit">Aktifkan</button>
                        <?php endif; ?>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endif; ?>
