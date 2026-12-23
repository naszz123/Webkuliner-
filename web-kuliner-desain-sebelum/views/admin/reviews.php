<div class="admin-head">
    <div>
        <h1>Ulasan</h1>
        <p class="admin-head__desc">Ulasan pembeli terbaru beserta foto atau video lampirannya. Ulasan hanya bisa dibaca, tidak bisa diubah.</p>
    </div>
</div>

<?php if ($ulasan === []): ?>
    <div class="panel empty-state">
        <h2>Belum ada ulasan masuk.</h2>
        <p>Ulasan yang ditulis pembeli lewat halaman Ulasan akan tampil di sini untuk dibaca admin.</p>
        <a class="btn btn--outline" href="<?= url('/ulasan') ?>">Buka Form Ulasan</a>
    </div>
<?php else: ?>
    <div class="data-panel review-list">
        <?php foreach ($ulasan as $u): ?>
            <?php
            $fotos = array_values(array_filter($u['media'], static fn(array $m): bool => $m['jenis'] === 'foto'));
            $videos = array_values(array_filter($u['media'], static fn(array $m): bool => $m['jenis'] === 'video'));
            ?>
            <article class="review-item">
                <header class="review-item__head">
                    <div>
                        <h2 class="review-item__name"><?= e($u['nama_pengulas']) ?></h2>
                        <p class="review-item__date"><?= e(tanggal($u['created_at'])) ?></p>
                    </div>
                    <?php if ($fotos !== []): ?>
                        <span class="badge badge--netral"><?= icon('image') ?> <?= count($fotos) ?> foto</span>
                    <?php elseif ($videos !== []): ?>
                        <span class="badge badge--netral"><?= icon('video') ?> 1 video</span>
                    <?php endif; ?>
                </header>

                <p class="review-item__text"><?= nl2br(e($u['isi'])) ?></p>

                <?php if ($fotos !== []): ?>
                    <ul class="review-photos" aria-label="Foto lampiran ulasan">
                        <?php foreach ($fotos as $m): ?>
                            <li>
                                <a href="<?= media_ulasan_url($m['path']) ?>" target="_blank" rel="noopener">
                                    <img src="<?= media_ulasan_url($m['path']) ?>" alt="Foto lampiran ulasan dari <?= e($u['nama_pengulas']) ?>" width="1200" height="900" loading="lazy">
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php foreach ($videos as $m): ?>
                    <figure class="review-video">
                        <video controls preload="none" playsinline <?= !empty($m['poster']) ? 'poster="' . media_ulasan_url($m['poster']) . '"' : '' ?>>
                            <source src="<?= media_ulasan_url($m['path']) ?>" type="video/mp4">
                            Browser Anda tidak mendukung pemutar video.
                        </video>
                        <figcaption>
                            Video ulasan<?= !empty($m['durasi_detik']) ? ' &middot; ' . (int) $m['durasi_detik'] . ' detik' : '' ?>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
