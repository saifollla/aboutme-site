<?php
/**
 * Polaroid photo with washi tape; straightens and lifts on hover (DD-29).
 * @var string $src      image path (assets/…)
 * @var string $alt      translated alt text
 * @var string $caption  translated handwritten caption
 * @var int    $width
 * @var int    $height
 * @var string $class    extra CSS class (e.g. 'polaroid--small')
 * @var bool   $eager    load immediately (the hero photo is the main content, LCP)
 */
?>
<figure class="polaroid <?= e($class ?? '') ?>">
  <span class="tape" aria-hidden="true"></span>
  <img src="<?= e(asset($src)) ?>" width="<?= (int) $width ?>" height="<?= (int) $height ?>" alt="<?= e($alt) ?>"
       <?= !empty($eager) ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
  <figcaption><?= e($caption) ?></figcaption>
</figure>
