<section class="message-page">
    <div class="container message-page__inner">
        <p class="message-code"><?= e($kode) ?></p>
        <h1><?= e($judul) ?></h1>
        <p><?= e($pesan) ?></p>
        <a class="btn btn--primary" href="<?= url($tombolUrl) ?>"><?= e($tombolTeks) ?></a>
    </div>
</section>
