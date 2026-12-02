<?php
/**
 * Arrows + dots (+ optional "2 / 5" counter) for a [data-slider]. Behaviour: assets/js/modules/slider.js
 * @var string[] $dotLabels  accessible label for each dot, e.g. "Go to slide 2"
 * @var bool     $counter    show the "n / total" counter (default false)
 */
$total = count($dotLabels);
?>
<div class="slider__controls">
  <button class="slider__arrow" type="button" data-slider-prev aria-label="<?= te('slider.prev') ?>"><?= icon('left') ?></button>
  <div class="slider__dots" data-slider-dots>
    <?php foreach ($dotLabels as $i => $label): ?>
      <button type="button" class="slider__dot" aria-label="<?= e($label) ?>" <?= $i === 0 ? 'aria-current="true"' : '' ?>></button>
    <?php endforeach; ?>
  </div>
  <?php if (!empty($counter)): ?>
    <span class="slider__counter" data-slider-counter aria-live="polite">1 / <?= $total ?></span>
  <?php endif; ?>
  <button class="slider__arrow" type="button" data-slider-next aria-label="<?= te('slider.next') ?>"><?= icon('right') ?></button>
</div>
