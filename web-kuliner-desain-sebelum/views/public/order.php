<section class="page-head">
    <div class="container">
        <h1>Pesan Menu</h1>
        <p>Pilih menu dan jumlahnya, isi data pemesan, lalu kirim pesanan. Pembayaran dilakukan di kasir saat pengambilan atau pengantaran.</p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php if ($produk === []): ?>
            <div class="panel empty-state">
                <h2>Belum ada menu yang bisa dipesan.</h2>
                <p>Pengelola sedang memperbarui daftar menu. Silakan kembali lagi beberapa saat lagi.</p>
                <a class="btn btn--outline" href="<?= url('/') ?>">Kembali ke Beranda</a>
            </div>
        <?php else: ?>
        <form class="order-layout" id="form-pesan" method="post" action="<?= url('/pesan') ?>" data-order-form data-promo-url="<?= url('/pesan/kode-promo') ?>">
            <?= csrf_field() ?>
            <div class="hp-field" aria-hidden="true">
                <label for="situs_web">Jangan isi kolom ini</label>
                <input type="text" id="situs_web" name="situs_web" tabindex="-1" autocomplete="off">
            </div>

            <div class="panel order-form">
                <?php if (!empty($errors)): ?>
                    <?php require VIEW_PATH . '/partials/errors.php'; ?>
                <?php endif; ?>

                <fieldset class="form-block<?= isset($errors['items']) ? ' has-error' : '' ?>" <?= isset($errors['items']) ? 'aria-describedby="err-items"' : '' ?>>
                    <legend class="form-block__title">Pilih menu</legend>
                    <p class="form-block__hint">Isi jumlah untuk menu yang ingin dipesan. Jumlah per menu 1 sampai 50.</p>

                    <div class="order-menu">
                        <?php foreach ($produk as $p):
                            $qty = (int) ($old['qty'][$p['id']] ?? 0);
                        ?>
                            <div class="order-row" data-order-row data-nama="<?= e($p['nama']) ?>" data-harga="<?= (int) $p['harga'] ?>">
                                <img class="order-row__img" src="<?= media_produk_url($p['foto']) ?>" alt="Foto <?= e($p['nama']) ?>" width="1200" height="900" loading="lazy">
                                <div class="order-row__info">
                                    <p class="order-row__name"><?= e($p['nama']) ?></p>
                                    <p class="order-row__price"><?= rupiah($p['harga']) ?></p>
                                </div>
                                <div class="qty">
                                    <button class="qty__btn" type="button" data-qty-minus aria-label="Kurangi jumlah <?= e($p['nama']) ?>">
                                        <?= icon('minus') ?>
                                    </button>
                                    <input class="qty__input" type="number" name="qty[<?= (int) $p['id'] ?>]" value="<?= $qty ?>" min="0" max="50" step="1" inputmode="numeric" aria-label="Jumlah <?= e($p['nama']) ?>" data-qty-input>
                                    <button class="qty__btn" type="button" data-qty-plus aria-label="Tambah jumlah <?= e($p['nama']) ?>">
                                        <?= icon('plus') ?>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (isset($errors['items'])): ?>
                        <p class="field-error" id="err-items"><?= icon('alert') ?> <?= e($errors['items']) ?></p>
                    <?php endif; ?>
                </fieldset>

                <fieldset class="form-block">
                    <legend class="form-block__title">Data pemesan</legend>

                    <div class="field-grid">
                        <div class="field<?= isset($errors['nama_pembeli']) ? ' has-error' : '' ?>">
                            <label for="nama_pembeli">Nama lengkap</label>
                            <input type="text" id="nama_pembeli" name="nama_pembeli" value="<?= e($old['nama_pembeli']) ?>" maxlength="100" autocomplete="name" placeholder="Masukkan nama lengkap" required <?= isset($errors['nama_pembeli']) ? 'aria-invalid="true" aria-describedby="err-nama"' : '' ?>>
                            <?php if (isset($errors['nama_pembeli'])): ?>
                                <p class="field-error" id="err-nama"><?= icon('alert') ?> <?= e($errors['nama_pembeli']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="field<?= isset($errors['no_hp']) ? ' has-error' : '' ?>">
                            <label for="no_hp">Nomor HP</label>
                            <input type="tel" id="no_hp" name="no_hp" value="<?= e($old['no_hp']) ?>" maxlength="15" inputmode="numeric" pattern="[0-9]{9,15}" autocomplete="tel" placeholder="08xxxxxxxxxx" required <?= isset($errors['no_hp']) ? 'aria-invalid="true" aria-describedby="err-hp bantuan-hp"' : 'aria-describedby="bantuan-hp"' ?>>
                            <p class="field-hint" id="bantuan-hp">9 sampai 15 digit angka, tanpa spasi atau tanda hubung.</p>
                            <?php if (isset($errors['no_hp'])): ?>
                                <p class="field-error" id="err-hp"><?= icon('alert') ?> <?= e($errors['no_hp']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-block<?= isset($errors['metode_pesan']) || isset($errors['alamat']) ? ' has-error' : '' ?>">
                    <legend class="form-block__title">Metode pesan</legend>
                    <p class="form-block__hint">Pilih cara pesanan Anda diterima.</p>

                    <div class="choice-grid">
                        <label class="choice">
                            <input type="radio" name="metode_pesan" value="ambil_ke_tempat" data-metode <?= $old['metode_pesan'] === 'ambil_ke_tempat' ? 'checked' : '' ?> required>
                            <span class="choice__icon"><?= icon('bag') ?></span>
                            <span class="choice__text">
                                <strong>Ambil ke tempat</strong>
                                <small>Ambil sendiri di kasir, bayar di tempat.</small>
                            </span>
                        </label>
                        <label class="choice">
                            <input type="radio" name="metode_pesan" value="antar_ke_rumah" data-metode <?= $old['metode_pesan'] === 'antar_ke_rumah' ? 'checked' : '' ?> required>
                            <span class="choice__icon"><?= icon('truck') ?></span>
                            <span class="choice__text">
                                <strong>Antar ke rumah</strong>
                                <small>Kami antar ke alamat Anda, bayar saat diantar.</small>
                            </span>
                        </label>
                    </div>
                    <?php if (isset($errors['metode_pesan'])): ?>
                        <p class="field-error"><?= icon('alert') ?> <?= e($errors['metode_pesan']) ?></p>
                    <?php endif; ?>

                    <div class="field field--alamat<?= $old['metode_pesan'] === 'antar_ke_rumah' ? ' is-visible' : '' ?><?= isset($errors['alamat']) ? ' has-error' : '' ?>" data-alamat-wrap>
                        <label for="alamat">Alamat pengantaran</label>
                        <textarea id="alamat" name="alamat" rows="3" maxlength="500" autocomplete="street-address" placeholder="Nama jalan, nomor rumah, kelurahan, kota" <?= isset($errors['alamat']) ? 'aria-invalid="true" aria-describedby="err-alamat"' : '' ?>><?= e($old['alamat']) ?></textarea>
                        <p class="field-hint">Wajib diisi bila memilih antar ke rumah.</p>
                        <?php if (isset($errors['alamat'])): ?>
                            <p class="field-error" id="err-alamat"><?= icon('alert') ?> <?= e($errors['alamat']) ?></p>
                        <?php endif; ?>
                    </div>
                </fieldset>
            </div>

            <aside class="panel order-summary" aria-labelledby="judul-ringkasan">
                <h2 id="judul-ringkasan">Ringkasan pesanan</h2>

                <div class="summary-rows" data-summary-rows>
                    <?php foreach ($produk as $p):
                        $qty = (int) ($old['qty'][$p['id']] ?? 0);
                        if ($qty < 1) {
                            continue;
                        }
                    ?>
                        <div class="summary-row" data-summary-row data-id="<?= (int) $p['id'] ?>" data-nama="<?= e($p['nama']) ?>" data-harga="<?= (int) $p['harga'] ?>" data-qty="<?= $qty ?>">
                            <span data-summary-label><?= e($p['nama']) ?> &times; <?= $qty ?></span>
                            <strong data-summary-subtotal><?= rupiah($p['harga'] * $qty) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="summary-empty" data-summary-empty <?= array_sum(array_map('intval', $old['qty'])) > 0 ? 'hidden' : '' ?>>Belum ada menu dipilih.</p>

                <div class="summary-row" data-summary-subtotal-row hidden>
                    <span>Subtotal</span>
                    <strong data-summary-subtotal>Rp0</strong>
                </div>
                <div class="summary-row summary-discount" data-summary-discount-row hidden>
                    <span data-summary-discount-label>Diskon</span>
                    <strong data-summary-discount>-Rp0</strong>
                </div>

                <div class="field summary-promo<?= isset($errors['kode_promo']) ? ' has-error' : '' ?>">
                    <label for="kode_promo">Kode promo <span class="optional">(opsional)</span></label>
                    <input type="text" id="kode_promo" name="kode_promo" value="<?= e($old['kode_promo'] ?? '') ?>" maxlength="30" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="Contoh: HEMAT10" data-promo-input <?= isset($errors['kode_promo']) ? 'aria-invalid="true" aria-describedby="err-kode-promo"' : 'aria-describedby="promo-status"' ?>>
                    <p class="promo-status" id="promo-status" data-promo-status aria-live="polite" hidden></p>
                    <?php if (isset($errors['kode_promo'])): ?>
                        <p class="field-error" id="err-kode-promo"><?= icon('alert') ?> <?= e($errors['kode_promo']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="summary-total">
                    <span>Total</span>
                    <strong data-summary-total><?php
                        $totalAwal = 0;
                        foreach ($produk as $p) {
                            $totalAwal += (int) ($old['qty'][$p['id']] ?? 0) * (int) $p['harga'];
                        }
                        echo rupiah($totalAwal);
                    ?></strong>
                </div>

                <p class="summary-note"><?= icon('info') ?> <span>Pembayaran dilakukan di kasir saat pengambilan atau pengantaran.</span></p>

                <button class="btn btn--primary btn--block" type="submit">Kirim Pesanan</button>
                <p class="summary-hint">Nomor HP dan alamat hanya dipakai untuk memproses pesanan Anda.</p>
            </aside>
        </form>
        <?php endif; ?>
    </div>
</section>
