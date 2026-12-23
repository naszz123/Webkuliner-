<div class="admin-head">
    <div>
        <h1>Pengaturan</h1>
        <p class="admin-head__desc">Atur identitas usaha, kontak, tautan publik, dan data login admin. Nilai di sini dipakai di halaman publik dan untuk masuk ke panel admin.</p>
    </div>
</div>

<form class="panel admin-form settings-form" method="post" action="<?= url('/admin/pengaturan') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <?php if (!empty($errors)): ?>
        <?php require VIEW_PATH . '/partials/errors.php'; ?>
    <?php endif; ?>

    <fieldset class="form-block">
        <legend class="form-block__title">Visual situs</legend>
        <p class="form-block__hint">Ganti foto hero di beranda dan ikon website yang tampil di tab peramban. Berkas diproses otomatis: foto hero menjadi JPG maksimal 1920 piksel, ikon dipotong persegi dan disimpan sebagai PNG 128 piksel.</p>

        <div class="settings-visual">
            <div class="field<?= isset($errors['hero_foto']) ? ' has-error' : '' ?>" data-photo-field>
                <label for="hero_foto">Foto hero beranda</label>
                <div class="photo-preview photo-preview--hero" data-photo-preview-wrap>
                    <img src="<?= e($heroUrl) ?>" alt="Pratinjau foto hero" data-photo-preview>
                    <p class="photo-preview__empty" data-photo-empty hidden><?= icon('image') ?> Belum ada foto hero</p>
                </div>
                <input class="sr-only" type="file" id="hero_foto" name="hero_foto" accept="image/jpeg,image/png,image/webp" data-photo-input <?= isset($errors['hero_foto']) ? 'aria-invalid="true" aria-describedby="err-hero"' : '' ?>>
                <label class="btn btn--outline btn--sm photo-pick" for="hero_foto"><?= icon('image') ?> Pilih foto hero</label>
                <p class="field-hint">JPG, PNG, atau WEBP, maksimal <?= max(1, env_int('UPLOAD_FOTO_MAX_MB', 5)) ?> MB. Foto dikompres ke JPG dengan lebar maksimal 1920 piksel. Biarkan kosong bila tidak mengganti.</p>
                <p class="photo-filename" data-photo-name></p>
                <?php if ($heroCustom): ?>
                    <label class="check-inline">
                        <input type="checkbox" name="hero_hapus" value="1">
                        <span>Hapus foto kustom dan pakai foto bawaan</span>
                    </label>
                <?php endif; ?>
                <?php if (isset($errors['hero_foto'])): ?>
                    <p class="field-error" id="err-hero"><?= icon('alert') ?> <?= e($errors['hero_foto']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['ikon_web']) ? ' has-error' : '' ?>" data-photo-field>
                <label for="ikon_web">Ikon website</label>
                <div class="photo-preview photo-preview--ikon" data-photo-preview-wrap>
                    <img src="<?= e($ikonUrl) ?>" alt="Pratinjau ikon website" data-photo-preview>
                    <p class="photo-preview__empty" data-photo-empty hidden><?= icon('image') ?> Belum ada ikon</p>
                </div>
                <input class="sr-only" type="file" id="ikon_web" name="ikon_web" accept="image/png,image/jpeg,image/webp" data-photo-input <?= isset($errors['ikon_web']) ? 'aria-invalid="true" aria-describedby="err-ikon"' : '' ?>>
                <label class="btn btn--outline btn--sm photo-pick" for="ikon_web"><?= icon('image') ?> Pilih ikon</label>
                <p class="field-hint">PNG, JPG, atau WEBP, maksimal 2 MB. Sebaiknya gambar persegi; bagian tengah otomatis dipotong dan transparansi PNG dipertahankan.</p>
                <p class="photo-filename" data-photo-name></p>
                <?php if ($ikonCustom): ?>
                    <label class="check-inline">
                        <input type="checkbox" name="ikon_hapus" value="1">
                        <span>Hapus ikon kustom dan pakai ikon bawaan</span>
                    </label>
                <?php endif; ?>
                <?php if (isset($errors['ikon_web'])): ?>
                    <p class="field-error" id="err-ikon"><?= icon('alert') ?> <?= e($errors['ikon_web']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </fieldset>

    <fieldset class="form-block">
        <legend class="form-block__title">Profil usaha</legend>
        <p class="form-block__hint">Identitas dan kontak yang tampil untuk pembeli di halaman publik.</p>

        <div class="field-grid">
            <div class="field<?= isset($errors['nama_usaha']) ? ' has-error' : '' ?>">
                <label for="nama_usaha">Nama usaha</label>
                <input type="text" id="nama_usaha" name="nama_usaha" value="<?= e($old['nama_usaha']) ?>" maxlength="60" required <?= isset($errors['nama_usaha']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Tampil di header, judul halaman, dan footer publik. Maksimal 60 karakter.</p>
                <?php if (isset($errors['nama_usaha'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['nama_usaha']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['tagline']) ? ' has-error' : '' ?>">
                <label for="tagline">Tagline</label>
                <input type="text" id="tagline" name="tagline" value="<?= e($old['tagline']) ?>" maxlength="120" required <?= isset($errors['tagline']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Satu kalimat singkat tentang usaha Anda. Maksimal 120 karakter.</p>
                <?php if (isset($errors['tagline'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['tagline']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['email_usaha']) ? ' has-error' : '' ?>">
                <label for="email_usaha">Email usaha</label>
                <input type="email" id="email_usaha" name="email_usaha" value="<?= e($old['email_usaha']) ?>" maxlength="150" autocomplete="email" required <?= isset($errors['email_usaha']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Untuk kontak usaha. Bukan email untuk masuk ke panel admin.</p>
                <?php if (isset($errors['email_usaha'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['email_usaha']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['telepon']) ? ' has-error' : '' ?>">
                <label for="telepon">Nomor telepon atau WhatsApp</label>
                <input type="tel" id="telepon" name="telepon" value="<?= e($old['telepon']) ?>" maxlength="20" autocomplete="tel" required <?= isset($errors['telepon']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Boleh memakai spasi atau tanda hubung. 9 sampai 15 digit angka.</p>
                <?php if (isset($errors['telepon'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['telepon']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="field<?= isset($errors['alamat']) ? ' has-error' : '' ?>">
            <label for="alamat">Alamat usaha</label>
            <input type="text" id="alamat" name="alamat" value="<?= e($old['alamat']) ?>" maxlength="200" autocomplete="street-address" required <?= isset($errors['alamat']) ? 'aria-invalid="true"' : '' ?>>
            <p class="field-hint">Alamat singkat yang tampil di footer publik. Maksimal 200 karakter.</p>
            <?php if (isset($errors['alamat'])): ?>
                <p class="field-error"><?= icon('alert') ?> <?= e($errors['alamat']) ?></p>
            <?php endif; ?>
        </div>
    </fieldset>

    <fieldset class="form-block">
        <legend class="form-block__title">Tautan publik</legend>
        <p class="form-block__hint">Tautan media sosial yang dikosongkan tidak ditampilkan di footer.</p>

        <div class="field<?= isset($errors['maps_embed']) ? ' has-error' : '' ?>">
            <label for="maps_embed">Tautan Google Maps</label>
            <input type="url" id="maps_embed" name="maps_embed" value="<?= e($old['maps_embed']) ?>" maxlength="500" required <?= isset($errors['maps_embed']) ? 'aria-invalid="true"' : '' ?>>
            <p class="field-hint">Tempel tautan Google Maps berawalan https://. Tombol Buka di Maps tampil di footer semua halaman publik.</p>
            <?php if (isset($errors['maps_embed'])): ?>
                <p class="field-error"><?= icon('alert') ?> <?= e($errors['maps_embed']) ?></p>
            <?php endif; ?>
        </div>

        <div class="field-grid">
            <div class="field<?= isset($errors['instagram']) ? ' has-error' : '' ?>">
                <label for="instagram">Tautan Instagram <span class="optional">(opsional)</span></label>
                <input type="url" id="instagram" name="instagram" value="<?= e($old['instagram']) ?>" maxlength="255" <?= isset($errors['instagram']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Contoh: https://www.instagram.com/namausaha. Kosongkan bila tidak ditampilkan.</p>
                <?php if (isset($errors['instagram'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['instagram']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['facebook']) ? ' has-error' : '' ?>">
                <label for="facebook">Tautan Facebook <span class="optional">(opsional)</span></label>
                <input type="url" id="facebook" name="facebook" value="<?= e($old['facebook']) ?>" maxlength="255" <?= isset($errors['facebook']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Contoh: https://www.facebook.com/namausaha. Kosongkan bila tidak ditampilkan.</p>
                <?php if (isset($errors['facebook'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['facebook']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['tiktok']) ? ' has-error' : '' ?>">
                <label for="tiktok">Tautan TikTok <span class="optional">(opsional)</span></label>
                <input type="url" id="tiktok" name="tiktok" value="<?= e($old['tiktok']) ?>" maxlength="255" <?= isset($errors['tiktok']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Contoh: https://www.tiktok.com/@namausaha. Kosongkan bila tidak ditampilkan.</p>
                <?php if (isset($errors['tiktok'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['tiktok']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </fieldset>

    <fieldset class="form-block">
        <legend class="form-block__title">Akun admin</legend>
        <p class="form-block__hint">Email login dipakai untuk masuk ke panel admin. Untuk mengganti email atau password, isi password saat ini. Biarkan kolom password baru kosong bila tidak ingin mengganti.</p>

        <div class="field-grid">
            <div class="field<?= isset($errors['email_login']) ? ' has-error' : '' ?>">
                <label for="email_login">Email login admin</label>
                <input type="email" id="email_login" name="email_login" value="<?= e($old['email_login']) ?>" maxlength="150" autocomplete="username" required <?= isset($errors['email_login']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Email untuk masuk ke panel admin. Saat ini: <?= e(admin_email()) ?>.</p>
                <?php if (isset($errors['email_login'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['email_login']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['password_saat_ini']) ? ' has-error' : '' ?>">
                <label for="password_saat_ini">Password saat ini</label>
                <input type="password" id="password_saat_ini" name="password_saat_ini" autocomplete="current-password" maxlength="72" <?= isset($errors['password_saat_ini']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Wajib diisi bila mengubah email login atau password.</p>
                <?php if (isset($errors['password_saat_ini'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['password_saat_ini']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['password_baru']) ? ' has-error' : '' ?>">
                <label for="password_baru">Password baru <span class="optional">(opsional)</span></label>
                <input type="password" id="password_baru" name="password_baru" autocomplete="new-password" maxlength="72" <?= isset($errors['password_baru']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Minimal 8 karakter. Password disimpan dalam bentuk hash bcrypt.</p>
                <?php if (isset($errors['password_baru'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['password_baru']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['password_konfirmasi']) ? ' has-error' : '' ?>">
                <label for="password_konfirmasi">Ulangi password baru <span class="optional">(opsional)</span></label>
                <input type="password" id="password_konfirmasi" name="password_konfirmasi" autocomplete="new-password" maxlength="72" <?= isset($errors['password_konfirmasi']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-hint">Tulis ulang password baru yang sama.</p>
                <?php if (isset($errors['password_konfirmasi'])): ?>
                    <p class="field-error"><?= icon('alert') ?> <?= e($errors['password_konfirmasi']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </fieldset>

    <div class="form-actions">
        <button class="btn btn--primary" type="submit">Simpan Pengaturan</button>
        <a class="btn btn--outline" href="<?= url('/admin') ?>">Batal</a>
    </div>
</form>
