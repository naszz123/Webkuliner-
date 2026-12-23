<section class="success-page">
    <div class="container success-wrap">
        <div class="success-panel">
            <div class="success-mark" aria-hidden="true"><?= icon('check') ?></div>
            <p class="success-eyebrow">Pesanan diterima</p>
            <h1>Terima kasih, <?= e($pesanan['nama_pembeli']) ?></h1>
            <p class="success-lead">Pesanan Anda sudah kami terima. Silakan bayar di kasir saat pengambilan atau pengantaran.</p>

            <div class="code-box">
                <span>Kode pesanan</span>
                <strong><?= e($pesanan['kode_pesanan']) ?></strong>
            </div>

            <ul class="success-items">
                <?php foreach ($pesanan['items'] as $item): ?>
                    <li>
                        <span><?= e($item['nama_produk']) ?> &times; <?= (int) $item['qty'] ?></span>
                        <strong><?= rupiah($item['subtotal']) ?></strong>
                    </li>
                <?php endforeach; ?>
                <?php if (!empty($pesanan['diskon']) && (int) $pesanan['diskon'] > 0): ?>
                    <li>
                        <span>Diskon kode <?= e($pesanan['kode_promo'] ?? '') ?> (<?= (int) ($pesanan['persen_diskon'] ?? 0) ?>%)</span>
                        <strong>-<?= rupiah($pesanan['diskon']) ?></strong>
                    </li>
                <?php endif; ?>
            </ul>

            <dl class="success-meta">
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
                    <dt>Total dibayar di kasir</dt>
                    <dd class="success-total"><?= rupiah($pesanan['total']) ?></dd>
                </div>
            </dl>

            <p class="success-note"><?= icon('info') ?> <span>Tunjukkan kode pesanan di atas saat mengambil atau menerima pesanan. Simpan halaman ini atau catat kodenya.</span></p>

            <div class="success-actions">
                <a class="btn btn--primary" href="<?= url('/') ?>">Kembali ke Beranda</a>
                <a class="btn btn--outline" href="<?= url('/pesan') ?>">Pesan Menu Lain</a>
            </div>
        </div>
    </div>
</section>
