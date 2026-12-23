<div class="admin-head">
    <div>
        <h1>Pesanan</h1>
        <p class="admin-head__desc">Pesanan dari website, urut dari yang terbaru. Buka detail untuk mengubah status.</p>
    </div>
</div>

<?php if ($pesanan === []): ?>
    <div class="panel empty-state">
        <h2>Belum ada pesanan baru.</h2>
        <p>Pesanan yang dikirim pembeli lewat halaman Pesan akan langsung tampil di sini.</p>
        <a class="btn btn--outline" href="<?= url('/admin') ?>">Kembali ke Dashboard</a>
    </div>
<?php else: ?>
    <ul class="data-panel order-list">
        <?php foreach ($pesanan as $p): ?>
            <li class="order-item<?= (int) $p['sudah_dilihat'] === 0 ? ' is-unseen' : '' ?>">
                <a class="order-row__link" href="<?= url('/admin/pesanan/' . (int) $p['id']) ?>">
                    <span class="order-row__main">
                        <span class="order-row__code">
                            <?= e($p['kode_pesanan']) ?>
                            <?php if ((int) $p['sudah_dilihat'] === 0): ?>
                                <span class="badge badge--unseen">Belum dilihat</span>
                            <?php endif; ?>
                        </span>
                        <span class="order-row__sub"><?= e($p['nama_pembeli']) ?> &middot; <?= e(label_metode_pesan($p['metode_pesan'])) ?><?= $p['metode_pesan'] === 'antar_ke_rumah' && !empty($p['alamat']) ? ' &middot; ' . e($p['alamat']) : '' ?></span>
                    </span>
                    <span class="order-row__meta">
                        <span class="order-row__date"><?= e(tanggal($p['created_at'])) ?></span>
                        <strong class="order-row__total"><?= rupiah($p['total']) ?></strong>
                    </span>
                    <span class="order-row__status">
                        <span class="badge badge--<?= e($p['status']) ?>"><?= e(label_status_pesanan($p['status'])) ?></span>
                    </span>
                    <span class="order-row__arrow" aria-hidden="true"><?= icon('arrow-right') ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
