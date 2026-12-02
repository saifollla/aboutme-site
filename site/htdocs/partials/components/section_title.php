<?php
/**
 * Section heading with a pink icon.
 * @var string $text   translated heading text
 * @var string $icon   icon id from partials/icons.php
 * @var string $tag    'h1' | 'h2' (default h2)
 */
$tag = ($tag ?? 'h2') === 'h1' ? 'h1' : 'h2';
?>
<<?= $tag ?> class="section__title"><?= icon($icon, 'icon icon--accent') ?> <?= e($text) ?></<?= $tag ?>>
