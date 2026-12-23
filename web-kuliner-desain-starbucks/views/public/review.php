<section class="page-head">
    <div class="container">
        <h1>Tulis Ulasan</h1>
        <p>Ceritakan pengalaman Anda makan di Kuliner apa adanya. Ulasan Anda dibaca admin untuk memperbaiki rasa dan pelayanan.</p>
    </div>
</section>

<section class="section section--tight">
    <div class="container review-layout">
        <form class="panel review-form" method="post" action="<?= url('/ulasan') ?>" enctype="multipart/form-data" data-review-form novalidate>
            <?= csrf_field() ?>
            <div class="hp-field" aria-hidden="true">
                <label for="situs_web">Jangan isi kolom ini</label>
                <input type="text" id="situs_web" name="situs_web" tabindex="-1" autocomplete="off">
            </div>

            <?php if (!empty($errors)): ?>
                <?php require VIEW_PATH . '/partials/errors.php'; ?>
            <?php endif; ?>

            <div class="field<?= isset($errors['nama_pengulas']) ? ' has-error' : '' ?>" data-field-wrap="nama_pengulas">
                <label for="nama_pengulas">Nama Anda</label>
                <input type="text" id="nama_pengulas" name="nama_pengulas" value="<?= e($old['nama_pengulas']) ?>" maxlength="100" autocomplete="name" placeholder="Nama Anda" required<?= isset($errors['nama_pengulas']) ? ' aria-invalid="true" aria-describedby="err-nama"' : '' ?>>
                <p class="field-error" id="err-nama" data-field-error="nama_pengulas"<?= isset($errors['nama_pengulas']) ? '' : ' hidden' ?>><?= icon('alert') ?><span data-field-error-text><?= e($errors['nama_pengulas'] ?? '') ?></span></p>
            </div>

            <div class="field<?= isset($errors['isi']) ? ' has-error' : '' ?>" data-field-wrap="isi">
                <div class="field__label-row">
                    <label for="isi">Isi ulasan</label>
                    <span class="char-count" data-char-count aria-live="polite"><?= mb_strlen($old['isi']) ?>/1000</span>
                </div>
                <textarea id="isi" name="isi" rows="7" minlength="10" maxlength="1000" required placeholder="Tulis pengalaman Anda" data-char-input aria-describedby="<?= isset($errors['isi']) ? 'bantuan-isi err-isi' : 'bantuan-isi' ?>"<?= isset($errors['isi']) ? ' aria-invalid="true"' : '' ?>><?= e($old['isi']) ?></textarea>
                <p class="field-hint" id="bantuan-isi">Minimal 10 karakter, maksimal 1000 karakter.</p>
                <p class="field-error" id="err-isi" data-field-error="isi"<?= isset($errors['isi']) ? '' : ' hidden' ?>><?= icon('alert') ?><span data-field-error-text><?= e($errors['isi'] ?? '') ?></span></p>
            </div>

            <fieldset class="form-block form-block--media">
                <legend class="form-block__title">Lampiran <span class="optional">(opsional)</span></legend>
                <p class="form-block__hint" id="bantuan-lampiran">Maksimal 3 foto (5 MB) atau 1 video (20 detik, 50 MB).</p>

                <div class="upload-box">
                    <div class="upload-options">
                        <div class="upload-option">
                            <input class="upload-box__input sr-only" type="file" id="foto" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple data-foto-input aria-describedby="bantuan-lampiran err-media"<?= isset($errors['media']) ? ' aria-invalid="true"' : '' ?>>
                            <label class="btn btn--outline btn--sm upload-box__pick" for="foto"><?= icon('image') ?> Pilih foto</label>
                        </div>
                        <div class="upload-option">
                            <input class="upload-box__input sr-only" type="file" id="video" name="video" accept="video/mp4,video/quicktime" data-video-input aria-describedby="bantuan-lampiran err-media"<?= isset($errors['media']) ? ' aria-invalid="true"' : '' ?>>
                            <label class="btn btn--outline btn--sm upload-box__pick" for="video"><?= icon('video') ?> Pilih video</label>
                        </div>
                    </div>
                    <ul class="upload-list" data-foto-list aria-label="Foto terpilih"></ul>
                    <ul class="upload-list" data-video-list aria-label="Video terpilih"></ul>
                    <div class="media-choice" data-media-choice role="group" aria-labelledby="judul-pilihan-lampiran" hidden>
                        <p class="media-choice__title" id="judul-pilihan-lampiran">Ganti lampiran?</p>
                        <p class="media-choice__text" data-choice-text></p>
                        <div class="media-choice__actions">
                            <button class="btn btn--primary btn--sm" type="button" data-choice-confirm>Ganti</button>
                            <button class="btn btn--outline btn--sm" type="button" data-choice-cancel>Batalkan</button>
                        </div>
                    </div>
                </div>
                <p class="field-error" id="err-media" data-media-error role="alert"<?= isset($errors['media']) ? '' : ' hidden' ?>><?= icon('alert') ?><span data-media-error-text><?= e($errors['media'] ?? '') ?></span></p>
                <p class="sr-only" aria-live="polite" data-media-status></p>
            </fieldset>

            <p class="field-error review-form__error" data-form-error role="alert"<?= isset($errors['umum']) ? '' : ' hidden' ?>><?= icon('alert') ?><span data-form-error-text><?= e($errors['umum'] ?? '') ?></span></p>

            <button class="btn btn--primary btn--lg" type="submit" data-review-submit>
                <span class="btn__spinner" aria-hidden="true" data-submit-spinner hidden></span>
                <span data-submit-label>Kirim Ulasan</span>
            </button>
        </form>

        <aside class="review-guide" aria-labelledby="judul-panduan">
            <h2 id="judul-panduan">Panduan menulis ulasan</h2>
            <ul class="guide-list">
                <li><?= icon('message') ?><span>Ceritakan rasa, porsi, dan pelayanan apa adanya supaya masukan Anda berguna.</span></li>
                <li><?= icon('pencil') ?><span>Isi ulasan minimal 10 karakter dan maksimal 1000 karakter.</span></li>
                <li><?= icon('image') ?><span>Lampirkan maksimal 3 foto atau 1 video berdurasi maksimal 20 detik.</span></li>
                <li><?= icon('info') ?><span>Ulasan hanya dibaca admin dan tidak ditampilkan di halaman publik.</span></li>
            </ul>
            <p class="review-guide__note">Lampiran boleh dikosongkan bila Anda hanya ingin menulis ulasan.</p>
        </aside>
    </div>
</section>
