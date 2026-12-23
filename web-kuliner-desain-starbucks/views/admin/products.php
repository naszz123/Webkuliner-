<div class="admin-head">
    <div>
        <h1>Produk</h1>
        <p class="admin-head__desc">Kelola foto, nama, deskripsi, dan harga menu yang tampil di Beranda.</p>
    </div>
    <a class="btn btn--primary" href="<?= url('/admin/produk/tambah') ?>"><?= icon('plus') ?> Tambah Produk</a>
</div>

<?php if ($produk === []): ?>
    <div class="panel empty-state">
        <h2>Belum ada produk</h2>
        <p>Tambahkan menu pertama agar pembeli bisa melihat foto, deskripsi, dan harganya di Beranda.</p>
        <a class="btn btn--primary" href="<?= url('/admin/produk/tambah') ?>"><?= icon('plus') ?> Tambah Produk</a>
    </div>
<?php else: ?>
    <ul class="data-panel product-list">
        <?php foreach ($produk as $p): ?>
            <li class="product-row">
                <img class="product-row__img" src="<?= media_produk_url($p['foto']) ?>" alt="Foto <?= e($p['nama']) ?>" width="1200" height="900" loading="lazy">
                <div class="product-row__main">
                    <h2 class="product-row__name"><?= e($p['nama']) ?></h2>
                    <p class="product-row__desc"><?= e($p['deskripsi']) ?></p>
                    <p class="product-row__price"><?= rupiah($p['harga']) ?></p>
                </div>
                <div class="product-row__actions">
                    <a class="btn btn--outline btn--sm" href="<?= url('/admin/produk/' . (int) $p['id'] . '/edit') ?>"><?= icon('pencil') ?> Edit</a>
                    <form class="product-row__delete" method="post" action="<?= url('/admin/produk/' . (int) $p['id'] . '/hapus') ?>" data-delete-form data-nama="<?= e($p['nama']) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn--danger-ghost btn--sm" type="submit"><?= icon('trash') ?> Hapus</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<dialog class="dialog" data-delete-dialog aria-labelledby="judul-dialog-hapus">
    <div class="dialog__body">
        <h2 id="judul-dialog-hapus">Hapus produk ini?</h2>
        <p><strong data-delete-name></strong> akan dihapus dari daftar produk dan tidak tampil lagi di Beranda. Pesanan lama tetap menyimpan nama produk ini.</p>
        <div class="dialog__actions">
            <button class="btn btn--outline" type="button" data-dialog-cancel>Batal</button>
            <button class="btn btn--danger" type="button" data-dialog-confirm>Hapus Produk</button>
        </div>
    </div>
</dialog>
