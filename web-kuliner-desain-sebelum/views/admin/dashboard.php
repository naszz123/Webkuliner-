<?php
$angka = static fn(float $n): string => rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
$titikGaris = [];
foreach ($grafik as $g) {
    $titikGaris[] = $angka($g['x']) . ',' . $angka($g['y']);
}
$svgGaris = implode(' ', $titikGaris);
$svgArea = $svgGaris . ' ' . $angka($grafik[count($grafik) - 1]['x']) . ',100 ' . $angka($grafik[0]['x']) . ',100';
?>
<div class="admin-head">
    <div>
        <p class="admin-head__date"><?= e($tanggalHariIni) ?></p>
        <h1>Dashboard</h1>
    </div>
    <a class="btn btn--outline" href="<?= url('/admin/transaksi/tambah') ?>">Catat Transaksi</a>
</div>

<div class="dash-grid">
    <section class="panel dash-new" aria-labelledby="judul-pesanan-baru">
        <div class="dash-new__top">
            <div>
                <h2 id="judul-pesanan-baru">Pesanan baru</h2>
                <p>Belum dilihat admin</p>
            </div>
            <p class="dash-new__count" aria-label="<?= count($notifikasi) ?> pesanan baru"><?= count($notifikasi) ?></p>
        </div>

        <?php if ($notifikasi === []): ?>
            <div class="empty-inline">
                <p><strong>Belum ada pesanan baru.</strong></p>
                <p>Pesanan yang dikirim lewat halaman Pesan akan muncul di sini.</p>
            </div>
        <?php else: ?>
            <ul class="notif-list">
                <?php foreach ($notifikasi as $n): ?>
                    <li>
                        <a class="notif-item" href="<?= url('/admin/pesanan/' . (int) $n['id']) ?>">
                            <span class="notif-item__main">
                                <span class="notif-item__code"><?= e($n['kode_pesanan']) ?></span>
                                <span class="notif-item__meta"><?= e($n['nama_pembeli']) ?> &middot; <?= e(label_metode_pesan($n['metode_pesan'])) ?> &middot; <?= e(tanggal($n['created_at'])) ?></span>
                            </span>
                            <span class="notif-item__side">
                                <strong><?= rupiah($n['total']) ?></strong>
                                <span class="notif-item__link">Lihat detail <?= icon('arrow-right') ?></span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <div class="dash-stats">
        <section class="panel stat-block" aria-labelledby="judul-ulasan-masuk">
            <p class="stat-block__label" id="judul-ulasan-masuk">Ulasan masuk</p>
            <p class="stat-block__value"><?= (int) $jumlahUlasan ?></p>
            <a class="text-link" href="<?= url('/admin/ulasan') ?>">Lihat ulasan <?= icon('arrow-right') ?></a>
        </section>
        <section class="panel stat-block" aria-labelledby="judul-transaksi-hari-ini">
            <p class="stat-block__label" id="judul-transaksi-hari-ini">Transaksi hari ini</p>
            <p class="stat-block__value stat-block__value--money"><?= rupiah($totalHariIni) ?></p>
            <a class="text-link" href="<?= url('/admin/transaksi') ?>">Lihat transaksi <?= icon('arrow-right') ?></a>
        </section>
    </div>
</div>

<section class="panel chart-panel" aria-labelledby="judul-grafik-penjualan">
    <div class="chart-panel__head">
        <div>
            <h2 id="judul-grafik-penjualan">Penjualan 7 hari terakhir</h2>
            <p>Total transaksi tercatat per hari, dalam rupiah</p>
        </div>
        <p class="chart-panel__sum">
            <span>Total 7 hari</span>
            <strong><?= rupiah($totalGrafik) ?></strong>
        </p>
    </div>

    <div class="chart">
        <div class="chart__y" aria-hidden="true">
            <?php foreach ($garisGrafik as $garis): ?>
                <span style="--y: <?= $angka($garis['posisi']) ?>%"><?= e($garis['label']) ?></span>
            <?php endforeach; ?>
        </div>

        <div class="chart__plot">
            <svg class="chart__svg" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                <?php foreach ($garisGrafik as $garis): ?>
                    <line class="chart__grid<?= $garis['posisi'] >= 100 ? ' chart__grid--dasar' : '' ?>" x1="0" y1="<?= $angka($garis['posisi']) ?>" x2="100" y2="<?= $angka($garis['posisi']) ?>" vector-effect="non-scaling-stroke" />
                <?php endforeach; ?>
                <polygon class="chart__area" points="<?= e($svgArea) ?>" />
                <polyline class="chart__line" points="<?= e($svgGaris) ?>" vector-effect="non-scaling-stroke" />
            </svg>

            <ol class="chart__points" aria-label="Nilai penjualan per hari">
                <?php foreach ($grafik as $g): ?>
                    <li class="chart__point<?= $g['hari_ini'] ? ' is-today' : '' ?>" tabindex="0" style="--x: <?= $angka($g['x']) ?>%; --y: <?= $angka($g['y']) ?>%" aria-label="<?= e($g['label'] . ($g['hari_ini'] ? ' (hari ini)' : '') . ': ' . rupiah($g['total'])) ?>">
                        <span class="chart__dot" aria-hidden="true"></span>
                        <span class="chart__tip<?= e($g['kelas_tip']) ?>">
                            <span class="chart__tip-hari"><?= e($g['label']) ?><?= $g['hari_ini'] ? ' (hari ini)' : '' ?></span>
                            <strong><?= rupiah($g['total']) ?></strong>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>

        <ol class="chart__x" aria-hidden="true">
            <?php foreach ($grafik as $g): ?>
                <li<?= $g['hari_ini'] ? ' class="is-today"' : '' ?> style="--x: <?= $angka($g['x']) ?>%">
                    <span class="chart__day"><?= e($g['hari']) ?></span>
                    <span class="chart__date"><?= e($g['tanggal_pendek']) ?></span>
                    <span class="chart__date-num"><?= e($g['tanggal_angka']) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="admin-section" aria-labelledby="judul-pesanan-terbaru">
    <div class="admin-section__head">
        <h2 id="judul-pesanan-terbaru">Pesanan terbaru</h2>
        <a class="text-link" href="<?= url('/admin/pesanan') ?>">Semua pesanan <?= icon('arrow-right') ?></a>
    </div>

    <?php if ($pesananTerbaru === []): ?>
        <div class="panel empty-state">
            <h3>Belum ada pesanan baru.</h3>
            <p>Pesanan yang dikirim lewat halaman Pesan akan tampil di sini.</p>
            <a class="btn btn--outline" href="<?= url('/') ?>">Buka Beranda</a>
        </div>
    <?php else: ?>
        <ul class="data-panel">
            <?php foreach ($pesananTerbaru as $p): ?>
                <li class="order-item<?= (int) $p['sudah_dilihat'] === 0 ? ' is-unseen' : '' ?>">
                    <a class="order-row__link" href="<?= url('/admin/pesanan/' . (int) $p['id']) ?>">
                        <span class="order-row__main">
                            <span class="order-row__code"><?= e($p['kode_pesanan']) ?></span>
                            <span class="order-row__sub"><?= e($p['nama_pembeli']) ?> &middot; <?= e(label_metode_pesan($p['metode_pesan'])) ?></span>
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
</section>
