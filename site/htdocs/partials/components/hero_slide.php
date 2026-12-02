<?php
/**
 * One hero slide (DD-23).
 * @var int    $n        1-based slide number
 * @var int    $total    number of slides
 * @var string $media    HTML for the picture (photo or illustration)
 * @var bool   $vinyl    picture is the spinning record
 * @var string $title    translated title
 * @var string $icon     icon after the title
 * @var string $text     translated text
 * @var string $actions  HTML for the buttons
 */
$tag = $n === 1 ? 'h1' : 'h2'; // exactly one h1 per page
?>
<li class="slide hero-slide hero-slide--<?= (int) $n ?>" aria-roledescription="slide" aria-label="<?= te('slider.slide', ['n' => $n, 'total' => $total]) ?>">
  <div class="hero-slide__media<?= !empty($vinyl) ? ' hero-slide__media--vinyl' : '' ?>"><?= $media ?></div>
  <div class="hero-slide__body">
    <<?= $tag ?> class="hero-slide__title"><?= e($title) ?> <?= icon($icon, 'icon icon--accent') ?></<?= $tag ?>>
    <p class="hero-slide__text"><?= e($text) ?></p>
    <p class="hero-slide__actions"><?= $actions ?></p>
  </div>
</li>
