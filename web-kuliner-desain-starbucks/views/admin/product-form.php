<?php
$isEdit = $mode === 'edit';
$action = $isEdit ? '/admin/produk/' . (int) $produk['id'] . '/edit' : '/admin/produk/tambah';
$currentPhoto = $isEdit ? media_produk_url($produk['foto']) : '';
?>
<p class="back-link">
    <a href="<?= url('/admin/produk') ?>"><?= icon('chevron-left') ?> Kembali ke daftar produk</a>
</p>

<div class="admin-head">
    <div>
        <h1><?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?></h1>
        <p class="admin-head__desc"><?= $isEdit ? 'Perbarui data produk atau ganti fotonya. Biarkan foto kosong bila tidak ingin mengganti.' : 'Isi data produk dan unggah foto. Foto wajib diisi dan akan dikompres otomatis.' ?></p>
    </div>
</div>

<form class="panel admin-form" method="post" action="<?= url($action) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <?php if (!empty($errors)): ?>
        <?php require VIEW_PATH . '/partials/errors.php'; ?>
    <?php endif; ?>

    <div class="admin-form__grid">
        <div class="admin-form__fields">
            <div class="field<?= isset($errors['nama']) ? ' has-error' : '' ?>">
                <label for="nama">Nama produk</label>
                <input type="text" id="nama" name="nama" value="<?= e($old['nama']) ?>" maxlength="120" required <?= isset($errors['nama']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Maksimal 120 karakter. Contoh: Nasi Goreng Kampung.</p>
                <?php if (isset($errors['nama'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['nama']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['deskripsi']) ? ' has-error' : '' ?>">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000" required <?= isset($errors['deskripsi']) ? 'aria-invalid="true"' : '' ?>><?= e($old['deskripsi']) ?></textarea>
                <p class="field-hint">Jelaskan isi porsi atau bahan utama singkat, maksimal 1000 karakter.</p>
                <?php if (isset($errors['deskripsi'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['deskripsi']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['kategori']) ? ' has-error' : '' ?>">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required <?= isset($errors['kategori']) ? 'aria-invalid="true" aria-describedby="err-kategori"' : '' ?>>
                    <option value="makanan" <?= ($old['kategori'] ?? 'makanan') === 'makanan' ? 'selected' : '' ?>>Makanan</option>
                    <option value="minuman" <?= ($old['kategori'] ?? '') === 'minuman' ? 'selected' : '' ?>>Minuman</option>
                </select>
                <p class="field-hint">Pilih Makanan atau Minuman agar produk tampil di katalog yang tepat.</p>
                <?php if (isset($errors['kategori'])): ?>
                    <p class="field-error" id="err-kategori"><?= icon('alert') ?> <?= e($errors['kategori']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['harga']) ? ' has-error' : '' ?>">
                <label for="harga">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" value="<?= e($old['harga']) ?>" min="1000" step="1" inputmode="numeric" required <?= isset($errors['harga']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Tulis angka saja tanpa titik. Minimal Rp1.000. Contoh: 25000.</p>
                <?php if (isset($errors['harga'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['harga']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="admin-form__photo">
            <div class="field<?= isset($errors['foto']) ? ' has-error' : '' ?>" data-photo-field>
                <label for="foto"><?= $isEdit ? 'Ganti foto (opsional)' : 'Foto produk' ?></label>

                <div class="photo-preview" data-photo-preview-wrap>
                    <img src="<?= e($currentPhoto) ?>" alt="<?= $isEdit ? 'Foto ' . e($produk['nama']) . ' saat ini' : 'Pratinjau foto produk' ?>" data-photo-preview <?= $isEdit ? '' : 'hidden' ?>>
                    <p class="photo-preview__empty" data-photo-empty <?= $isEdit ? 'hidden' : '' ?>><?= icon('image') ?> Belum ada foto dipilih</p>
                </div>

                <input class="sr-only" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" data-photo-input <?= $isEdit ? '' : 'required' ?>>
                <label class="btn btn--outline btn--sm photo-pick" for="foto"><?= icon('image') ?> Pilih foto</label>
                <p class="field-hint"><?= $isEdit ? 'Biarkan kosong bila foto tidak diganti. ' : '' ?>JPG, PNG, atau WEBP, maksimal 5 MB. Foto dikompres otomatis ke lebar maksimal 1280 piksel.</p>
                <p class="photo-filename" data-photo-name></p>
                <?php if (isset($errors['foto'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['foto']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button class="btn btn--primary" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
        <a class="btn btn--outline" href="<?= url('/admin/produk') ?>">Batal</a>
    </div>
</form>
