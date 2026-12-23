/* Interaksi halaman Kuliner: jumlah pesanan, ringkasan, unggahan ulasan,
   drawer admin, dialog hapus produk, pratinjau foto, dan form transaksi. */
(function () {
    'use strict';

    const rupiah = (angka) => 'Rp' + Math.round(angka).toLocaleString('id-ID');

    /* ---------------------------------------------------------------- */
    /* Form pemesanan                                                   */
    /* ---------------------------------------------------------------- */

    function initOrderForm(form) {
        const rows = Array.from(form.querySelectorAll('[data-order-row]'));
        const summaryWrap = form.querySelector('[data-summary-rows]');
        const summaryEmpty = form.querySelector('[data-summary-empty]');
        const summaryTotal = form.querySelector('[data-summary-total]');
        const promoInput = form.querySelector('[data-promo-input]');
        const promoStatus = form.querySelector('[data-promo-status]');
        const subtotalRow = form.querySelector('[data-summary-subtotal-row]');
        const subtotalEl = form.querySelector('[data-summary-subtotal]');
        const discountRow = form.querySelector('[data-summary-discount-row]');
        const discountLabel = form.querySelector('[data-summary-discount-label]');
        const discountEl = form.querySelector('[data-summary-discount]');
        if (!rows.length || !summaryWrap) return;

        let promoPersen = 0;
        let promoKodeAktif = '';
        let promoTimer = null;
        let promoSeq = 0;

        const state = new Map();
        rows.forEach((row) => {
            const input = row.querySelector('[data-qty-input]');
            state.set(input.name, {
                nama: row.dataset.nama,
                harga: Number(row.dataset.harga),
                qty: 0,
                input: input,
                minus: row.querySelector('[data-qty-minus]'),
                plus: row.querySelector('[data-qty-plus]'),
            });
        });

        function baca(input) {
            const nilai = parseInt(input.value, 10);
            return Number.isFinite(nilai) ? nilai : 0;
        }

        function batasi(nilai) {
            return Math.max(0, Math.min(50, nilai));
        }

        function bangunBaris() {
            summaryWrap.textContent = '';
            let total = 0;
            let adaItem = false;

            state.forEach((item, key) => {
                const qty = batasi(item.qty);
                item.qty = qty;
                item.input.value = String(qty);
                item.minus.disabled = qty <= 0;
                item.plus.disabled = qty >= 50;

                if (qty < 1) return;
                adaItem = true;
                const subtotal = qty * item.harga;
                total += subtotal;

                const baris = document.createElement('div');
                baris.className = 'summary-row';
                const label = document.createElement('span');
                label.textContent = item.nama + ' \u00d7 ' + qty;
                const harga = document.createElement('strong');
                harga.textContent = rupiah(subtotal);
                baris.append(label, harga);
                summaryWrap.appendChild(baris);
            });

            if (summaryEmpty) summaryEmpty.hidden = adaItem;

            const diskon = promoPersen > 0 ? Math.round(total * promoPersen / 100) : 0;
            if (subtotalRow) subtotalRow.hidden = diskon <= 0;
            if (subtotalEl) subtotalEl.textContent = rupiah(total);
            if (discountRow) discountRow.hidden = diskon <= 0;
            if (discountLabel) discountLabel.textContent = 'Diskon ' + promoKodeAktif + ' (' + promoPersen + '%)';
            if (discountEl) discountEl.textContent = '-' + rupiah(diskon);
            if (summaryTotal) summaryTotal.textContent = rupiah(Math.max(0, total - diskon));
        }

        function aturStatusPromo(teks, jenis) {
            if (!promoStatus) return;
            promoStatus.textContent = teks;
            promoStatus.hidden = teks === '';
            promoStatus.classList.toggle('is-ok', jenis === 'ok');
            promoStatus.classList.toggle('is-error', jenis === 'error');
        }

        async function periksaPromo() {
            if (!promoInput) return;
            const kode = promoInput.value.trim().toUpperCase();
            if (kode === '') {
                promoPersen = 0;
                promoKodeAktif = '';
                aturStatusPromo('', '');
                bangunBaris();
                return;
            }
            const seq = ++promoSeq;
            aturStatusPromo('Memeriksa kode promo...', '');
            try {
                const respons = await fetch(form.dataset.promoUrl + '?kode=' + encodeURIComponent(kode), {
                    headers: { Accept: 'application/json' },
                });
                const hasil = await respons.json();
                if (seq !== promoSeq) return;
                if (hasil && hasil.ok) {
                    promoPersen = Number(hasil.persen) || 0;
                    promoKodeAktif = kode;
                    aturStatusPromo(String(hasil.message || ''), 'ok');
                } else {
                    promoPersen = 0;
                    promoKodeAktif = '';
                    aturStatusPromo(String((hasil && hasil.message) || 'Kode promo tidak ditemukan atau sudah tidak aktif.'), 'error');
                }
            } catch (error) {
                if (seq !== promoSeq) return;
                promoPersen = 0;
                promoKodeAktif = '';
                aturStatusPromo('Kode promo belum bisa diperiksa. Diskon akan diperiksa lagi saat pesanan dikirim.', 'error');
            }
            bangunBaris();
        }

        if (promoInput) {
            promoInput.addEventListener('input', () => {
                const errServer = form.querySelector('#err-kode-promo');
                if (errServer) errServer.hidden = true;
                promoInput.closest('.field')?.classList.remove('has-error');
                promoInput.removeAttribute('aria-invalid');
                promoInput.setAttribute('aria-describedby', 'promo-status');
                clearTimeout(promoTimer);
                promoTimer = setTimeout(periksaPromo, 300);
            });
            if (promoInput.value.trim() !== '') periksaPromo();
        }

        rows.forEach((row) => {
            const input = row.querySelector('[data-qty-input]');
            const key = input.name;
            const item = state.get(key);
            item.qty = batasi(baca(input));

            row.querySelector('[data-qty-minus]').addEventListener('click', () => {
                item.qty = batasi(item.qty - 1);
                bangunBaris();
            });
            row.querySelector('[data-qty-plus]').addEventListener('click', () => {
                item.qty = batasi(item.qty + 1);
                bangunBaris();
            });
            input.addEventListener('input', () => {
                const nilai = baca(input);
                item.qty = Number.isFinite(nilai) ? batasi(nilai) : 0;
                // Jangan menimpa input saat pengguna sedang mengosongkannya.
                if (input.value !== '') {
                    item.input.value = String(item.qty);
                } else {
                    item.qty = 0;
                }
                bangunBaris();
            });
            input.addEventListener('blur', () => {
                item.qty = batasi(baca(input));
                bangunBaris();
            });
        });

        bangunBaris();

        const alamatWrap = form.querySelector('[data-alamat-wrap]');
        const alamat = form.querySelector('#alamat');
        const radios = form.querySelectorAll('[data-metode]');
        function aturAlamat() {
            const antar = form.querySelector('[data-metode][value="antar_ke_rumah"]:checked');
            if (!alamatWrap || !alamat) return;
            alamat.disabled = !antar;
            if (!antar) {
                alamat.removeAttribute('required');
            }
            // Tampilan diatur CSS :has(); kelas ini cadangan untuk browser lama.
            alamatWrap.classList.toggle('is-visible', Boolean(antar));
        }
        radios.forEach((radio) => radio.addEventListener('change', aturAlamat));
        aturAlamat();
    }

    /* ---------------------------------------------------------------- */
    /* Form ulasan                                                      */
    /* ---------------------------------------------------------------- */

    function initReviewForm(form) {
        const isi = form.querySelector('[data-char-input]');
        const counter = form.querySelector('[data-char-count]');
        const namaInput = form.querySelector('#nama_pengulas');
        const fotoInput = form.querySelector('[data-foto-input]');
        const videoInput = form.querySelector('[data-video-input]');
        const fotoList = form.querySelector('[data-foto-list]');
        const videoList = form.querySelector('[data-video-list]');
        const uploadBox = form.querySelector('.upload-box');
        const choiceBox = form.querySelector('[data-media-choice]');
        const choiceText = form.querySelector('[data-choice-text]');
        const choiceConfirm = form.querySelector('[data-choice-confirm]');
        const choiceCancel = form.querySelector('[data-choice-cancel]');
        const errorBox = form.querySelector('[data-media-error]');
        const errorText = form.querySelector('[data-media-error-text]');
        const statusBox = form.querySelector('[data-media-status]');
        const formErrorBox = form.querySelector('[data-form-error]');
        const formErrorText = form.querySelector('[data-form-error-text]');
        const submitBtn = form.querySelector('[data-review-submit]');
        const submitSpinner = form.querySelector('[data-submit-spinner]');
        const submitLabel = form.querySelector('[data-submit-label]');
        if (!fotoInput || !videoInput || !fotoList || !videoList) return;

        const ratingInputs = Array.from(form.querySelectorAll('[data-rating-input]'));
        const ratingItems = Array.from(form.querySelectorAll('[data-rating-item]'));
        const ratingLabel = form.querySelector('[data-rating-label]');
        const RATING_TEXT = { 1: 'Sangat kurang', 2: 'Kurang', 3: 'Cukup', 4: 'Baik', 5: 'Sangat baik' };

        function bintangTerpilih() {
            const dipilih = ratingInputs.find((input) => input.checked);
            return dipilih ? Number(dipilih.value) : 0;
        }

        function perbaruiRating() {
            const nilai = bintangTerpilih();
            ratingItems.forEach((item) => {
                item.classList.toggle('is-filled', nilai > 0 && Number(item.dataset.ratingItem) <= nilai);
            });
            if (ratingLabel) {
                ratingLabel.textContent = nilai > 0 ? nilai + ' ' + RATING_TEXT[nilai] : 'Pilih bintang';
            }
        }

        const MAKS_FOTO = 3;
        const MAKS_FOTO_BYTES = 5 * 1024 * 1024;
        const MAKS_VIDEO_BYTES = 50 * 1024 * 1024;
        const MAKS_VIDEO_DETIK = 20;
        const SISI_FOTO_MAKS = 1280;

        let fotoItems = [];
        let videoItem = null;
        let pendingChoice = null;
        let nextId = 1;
        let mediaSibuk = 0;
        let sedangKirim = false;
        let antreanMedia = Promise.resolve();

        function pesanStatus(teks) {
            if (statusBox) statusBox.textContent = teks;
        }

        function pesanErrorMedia(teks) {
            if (!errorBox) return;
            if (errorText) {
                errorText.textContent = teks;
            } else {
                errorBox.textContent = teks;
            }
            errorBox.hidden = teks === '';
            [fotoInput, videoInput].forEach((input) => {
                if (teks !== '') input.setAttribute('aria-invalid', 'true');
                else input.removeAttribute('aria-invalid');
            });
        }

        function pesanErrorForm(teks) {
            if (!formErrorBox) return;
            if (formErrorText) {
                formErrorText.textContent = teks;
            } else {
                formErrorBox.textContent = teks;
            }
            formErrorBox.hidden = teks === '';
        }

        function aturErrorField(nama, pesan) {
            const wrap = form.querySelector(`[data-field-wrap="${nama}"]`);
            if (!wrap) return;
            const input = wrap.querySelector('input, textarea');
            const kotak = wrap.querySelector('[data-field-error]');
            const teks = kotak ? kotak.querySelector('[data-field-error-text]') : null;
            if (!input || !kotak || !teks) return;
            teks.textContent = pesan;
            kotak.hidden = pesan === '';
            wrap.classList.toggle('has-error', pesan !== '');
            if (nama === 'bintang') {
                ratingInputs.forEach((radio) => {
                    if (pesan !== '') {
                        radio.setAttribute('aria-invalid', 'true');
                        radio.setAttribute('aria-describedby', 'bantuan-bintang err-bintang');
                    } else {
                        radio.removeAttribute('aria-invalid');
                        radio.setAttribute('aria-describedby', 'bantuan-bintang');
                    }
                });
                return;
            }
            if (pesan !== '') {
                input.setAttribute('aria-invalid', 'true');
                input.setAttribute('aria-describedby', nama === 'isi' ? 'bantuan-isi err-isi' : 'err-nama');
            } else {
                input.removeAttribute('aria-invalid');
                if (nama === 'isi') input.setAttribute('aria-describedby', 'bantuan-isi');
                else input.removeAttribute('aria-describedby');
            }
        }

        function bersihkanError() {
            aturErrorField('nama_pengulas', '');
            aturErrorField('bintang', '');
            aturErrorField('isi', '');
            pesanErrorMedia('');
            pesanErrorForm('');
        }

        function formatUkuran(bytes) {
            if (!Number.isFinite(bytes) || bytes < 0) return '0 B';
            if (bytes >= 1024 * 1024) {
                return (bytes / (1024 * 1024)).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' MB';
            }
            if (bytes >= 1024) {
                return Math.round(bytes / 1024).toLocaleString('id-ID') + ' KB';
            }
            return bytes.toLocaleString('id-ID') + ' B';
        }

        function ekstensi(nama) {
            const cocok = /\.([a-z0-9]+)$/i.exec(nama);
            return cocok ? cocok[1].toLowerCase() : '';
        }

        function namaJpg(nama) {
            const dasar = nama.replace(/\.[^.]+$/, '') || 'foto';
            return dasar + '.jpg';
        }

        function perbaruiKunciInput() {
            const terkunci = sedangKirim || mediaSibuk > 0;
            fotoInput.disabled = terkunci;
            videoInput.disabled = terkunci;
            if (uploadBox) uploadBox.classList.toggle('is-busy', terkunci);
            form.querySelectorAll('[data-media-remove]').forEach((tombol) => {
                tombol.disabled = terkunci;
            });
            if (submitBtn) submitBtn.disabled = sedangKirim;
        }

        function aturTampilanKirim(aktif) {
            sedangKirim = aktif;
            form.classList.toggle('is-submitting', aktif);
            if (aktif) form.setAttribute('aria-busy', 'true');
            else form.removeAttribute('aria-busy');
            if (submitSpinner) submitSpinner.hidden = !aktif;
            if (submitLabel) submitLabel.textContent = aktif ? 'Mengirim ulasan...' : 'Kirim Ulasan';
            perbaruiKunciInput();
        }

        function tombolHapus(jenis, label, aksi) {
            const tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'upload-remove';
            tombol.dataset.mediaRemove = jenis;
            tombol.setAttribute('aria-label', label);
            tombol.innerHTML = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
            tombol.addEventListener('click', () => {
                if (sedangKirim || mediaSibuk > 0) return;
                aksi();
            });
            return tombol;
        }

        function renderFoto() {
            fotoList.textContent = '';
            fotoItems.forEach((item) => {
                const li = document.createElement('li');
                li.className = 'upload-item';
                li.dataset.fotoItem = String(item.id);

                const gambar = document.createElement('img');
                gambar.className = 'upload-item__thumb';
                gambar.src = item.previewUrl;
                gambar.alt = '';
                gambar.width = 64;
                gambar.height = 64;

                const info = document.createElement('div');
                info.className = 'upload-item__info';
                const nama = document.createElement('p');
                nama.className = 'upload-item__name';
                nama.textContent = item.nama;
                const ukuran = document.createElement('p');
                ukuran.className = 'upload-item__size';
                ukuran.textContent = item.ukuranTampil;
                info.append(nama, ukuran);

                li.append(gambar, info, tombolHapus('foto', 'Hapus foto ' + item.nama, () => hapusFoto(item.id)));
                fotoList.appendChild(li);
            });
        }

        function renderVideo() {
            videoList.textContent = '';
            if (!videoItem) return;
            const li = document.createElement('li');
            li.className = 'upload-item upload-item--video';
            li.dataset.videoItem = String(videoItem.id);

            const bingkai = document.createElement('div');
            bingkai.className = 'upload-item__media';
            const pemutar = document.createElement('video');
            pemutar.className = 'upload-item__video';
            pemutar.controls = true;
            pemutar.playsInline = true;
            pemutar.setAttribute('playsinline', '');
            pemutar.preload = 'metadata';
            pemutar.src = videoItem.previewUrl;
            pemutar.setAttribute('aria-label', 'Pratinjau video ' + videoItem.nama);
            pemutar.addEventListener('loadedmetadata', () => {
                if (!Number.isFinite(pemutar.duration) || pemutar.duration <= 0) return;
                try {
                    pemutar.currentTime = Math.min(0.1, pemutar.duration / 2);
                } catch (error) {
                    // Pratinjau tetap bisa diputar lewat kontrol bawaan.
                }
            }, { once: true });
            bingkai.appendChild(pemutar);

            const baris = document.createElement('div');
            baris.className = 'upload-item__row';
            const info = document.createElement('div');
            info.className = 'upload-item__info';
            const nama = document.createElement('p');
            nama.className = 'upload-item__name';
            nama.textContent = videoItem.nama;
            const ukuran = document.createElement('p');
            ukuran.className = 'upload-item__size';
            ukuran.textContent = formatUkuran(videoItem.ukuran);
            info.append(nama, ukuran);
            baris.append(info, tombolHapus('video', 'Hapus video ' + videoItem.nama, hapusVideo));

            li.append(bingkai, baris);
            videoList.appendChild(li);
        }

        function lepasVideo() {
            if (!videoItem) return;
            if (videoItem.previewUrl) URL.revokeObjectURL(videoItem.previewUrl);
            videoItem = null;
        }

        function tambahVideo(item) {
            if (videoItem) lepasVideo();
            item.previewUrl = URL.createObjectURL(item.file);
            videoItem = item;
            renderVideo();
        }

        function hapusFoto(id) {
            const indeks = fotoItems.findIndex((item) => item.id === id);
            if (indeks < 0) return;
            batalkanPilihan(false);
            const [dihapus] = fotoItems.splice(indeks, 1);
            if (dihapus && dihapus.previewUrl) URL.revokeObjectURL(dihapus.previewUrl);
            renderFoto();
            pesanErrorMedia('');
            pesanStatus('Foto dihapus.');
            perbaruiKunciInput();
        }

        function hapusVideo() {
            if (!videoItem) return;
            batalkanPilihan(false);
            lepasVideo();
            renderVideo();
            pesanErrorMedia('');
            pesanStatus('Video dihapus.');
            perbaruiKunciInput();
        }

        function batalkanPilihan(umumkan) {
            if (!pendingChoice) return;
            if (pendingChoice.jenis === 'foto') {
                pendingChoice.items.forEach((item) => {
                    if (item.previewUrl) URL.revokeObjectURL(item.previewUrl);
                });
            }
            pendingChoice = null;
            if (choiceBox) choiceBox.hidden = true;
            if (choiceText) choiceText.textContent = '';
            if (umumkan) pesanStatus('Pilihan lampiran dibatalkan.');
            perbaruiKunciInput();
        }

        function tampilkanPilihan(teks) {
            if (!choiceBox || !choiceText) return;
            choiceText.textContent = teks;
            choiceBox.hidden = false;
            pesanStatus(teks + ' Pilih Ganti atau Batalkan.');
        }

        function konfirmasiPilihan() {
            if (!pendingChoice || sedangKirim || mediaSibuk > 0) return;
            const pilihan = pendingChoice;
            pendingChoice = null;
            if (choiceBox) choiceBox.hidden = true;
            if (choiceText) choiceText.textContent = '';

            if (pilihan.jenis === 'foto') {
                if (videoItem) {
                    lepasVideo();
                    renderVideo();
                }
                fotoItems.push(...pilihan.items);
                renderFoto();
                pesanErrorMedia('');
                pesanStatus(pilihan.items.length + ' foto siap diunggah.');
            } else {
                if (fotoItems.length > 0) {
                    fotoItems.forEach((item) => {
                        if (item.previewUrl) URL.revokeObjectURL(item.previewUrl);
                    });
                    fotoItems = [];
                    renderFoto();
                }
                tambahVideo(pilihan.item);
                pesanErrorMedia('');
                pesanStatus('Video siap diunggah.');
            }
            perbaruiKunciInput();
        }

        function kompresFoto(file) {
            return new Promise((resolve, reject) => {
                const url = URL.createObjectURL(file);
                const gambar = new Image();
                gambar.decoding = 'async';
                gambar.onload = () => {
                    URL.revokeObjectURL(url);
                    const lebarAsli = gambar.naturalWidth;
                    const tinggiAsli = gambar.naturalHeight;
                    if (!lebarAsli || !tinggiAsli) {
                        reject(new Error('ukuran gambar'));
                        return;
                    }
                    const skala = Math.min(1, SISI_FOTO_MAKS / Math.max(lebarAsli, tinggiAsli));
                    const lebar = Math.max(1, Math.round(lebarAsli * skala));
                    const tinggi = Math.max(1, Math.round(tinggiAsli * skala));
                    const kanvas = document.createElement('canvas');
                    kanvas.width = lebar;
                    kanvas.height = tinggi;
                    const konteks = kanvas.getContext('2d');
                    if (!konteks) {
                        reject(new Error('kanvas'));
                        return;
                    }
                    // Latar putih untuk PNG/WEBP transparan agar hasil JPEG mirip kompresi server.
                    konteks.fillStyle = '#FFFFFF';
                    konteks.fillRect(0, 0, lebar, tinggi);
                    konteks.imageSmoothingEnabled = true;
                    konteks.imageSmoothingQuality = 'high';
                    try {
                        konteks.drawImage(gambar, 0, 0, lebar, tinggi);
                        kanvas.toBlob((blob) => {
                            if (!blob || blob.size === 0) {
                                reject(new Error('encoding'));
                                return;
                            }
                            resolve(blob);
                        }, 'image/jpeg', 0.86);
                    } catch (error) {
                        reject(error);
                    }
                };
                gambar.onerror = () => {
                    URL.revokeObjectURL(url);
                    reject(new Error('decode'));
                };
                gambar.src = url;
            });
        }

        function bacaDurasiVideo(file) {
            return new Promise((resolve, reject) => {
                const url = URL.createObjectURL(file);
                const pemutar = document.createElement('video');
                pemutar.preload = 'metadata';
                pemutar.muted = true;
                let selesai = false;
                const timer = setTimeout(() => {
                    akhiri(new Error('timeout'));
                }, 12000);

                function bersihkan() {
                    clearTimeout(timer);
                    pemutar.onloadedmetadata = null;
                    pemutar.onerror = null;
                    try {
                        pemutar.removeAttribute('src');
                        pemutar.load();
                    } catch (error) {
                        // Elemen sementara, cukup lepaskan URL objek.
                    }
                    URL.revokeObjectURL(url);
                }

                function akhiri(error, durasi) {
                    if (selesai) return;
                    selesai = true;
                    bersihkan();
                    if (error) reject(error);
                    else resolve(durasi);
                }

                pemutar.onloadedmetadata = () => {
                    const durasi = pemutar.duration;
                    if (!Number.isFinite(durasi) || durasi <= 0) {
                        akhiri(new Error('durasi'));
                        return;
                    }
                    akhiri(null, durasi);
                };
                pemutar.onerror = () => akhiri(new Error('decode'));
                pemutar.src = url;
                pemutar.load();
            });
        }

        async function prosesPilihanFoto(files) {
            mediaSibuk++;
            perbaruiKunciInput();
            pesanErrorMedia('');
            batalkanPilihan(false);
            const kesalahan = [];
            const baru = [];
            try {
                for (const file of files) {
                    if (fotoItems.length + baru.length >= MAKS_FOTO) {
                        kesalahan.push(file.name + ': Foto maksimal 3 berkas.');
                        continue;
                    }
                    const ext = ekstensi(file.name);
                    const tipe = (file.type || '').toLowerCase();
                    const tipeValid = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'].includes(tipe)
                        || (tipe === '' && ['jpg', 'jpeg', 'png', 'webp'].includes(ext));
                    if (!['jpg', 'jpeg', 'png', 'webp'].includes(ext) || !tipeValid) {
                        kesalahan.push(file.name + ': Format foto harus JPG, PNG, atau WEBP.');
                        continue;
                    }
                    if (file.size > MAKS_FOTO_BYTES) {
                        kesalahan.push(file.name + ': Ukuran foto maksimal 5 MB.');
                        continue;
                    }
                    let blob;
                    try {
                        blob = await kompresFoto(file);
                    } catch (error) {
                        kesalahan.push(file.name + ': Gambar tidak dapat dibaca atau rusak.');
                        continue;
                    }
                    const uploadFile = new File([blob], namaJpg(file.name), { type: 'image/jpeg' });
                    baru.push({
                        id: ++nextId,
                        jenis: 'foto',
                        nama: file.name,
                        uploadFile: uploadFile,
                        previewUrl: URL.createObjectURL(blob),
                        ukuranTampil: formatUkuran(uploadFile.size) + ' (asli ' + formatUkuran(file.size) + ')',
                    });
                }

                if (kesalahan.length) pesanErrorMedia(kesalahan.join('\n'));

                if (baru.length > 0) {
                    if (videoItem) {
                        pendingChoice = { jenis: 'foto', items: baru };
                        tampilkanPilihan('Anda sudah memilih video "' + videoItem.nama + '". Ganti dengan ' + baru.length + ' foto? Video yang dipilih akan dihapus.');
                    } else {
                        fotoItems.push(...baru);
                        renderFoto();
                        pesanStatus(baru.length + ' foto siap diunggah.');
                    }
                } else if (!kesalahan.length) {
                    pesanStatus('Tidak ada foto yang ditambahkan.');
                }
            } finally {
                mediaSibuk--;
                perbaruiKunciInput();
            }
        }

        async function prosesPilihanVideo(file) {
            mediaSibuk++;
            perbaruiKunciInput();
            pesanErrorMedia('');
            batalkanPilihan(false);
            try {
                const ext = ekstensi(file.name);
                const tipe = (file.type || '').toLowerCase();
                const tipeValid = ['video/mp4', 'video/quicktime'].includes(tipe)
                    || (tipe === '' && ['mp4', 'mov'].includes(ext));
                if (!['mp4', 'mov'].includes(ext) || !tipeValid) {
                    pesanErrorMedia(file.name + ': Format video harus MP4 atau MOV.');
                    return;
                }
                if (file.size > MAKS_VIDEO_BYTES) {
                    pesanErrorMedia(file.name + ': Ukuran video maksimal 50 MB.');
                    return;
                }
                let durasi;
                try {
                    durasi = await bacaDurasiVideo(file);
                } catch (error) {
                    pesanErrorMedia(file.name + ': Video tidak dapat dibaca atau rusak.');
                    return;
                }
                if (durasi > MAKS_VIDEO_DETIK) {
                    pesanErrorMedia(file.name + ': Durasi video maksimal 20 detik.');
                    return;
                }
                const calon = {
                    id: ++nextId,
                    jenis: 'video',
                    nama: file.name,
                    file: file,
                    ukuran: file.size,
                    durasi: durasi,
                    previewUrl: null,
                };
                if (fotoItems.length > 0) {
                    pendingChoice = { jenis: 'video', item: calon };
                    tampilkanPilihan('Anda sudah memilih ' + fotoItems.length + ' foto (' + fotoItems.map((item) => item.nama).join(', ') + '). Ganti dengan video "' + file.name + '"? Foto yang dipilih akan dihapus.');
                } else if (videoItem) {
                    pendingChoice = { jenis: 'video', item: calon };
                    tampilkanPilihan('Anda sudah memilih video "' + videoItem.nama + '". Ganti dengan "' + file.name + '"?');
                } else {
                    tambahVideo(calon);
                    pesanStatus('Video siap diunggah.');
                }
            } finally {
                mediaSibuk--;
                perbaruiKunciInput();
            }
        }

        function antrekanMedia(tugas) {
            antreanMedia = antreanMedia.then(tugas, tugas).catch(() => {
                pesanErrorMedia('Lampiran gagal diproses. Coba pilih ulang berkas.');
            });
            return antreanMedia;
        }

        function tampilkanErrorServer(errors) {
            bersihkanError();
            if (errors.nama_pengulas) aturErrorField('nama_pengulas', String(errors.nama_pengulas));
            if (errors.bintang) aturErrorField('bintang', String(errors.bintang));
            if (errors.isi) aturErrorField('isi', String(errors.isi));
            if (errors.media) pesanErrorMedia(String(errors.media));
            if (errors.umum) pesanErrorForm(String(errors.umum));
        }

        async function kirimUlasan() {
            if (sedangKirim) return;
            aturTampilanKirim(true);
            bersihkanError();
            pesanStatus('Mengirim ulasan...');
            try {
                await antreanMedia;
                if (pendingChoice) {
                    aturTampilanKirim(false);
                    pesanErrorMedia('Selesaikan pilihan lampiran: pilih Ganti atau Batalkan.');
                    pesanStatus('');
                    return;
                }
                const data = new FormData();
                const token = form.querySelector('input[name="_token"]');
                const honeypot = form.querySelector('#situs_web');
                if (token) data.append(token.name, token.value);
                data.append('nama_pengulas', namaInput ? namaInput.value : '');
                data.append('bintang', String(bintangTerpilih()));
                data.append('isi', isi ? isi.value : '');
                if (honeypot) data.append(honeypot.name, honeypot.value);
                fotoItems.forEach((item) => {
                    data.append('foto[]', item.uploadFile, item.uploadFile.name);
                });
                if (videoItem) data.append('video', videoItem.file, videoItem.file.name);

                const respons = await fetch(form.action, {
                    method: 'POST',
                    body: data,
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                const tipeKonten = respons.headers.get('content-type') || '';
                let hasil = null;
                if (tipeKonten.includes('application/json')) {
                    try {
                        hasil = await respons.json();
                    } catch (error) {
                        hasil = null;
                    }
                }
                if (respons.ok && hasil && hasil.ok) {
                    const tujuan = typeof hasil.redirect === 'string' && hasil.redirect !== ''
                        ? hasil.redirect
                        : (form.getAttribute('action') || '/ulasan');
                    window.location.assign(tujuan);
                    return;
                }
                if (respons.status === 419) {
                    pesanErrorForm('Sesi formulir kedaluwarsa. Muat ulang halaman lalu kirim ulang ulasan Anda.');
                } else if (respons.status === 413) {
                    pesanErrorForm('Ukuran lampiran terlalu besar untuk dikirim. Kurangi ukuran berkas lalu coba lagi.');
                } else if (hasil && hasil.errors && typeof hasil.errors === 'object') {
                    tampilkanErrorServer(hasil.errors);
                } else {
                    pesanErrorForm('Ulasan belum terkirim. Silakan coba lagi.');
                }
                aturTampilanKirim(false);
                pesanStatus('Pengiriman belum berhasil. Silakan coba lagi.');
            } catch (error) {
                pesanErrorForm('Ulasan belum terkirim. Periksa koneksi internet lalu coba lagi.');
                aturTampilanKirim(false);
                pesanStatus('Pengiriman belum berhasil. Silakan coba lagi.');
            }
        }

        if (isi && counter) {
            const perbarui = () => {
                const panjang = isi.value.length;
                counter.textContent = panjang + '/1000';
                counter.classList.toggle('is-over', panjang > 1000);
            };
            isi.addEventListener('input', () => {
                perbarui();
                aturErrorField('isi', '');
            });
            perbarui();
        }
        if (namaInput) namaInput.addEventListener('input', () => aturErrorField('nama_pengulas', ''));

        ratingInputs.forEach((input) => {
            input.addEventListener('change', () => {
                perbaruiRating();
                aturErrorField('bintang', '');
            });
        });
        perbaruiRating();

        fotoInput.addEventListener('change', () => {
            const files = Array.from(fotoInput.files || []);
            fotoInput.value = '';
            if (!files.length) return;
            antrekanMedia(() => prosesPilihanFoto(files));
        });

        videoInput.addEventListener('change', () => {
            const file = videoInput.files && videoInput.files[0];
            videoInput.value = '';
            if (!file) return;
            antrekanMedia(() => prosesPilihanVideo(file));
        });

        if (choiceConfirm) choiceConfirm.addEventListener('click', konfirmasiPilihan);
        if (choiceCancel) choiceCancel.addEventListener('click', () => batalkanPilihan(true));

        function validasiIsian() {
            aturErrorField('nama_pengulas', '');
            aturErrorField('bintang', '');
            aturErrorField('isi', '');
            let pertama = null;
            if (bintangTerpilih() < 1) {
                aturErrorField('bintang', 'Pilih bintang dulu ya');
                pertama = ratingInputs[0] || null;
            }
            const nama = namaInput ? namaInput.value.trim() : '';
            if (nama === '') {
                aturErrorField('nama_pengulas', 'Nama wajib diisi.');
                if (!pertama) pertama = namaInput;
            } else if (nama.length > 100) {
                aturErrorField('nama_pengulas', 'Nama maksimal 100 karakter.');
                if (!pertama) pertama = namaInput;
            }
            const teksIsi = isi ? isi.value.trim() : '';
            const panjang = Array.from(teksIsi).length;
            if (panjang < 10) {
                aturErrorField('isi', 'Ulasan minimal 10 karakter.');
                if (!pertama) pertama = isi;
            } else if (panjang > 1000) {
                aturErrorField('isi', 'Ulasan maksimal 1000 karakter.');
                if (!pertama) pertama = isi;
            }
            return pertama;
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (sedangKirim) return;
            if (pendingChoice) {
                pesanErrorMedia('Selesaikan pilihan lampiran: pilih Ganti atau Batalkan.');
                if (choiceBox && !choiceBox.hidden) choiceBox.scrollIntoView({ block: 'center' });
                return;
            }
            const salah = validasiIsian();
            if (salah) {
                salah.focus();
                return;
            }
            kirimUlasan();
        });

        perbaruiKunciInput();
    }

    /* ---------------------------------------------------------------- */
    /* Menu navigasi publik di layar kecil                              */
    /* ---------------------------------------------------------------- */

    function initSiteMenu() {
        const toggle = document.querySelector('[data-site-menu-toggle]');
        const panel = document.querySelector('[data-site-menu]');
        if (!toggle || !panel) return;
        const label = toggle.querySelector('[data-site-menu-label]');
        const desktop = window.matchMedia('(min-width: 901px)');

        function atur(terbuka, kembalikanFokus = false) {
            const buka = terbuka && !desktop.matches;
            panel.classList.toggle('is-open', buka);
            toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
            if (label) label.textContent = buka ? 'Tutup' : 'Menu';
            if (!buka && kembalikanFokus) toggle.focus();
        }

        toggle.addEventListener('click', () => atur(toggle.getAttribute('aria-expanded') !== 'true'));
        panel.querySelectorAll('a').forEach((tautan) => {
            tautan.addEventListener('click', () => atur(false));
        });
        document.addEventListener('click', (event) => {
            if (toggle.getAttribute('aria-expanded') !== 'true') return;
            if (panel.contains(event.target) || toggle.contains(event.target)) return;
            atur(false);
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                atur(false, true);
            }
        });
        const saatBerubah = () => {
            if (desktop.matches) atur(false);
        };
        if (desktop.addEventListener) desktop.addEventListener('change', saatBerubah);
        atur(false);
    }

    /* ---------------------------------------------------------------- */
    /* Drawer admin                                                     */
    /* ---------------------------------------------------------------- */

    function initSidebar() {
        const shell = document.querySelector('[data-admin-shell]');
        if (!shell) return;
        const tombolBuka = shell.querySelectorAll('[data-sidebar-open]');
        const tombolTutup = shell.querySelectorAll('[data-sidebar-close]');
        const overlay = shell.querySelector('[data-sidebar-overlay]');
        const sidebar = shell.querySelector('.admin-sidebar');
        const mediaMobile = window.matchMedia('(max-width: 1024px)');

        function atur(terbuka, kembalikanFokus = false) {
            const sebelumnya = shell.classList.contains('is-sidebar-open');
            const mobile = mediaMobile.matches;
            const buka = terbuka && mobile;
            shell.classList.toggle('is-sidebar-open', buka);
            document.body.classList.toggle('is-sidebar-locked', buka);
            tombolBuka.forEach((b) => b.setAttribute('aria-expanded', buka ? 'true' : 'false'));
            if (overlay) overlay.hidden = !buka;
            if (sidebar) {
                // Sidebar off-canvas tetap ada di DOM; inert supaya tidak tertab saat tertutup.
                sidebar.inert = mobile && !buka;
                if (mobile && !buka) {
                    sidebar.setAttribute('aria-hidden', 'true');
                } else {
                    sidebar.removeAttribute('aria-hidden');
                }
            }
            if (buka && sidebar) {
                const tautan = sidebar.querySelector('a, button');
                if (tautan) tautan.focus({ preventScroll: true });
            } else if (kembalikanFokus && sebelumnya && tombolBuka[0]) {
                tombolBuka[0].focus();
            }
        }

        tombolBuka.forEach((b) => b.addEventListener('click', () => atur(true)));
        tombolTutup.forEach((b) => b.addEventListener('click', () => atur(false, true)));
        if (overlay) overlay.addEventListener('click', () => atur(false, true));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && shell.classList.contains('is-sidebar-open')) {
                atur(false, true);
            }
        });
        // Tutup otomatis dan perbarui state inert saat lebar layar melewati breakpoint.
        const media = window.matchMedia('(min-width: 1025px)');
        const saatBerubah = () => atur(false);
        if (media.addEventListener) media.addEventListener('change', saatBerubah);
        atur(false);
    }

    /* ---------------------------------------------------------------- */
    /* Dialog hapus produk                                              */
    /* ---------------------------------------------------------------- */

    function initDeleteDialog() {
        const dialog = document.querySelector('[data-delete-dialog]');
        if (!dialog) return;
        const namaEl = dialog.querySelector('[data-delete-name]');
        const tombolBatal = dialog.querySelector('[data-dialog-cancel]');
        const tombolKonfirmasi = dialog.querySelector('[data-dialog-confirm]');
        let formAktif = null;

        document.querySelectorAll('[data-delete-form]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                formAktif = form;
                if (namaEl) namaEl.textContent = form.dataset.nama || 'Produk ini';
                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                } else if (window.confirm('Hapus produk ' + (form.dataset.nama || '') + '?')) {
                    form.submit();
                }
            });
        });

        if (tombolBatal) {
            tombolBatal.addEventListener('click', () => dialog.close());
        }
        if (tombolKonfirmasi) {
            tombolKonfirmasi.addEventListener('click', () => {
                if (formAktif) {
                    const form = formAktif;
                    dialog.close();
                    formAktif = null;
                    form.submit();
                }
            });
        }
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    }

    /* ---------------------------------------------------------------- */
    /* Pratinjau foto produk admin                                      */
    /* ---------------------------------------------------------------- */

    function initPhotoPreview() {
        const fields = Array.from(document.querySelectorAll('[data-photo-field]'));
        fields.forEach((field) => {
            const input = field.querySelector('[data-photo-input]');
            if (!input) return;
            const img = field.querySelector('[data-photo-preview]');
            const kosong = field.querySelector('[data-photo-empty]');
            const namaEl = field.querySelector('[data-photo-name]');
            let url = null;

            input.addEventListener('change', () => {
                const file = input.files && input.files[0];
                if (url) {
                    URL.revokeObjectURL(url);
                    url = null;
                }
                if (!file) {
                    if (namaEl) namaEl.textContent = '';
                    return;
                }
                if (namaEl) namaEl.textContent = file.name;
                url = URL.createObjectURL(file);
                if (img) {
                    img.src = url;
                    img.hidden = false;
                }
                if (kosong) kosong.hidden = true;
            });
        });
    }

    /* ---------------------------------------------------------------- */
    /* Fokus ke ringkasan kesalahan pada form yang gagal dikirim         */
    /* ---------------------------------------------------------------- */

    function initErrorSummary() {
        const ringkasan = document.querySelector('[data-error-summary]');
        if (!ringkasan) return;
        try {
            ringkasan.focus({ preventScroll: false });
        } catch (error) {
            ringkasan.focus();
        }
    }

    /* ---------------------------------------------------------------- */
    /* Katalog beranda: cari, filter, dan slide 5 produk                */
    /* ---------------------------------------------------------------- */

    function initMenuCatalog() {
        const search = document.querySelector('[data-menu-search]');
        const slidesWrap = document.querySelector('[data-menu-slides]');
        if (!search || !slidesWrap) return;

        const buttons = Array.from(document.querySelectorAll('[data-menu-kategori]'));
        const nav = document.querySelector('[data-menu-nav]');
        const prev = document.querySelector('[data-menu-prev]');
        const next = document.querySelector('[data-menu-next]');
        const status = document.querySelector('[data-menu-status]');
        const count = document.querySelector('[data-menu-count]');
        const empty = document.querySelector('[data-menu-empty]');
        const reset = document.querySelector('[data-menu-reset]');
        const items = Array.from(slidesWrap.querySelectorAll('[data-menu-item]'));
        if (!items.length) return;

        const PER_SLIDE = 5;
        let kategori = 'semua';
        let slide = 0;

        function cocok(item) {
            if (kategori !== 'semua' && item.dataset.kategori !== kategori) return false;
            const kata = search.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
            const teks = item.dataset.cari || '';
            return kata.every((k) => teks.includes(k));
        }

        function perbaruiNavigasi(total) {
            if (nav) nav.hidden = total <= 1;
            if (prev) prev.disabled = slide <= 0;
            if (next) next.disabled = total === 0 || slide >= total - 1;
            if (status) status.textContent = total > 0 ? 'Slide ' + (slide + 1) + ' dari ' + total : '';
        }

        function tampilkanSlide() {
            const slides = Array.from(slidesWrap.querySelectorAll('[data-menu-slide]'));
            slides.forEach((el, i) => {
                el.hidden = i !== slide;
            });
            perbaruiNavigasi(slides.length);
        }

        function terapkan() {
            const hasil = items.filter(cocok);
            const total = Math.ceil(hasil.length / PER_SLIDE);
            slide = total === 0 ? 0 : Math.min(slide, total - 1);

            slidesWrap.textContent = '';
            for (let i = 0; i < total; i++) {
                const div = document.createElement('div');
                div.className = 'menu-slide';
                div.dataset.menuSlide = '';
                div.setAttribute('aria-label', 'Slide ' + (i + 1) + ' dari ' + total);
                const ul = document.createElement('ul');
                ul.className = 'menu-list';
                hasil.slice(i * PER_SLIDE, (i + 1) * PER_SLIDE).forEach((item) => ul.appendChild(item));
                div.appendChild(ul);
                slidesWrap.appendChild(div);
            }

            if (count) count.textContent = 'Menampilkan ' + hasil.length + ' dari ' + items.length + ' produk';
            if (empty) empty.hidden = hasil.length > 0;
            tampilkanSlide();
        }

        function aturTombolKatalog() {
            buttons.forEach((btn) => {
                btn.setAttribute('aria-pressed', btn.dataset.menuKategori === kategori ? 'true' : 'false');
            });
        }

        search.addEventListener('input', () => {
            slide = 0;
            terapkan();
        });
        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                kategori = btn.dataset.menuKategori || 'semua';
                slide = 0;
                aturTombolKatalog();
                terapkan();
            });
        });
        if (prev) {
            prev.addEventListener('click', () => {
                slide = Math.max(0, slide - 1);
                tampilkanSlide();
            });
        }
        if (next) {
            next.addEventListener('click', () => {
                slide += 1;
                tampilkanSlide();
            });
        }
        if (reset) {
            reset.addEventListener('click', () => {
                search.value = '';
                kategori = 'semua';
                slide = 0;
                aturTombolKatalog();
                terapkan();
                search.focus();
            });
        }

        aturTombolKatalog();
        terapkan();
    }

    /* ---------------------------------------------------------------- */
    /* Cadangan gambar hero bila gagal dimuat                           */
    /* ---------------------------------------------------------------- */

    function initHeroFallback() {
        const img = document.querySelector('[data-hero-img]');
        if (!img) return;
        const hero = img.closest('.hero');
        const fallback = document.querySelector('[data-hero-fallback]');
        if (!hero || !fallback) return;
        const tampilkanFallback = () => {
            hero.classList.add('is-fallback');
            fallback.hidden = false;
            img.hidden = true;
        };
        img.addEventListener('error', tampilkanFallback);
        if (img.complete && img.naturalWidth === 0) tampilkanFallback();
    }

    /* ---------------------------------------------------------------- */
    /* Form transaksi admin                                             */
    /* ---------------------------------------------------------------- */

    function initTransactionForm(form) {
        const radios = Array.from(form.querySelectorAll('[data-trx-mode]'));
        const blokPesanan = form.querySelector('[data-trx-pesanan]');
        const blokLangsung = form.querySelector('[data-trx-langsung]');
        const selectPesanan = form.querySelector('[data-trx-pesanan-select]');
        const readout = form.querySelector('[data-trx-order-total]');
        const inputTotal = form.querySelector('[data-trx-total-input]');
        if (!radios.length) return;

        function mode() {
            const dipilih = radios.find((r) => r.checked);
            return dipilih ? dipilih.value : 'pesanan';
        }

        function perbaruiReadout() {
            if (!readout || !selectPesanan) return;
            const opsi = selectPesanan.options[selectPesanan.selectedIndex];
            const total = opsi && opsi.dataset.total ? Number(opsi.dataset.total) : 0;
            readout.textContent = rupiah(total);
        }

        function aturMode() {
            const dariPesanan = mode() === 'pesanan';
            if (blokPesanan) blokPesanan.hidden = !dariPesanan;
            if (blokLangsung) blokLangsung.hidden = dariPesanan;
            if (selectPesanan) selectPesanan.disabled = !dariPesanan;
            if (inputTotal) inputTotal.disabled = dariPesanan;
            perbaruiReadout();
        }

        radios.forEach((r) => r.addEventListener('change', aturMode));
        if (selectPesanan) selectPesanan.addEventListener('change', perbaruiReadout);
        aturMode();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const orderForm = document.querySelector('[data-order-form]');
        if (orderForm) initOrderForm(orderForm);
        const reviewForm = document.querySelector('[data-review-form]');
        if (reviewForm) initReviewForm(reviewForm);
        initSiteMenu();
        initSidebar();
        initDeleteDialog();
        initPhotoPreview();
        initErrorSummary();
        initMenuCatalog();
        initHeroFallback();
        const trxForm = document.querySelector('[data-trx-form]');
        if (trxForm) initTransactionForm(trxForm);
    });
})();
