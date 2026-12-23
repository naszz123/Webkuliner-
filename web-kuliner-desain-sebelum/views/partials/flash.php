<?php
/** @var array{type: string, message: string} $flash */
$tipe = in_array($flash['type'], ['success', 'error', 'info'], true) ? $flash['type'] : 'info';
$ikon = match ($tipe) {
    'success' => 'check',
    'error' => 'alert',
    default => 'info',
};
$role = $tipe === 'error' ? 'alert' : 'status';
?>
<div class="alert alert--<?= e($tipe) ?>" role="<?= $role ?>">
    <?= icon($ikon, 'alert__icon') ?>
    <p><?= e($flash['message']) ?></p>
</div>
