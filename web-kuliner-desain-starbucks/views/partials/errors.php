<?php
$errorFields = $errorFields ?? [];
$errorTitleId = 'ringkasan-kesalahan';
?>
<?php if (!empty($errors)): ?>
    <div class="alert alert--error alert--summary" tabindex="-1" aria-labelledby="<?= $errorTitleId ?>" data-error-summary>
        <?= icon('alert', 'alert__icon') ?>
        <div>
            <p class="alert__title" id="<?= $errorTitleId ?>">Periksa kembali isian berikut:</p>
            <ul class="alert__list">
                <?php foreach ($errors as $kunci => $pesan): ?>
                    <li>
                        <?php if (isset($errorFields[$kunci]) && $errorFields[$kunci] !== ''): ?>
                            <a href="#<?= e($errorFields[$kunci]) ?>"><?= e($pesan) ?></a>
                        <?php else: ?>
                            <?= e($pesan) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
