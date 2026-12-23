<div class="admin-head">
    <div>
        <h1>Transaksi</h1>
        <p class="admin-head__desc">Riwayat transaksi yang sudah dicatat di kasir. Transaksi yang tersimpan tidak bisa dihapus.</p>
    </div>
    <a class="btn btn--primary" href="<?= url('/admin/transaksi/tambah') ?>"><?= icon('plus') ?> Catat Transaksi</a>
</div>

<?php if ($transaksi === []): ?>
    <div class="panel empty-state">
        <h2>Belum ada transaksi</h2>
        <p>Catat pembayaran pelanggan di kasir, baik dari pesanan website maupun pembelian langsung.</p>
        <a class="btn btn--primary" href="<?= url('/admin/transaksi/tambah') ?>"><?= icon('plus') ?> Catat Transaksi</a>
    </div>
<?php else: ?>
    <ul class="data-panel trx-list">
        <?php foreach ($transaksi as $t): ?>
            <li class="trx-row">
                <div class="trx-row__main">
                    <p class="trx-row__code"><?= e($t['kode_transaksi']) ?></p>
                    <p class="trx-row__source">
                        <?php if ($t['pesanan_id'] !== null): ?>
                            Pesanan <a href="<?= url('/admin/pesanan/' . (int) $t['pesanan_id']) ?>"><?= e($t['kode_pesanan']) ?></a>
                        <?php else: ?>
                            Kasir langsung
                        <?php endif; ?>
                    </p>
                </div>
                <div class="trx-row__meta">
                    <p class="trx-row__date"><?= e(tanggal($t['created_at'])) ?></p>
                    <span class="badge badge--netral"><?= e(label_metode_bayar($t['metode_bayar'])) ?></span>
                </div>
                <strong class="trx-row__total"><?= rupiah($t['total']) ?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
