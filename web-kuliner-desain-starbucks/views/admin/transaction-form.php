<?php
$modePesanan = $old['mode'] === 'pesanan';
?>
<p class="back-link">
    <a href="<?= url('/admin/transaksi') ?>"><?= icon('chevron-left') ?> Kembali ke daftar transaksi</a>
</p>

<div class="admin-head">
    <div>
        <h1>Catat Transaksi</h1>
        <p class="admin-head__desc">Pilih pesanan website atau catat pembelian langsung di kasir, lalu simpan. Satu pesanan hanya bisa dicatat satu transaksi.</p>
    </div>
</div>

<form class="panel admin-form trx-form" method="post" action="<?= url('/admin/transaksi/tambah') ?>" data-trx-form>
    <?= csrf_field() ?>

    <?php if (!empty($errors)): ?>
        <?php require VIEW_PATH . '/partials/errors.php'; ?>
    <?php endif; ?>

    <fieldset class="form-block<?= isset($errors['mode']) ? ' has-error' : '' ?>">
        <legend class="form-block__title">Sumber transaksi</legend>
        <div class="choice-grid">
            <label class="choice">
                <input type="radio" name="mode" value="pesanan" data-trx-mode <?= $modePesanan ? 'checked' : '' ?>>
                <span class="choice__icon"><?= icon('bag') ?></span>
                <span class="choice__text">
                    <strong>Dari pesanan website</strong>
                    <small>Total mengikuti total pesanan dan status pesanan menjadi selesai.</small>
                </span>
            </label>
            <label class="choice">
                <input type="radio" name="mode" value="langsung" data-trx-mode <?= !$modePesanan ? 'checked' : '' ?>>
                <span class="choice__icon"><?= icon('receipt') ?></span>
                <span class="choice__text">
                    <strong>Transaksi langsung di kasir</strong>
                    <small>Untuk pembelian yang tidak lewat halaman Pesan.</small>
                </span>
            </label>
        </div>
        <?php if (isset($errors['mode'])): ?>
            <p class="field-error"><?= icon('alert') ?> <?= e($errors['mode']) ?></p>
        <?php endif; ?>
    </fieldset>

    <div class="trx-source" data-trx-pesanan>
        <div class="field<?= isset($errors['pesanan_id']) ? ' has-error' : '' ?>">
            <label for="pesanan_id">Pesanan website</label>
            <?php if ($pesananTersedia === []): ?>
                <p class="field-hint">Semua pesanan website sudah tercatat transaksinya. Gunakan transaksi langsung di kasir bila perlu.</p>
            <?php else: ?>
                <select id="pesanan_id" name="pesanan_id" data-trx-pesanan-select <?= isset($errors['pesanan_id']) ? 'aria-invalid="true"' : '' ?>>
                    <option value="">Pilih pesanan yang akan dicatat</option>
                    <?php foreach ($pesananTersedia as $p): ?>
                        <option value="<?= (int) $p['id'] ?>" data-total="<?= (int) $p['total'] ?>" <?= (string) $p['id'] === $old['pesanan_id'] ? 'selected' : '' ?>>
                            <?= e($p['kode_pesanan']) ?> &middot; <?= e($p['nama_pembeli']) ?> &middot; <?= rupiah($p['total']) ?> &middot; <?= e(label_status_pesanan($p['status'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="field-hint">Hanya pesanan yang belum memiliki transaksi yang bisa dipilih.</p>
                <div class="readout">
                    <span>Total transaksi</span>
                    <strong data-trx-order-total>Rp0</strong>
                </div>
            <?php endif; ?>
            <?php if (isset($errors['pesanan_id'])): ?>
                <p class="field-error"><?= icon('alert') ?> <?= e($errors['pesanan_id']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="trx-source" data-trx-langsung>
        <div class="field<?= isset($errors['total']) ? ' has-error' : '' ?>">
            <label for="total">Total transaksi (Rp)</label>
            <input type="number" id="total" name="total" value="<?= e($old['total']) ?>" min="1000" step="1" inputmode="numeric" data-trx-total-input <?= isset($errors['total']) ? 'aria-invalid="true"' : '' ?>>
            <p class="field-hint">Minimal Rp1.000. Tulis angka saja tanpa titik. Contoh: 47000.</p>
            <?php if (isset($errors['total'])): ?>
                <p class="field-error"><?= icon('alert') ?> <?= e($errors['total']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <fieldset class="form-block<?= isset($errors['metode_bayar']) ? ' has-error' : '' ?>">
        <legend class="form-block__title">Metode pembayaran</legend>
        <div class="choice-grid choice-grid--three">
            <?php
            $metodePilihan = [
                'tunai' => ['label' => 'Tunai', 'ket' => 'Uang tunai di kasir'],
                'debit' => ['label' => 'Debit', 'ket' => 'Kartu debit di mesin EDC'],
                'qris' => ['label' => 'QRIS', 'ket' => 'Pindai kode QRIS di kasir'],
            ];
            foreach ($metodePilihan as $nilai => $m):
            ?>
                <label class="choice choice--compact">
                    <input type="radio" name="metode_bayar" value="<?= e($nilai) ?>" <?= $old['metode_bayar'] === $nilai ? 'checked' : '' ?> required>
                    <span class="choice__text">
                        <strong><?= e($m['label']) ?></strong>
                        <small><?= e($m['ket']) ?></small>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
        <?php if (isset($errors['metode_bayar'])): ?>
            <p class="field-error"><?= icon('alert') ?> <?= e($errors['metode_bayar']) ?></p>
        <?php endif; ?>
    </fieldset>

    <p class="form-note"><?= icon('info') ?> <span>Pastikan uang sudah diterima di kasir sebelum menyimpan. Transaksi yang sudah tersimpan tidak bisa dihapus dari website.</span></p>

    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan Transaksi</button>
        <a class="btn btn--outline" href="<?= url('/admin/transaksi') ?>">Batal</a>
    </div>
</form>
