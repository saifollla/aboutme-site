<?php
/**
 * Language switcher (FR-01, DD-15): same page in another language, no flags.
 * @var bool   $short  show "Қаз | Рус | Eng" (header) instead of full names (footer)
 * @var string $class  extra CSS class
 */
$current = I18n::lang();
?>
<ul class="lang-switch <?= e($class ?? '') ?>" aria-label="<?= te('nav.lang_label') ?>">
  <?php foreach (I18n::SUPPORTED as $code): ?>
    <li><a href="<?= e(I18n::switchUrl($code)) ?>" lang="<?= e($code) ?>" hreflang="<?= e($code) ?>"
           <?php if (!empty($short)): ?>title="<?= te('lang.' . $code) ?>" aria-label="<?= te('lang.' . $code) ?>"<?php endif; ?>
           <?= $code === $current ? 'aria-current="true"' : '' ?>><?= te((!empty($short) ? 'lang.short.' : 'lang.') . $code) ?></a></li>
  <?php endforeach; ?>
</ul>
