<p class="back-link">
    <a href="<?= url('/admin/pesanan') ?>"><?= icon('chevron-left') ?> Kembali ke daftar pesanan</a>
</p>

<div class="admin-head">
    <div>
        <p class="admin-head__date">Dikirim <?= e(tanggal($pesanan['created_at'])) ?></p>
        <h1><?= e($pesanan['kode_pesanan']) ?> <span class="badge badge--<?= e($pesanan['status']) ?>"><?= e(label_status_pesanan($pesanan['status'])) ?></span></h1>
    </div>
    <a class="btn btn--outline" href="<?= url('/admin/transaksi/tambah') ?>">Catat Transaksi</a>
</div>

<div class="detail-grid">
    <section class="panel" aria-labelledby="judul-rincian">
        <h2 id="judul-rincian">Rincian pesanan</h2>
        <ul class="item-list">
            <?php foreach ($pesanan['items'] as $item): ?>
                <li class="item-list__row">
                    <p class="item-list__name"><?= e($item['nama_produk']) ?></p>
                    <p class="item-list__meta"><?= (int) $item['qty'] ?> × <?= rupiah($item['harga_satuan']) ?></p>
                    <p class="item-list__amount"><?= rupiah($item['subtotal']) ?></p>
                </li>
            <?php endforeach; ?>
            <?php if (!empty($pesanan['diskon']) && (int) $pesanan['diskon'] > 0): ?>
                <li class="item-list__row">
                    <p class="item-list__name">Subtotal</p>
                    <p class="item-list__amount"><?= rupiah((int) $pesanan['total'] + (int) $pesanan['diskon']) ?></p>
                </li>
                <li class="item-list__row">
                    <p class="item-list__name">Diskon kode <?= e($pesanan['kode_promo'] ?? '') ?></p>
                    <p class="item-list__amount">-<?= rupiah($pesanan['diskon']) ?></p>
                </li>
            <?php endif; ?>
            <li class="item-list__row item-list__row--total">
                <p class="item-list__name">Total</p>
                <p class="item-list__amount"><?= rupiah($pesanan['total']) ?></p>
            </li>
        </ul>
    </section>

    <div class="detail-side">
        <section class="panel" aria-labelledby="judul-pembeli">
            <h2 id="judul-pembeli">Pembeli dan pengantaran</h2>
            <dl class="detail-list">
                <div>
                    <dt>Nama pembeli</dt>
                    <dd><?= e($pesanan['nama_pembeli']) ?></dd>
                </div>
                <div>
                    <dt>Nomor HP</dt>
                    <dd><?= e($pesanan['no_hp']) ?></dd>
                </div>
                <div>
                    <dt>Metode pesan</dt>
                    <dd><?= e(label_metode_pesan($pesanan['metode_pesan'])) ?></dd>
                </div>
                <?php if (!empty($pesanan['alamat'])): ?>
                    <div>
                        <dt>Alamat pengantaran</dt>
                        <dd><?= e($pesanan['alamat']) ?></dd>
                    </div>
                <?php endif; ?>
                <div>
                    <dt>Dilihat admin</dt>
                    <dd><?= (int) $pesanan['sudah_dilihat'] === 1 ? 'Sudah' : 'Belum' ?></dd>
                </div>
            </dl>
        </section>

        <section class="panel" aria-labelledby="judul-status">
            <h2 id="judul-status">Status pesanan</h2>
            <p class="panel-lead">Status berjalan dari baru, diproses, lalu selesai. Status tidak bisa dikembalikan ke baru.</p>

            <?php if ($pesanan['status'] === 'selesai'): ?>
                <p class="status-note"><?= icon('check') ?> Pesanan ini sudah selesai dan tidak bisa diubah lagi.</p>
            <?php else: ?>
                <div class="status-actions">
                    <?php if ($pesanan['status'] === 'baru'): ?>
                        <form method="post" action="<?= url('/admin/pesanan/' . (int) $pesanan['id'] . '/status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="diproses">
                            <button class="btn btn--primary btn--block" type="submit">Tandai Diproses</button>
                        </form>
                        <form method="post" action="<?= url('/admin/pesanan/' . (int) $pesanan['id'] . '/status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="selesai">
                            <button class="btn btn--outline btn--block" type="submit">Tandai Selesai</button>
                        </form>
                    <?php else: ?>
                        <form method="post" action="<?= url('/admin/pesanan/' . (int) $pesanan['id'] . '/status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="selesai">
                            <button class="btn btn--primary btn--block" type="submit">Tandai Selesai</button>
                        </form>
                    <?php endif; ?>
                </div>
                <p class="status-hint"><?= icon('info') ?> <span>Mencatat transaksi dari pesanan ini otomatis mengubah status menjadi selesai.</span></p>
            <?php endif; ?>
        </section>
    </div>
</div>
