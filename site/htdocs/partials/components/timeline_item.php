<?php
/**
 * One step of the education timeline.
 * @var string      $state  'done' | 'current' | 'future'
 * @var string      $years  translated years
 * @var string      $name   translated name
 * @var string      $desc   translated description
 * @var array|null  $logo   ['src','width','height','alt','wide'=>bool] or null
 * @var string|null $icon   icon id shown when there is no logo
 * @var string      $extra  extra HTML inside the card (e.g. the countdown)
 */
?>
<li class="timeline__item is-<?= e($state) ?>">
  <span class="timeline__dot" aria-hidden="true"></span>
  <div class="timeline__card<?= !empty($extra) ? ' timeline__card--grad' : '' ?>">
    <?php if (!empty($logo)): ?>
      <img class="timeline__logo<?= !empty($logo['wide']) ? ' timeline__logo--wide' : '' ?>" src="<?= e(asset($logo['src'])) ?>"
           width="<?= (int) $logo['width'] ?>" height="<?= (int) $logo['height'] ?>" loading="lazy" alt="<?= e($logo['alt']) ?>">
    <?php elseif (!empty($icon)): ?>
      <span class="timeline__grad-icon"><?= icon($icon) ?></span>
    <?php endif; ?>
    <p class="timeline__years"><?= e($years) ?></p>
    <h3 class="timeline__name"><?= e($name) ?></h3>
    <p class="timeline__desc"><?= e($desc) ?></p>
    <?= $extra ?? '' ?>
  </div>
</li>
