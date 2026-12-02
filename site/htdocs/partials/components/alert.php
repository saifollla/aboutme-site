<?php
/**
 * Message box.
 * @var string $type   'success' | 'error' | 'info'
 * @var string $text   already translated text
 * @var bool   $focus  move keyboard focus here after page load (used after form redirects)
 * @var string $id     optional id (to link from aria-describedby)
 */
$role = $type === 'error' ? 'alert' : 'status';
?>
<div class="alert alert--<?= e($type) ?>" role="<?= $role ?>"<?= attrs(['id' => $id ?? null, 'tabindex' => !empty($focus) ? '-1' : null, 'data-focus' => !empty($focus)]) ?>>
  <?= $type === 'success' ? icon('heart') . ' ' : '' ?><?= e($text) ?>
</div>
