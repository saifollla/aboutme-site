<?php
/**
 * Interactive sticker (DD-29): wiggles on hover, pops on click and opens its tab.
 * Behaviour: assets/js/modules/stickers.js (parallax + pop) and tabs.js (opening the tab).
 * @var string $id      sticker id (artwork in includes/stickers.php, or 'snoopie' = photo)
 * @var string $target  id of the tab panel it opens: experience | achievements | interests
 * @var string|null $photo  public photo path (only for the 'snoopie' sticker)
 */
?>
<li class="sticker-slot sticker-slot--<?= e($id) ?>">
  <a class="sticker sticker--<?= e($id) ?>" href="#<?= e($target) ?>" data-sticker
     aria-label="<?= te('sticker.' . $id) ?>" data-tip="<?= te('nav.' . $target) ?> →">
    <?php if ($id === 'snoopie'): ?>
      <span class="sticker__photo">
        <?php if (!empty($photo)): ?>
          <img src="<?= e(asset($photo)) ?>" width="160" height="160" alt="" loading="lazy" decoding="async">
        <?php else: ?>
          <?= cat_svg() ?>
        <?php endif; ?>
      </span>
      <span class="sticker__label" aria-hidden="true">Snoopie</span>
    <?php else: ?>
      <?= sticker_svg($id) ?>
    <?php endif; ?>
  </a>
</li>
