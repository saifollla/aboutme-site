<?php
/**
 * Notebook-page hero (DD-29): polaroid photo, big name, handwritten tagline,
 * interactive stickers on both sides that open the matching tab.
 * @var string      $name
 * @var string|null $mePhoto
 * @var string|null $catPhoto
 * @var array       $stickers  ['left' => [...], 'right' => [...]] from includes/content.php
 */
$renderStickers = static function (array $list) use ($catPhoto): string {
    $html = '';
    foreach ($list as $s) {
        $html .= render('components/sticker', $s + ['photo' => $catPhoto]);
    }
    return $html;
};
?>
<section class="hero no-print" aria-labelledby="hero-name" data-hero>
  <div class="container hero__grid">
    <div class="hero__center">
      <?php if ($mePhoto): ?>
        <?= render('components/polaroid', [
            'src' => $mePhoto, 'width' => 640, 'height' => 751, 'eager' => true,
            'alt' => t('hero.avatar_alt', ['name' => $name]), 'caption' => t('hero.polaroid_caption'),
        ]) ?>
      <?php else: ?>
        <div class="hero__avatar"><?= avatar_svg($name) ?></div>
      <?php endif; ?>
      <p class="hero__greetings" aria-hidden="true"><span>Сәлем!</span><span>Привет!</span><span>Hi!</span></p>
      <h1 class="hero__name" id="hero-name">
        <span class="hero__hello"><?= te('hero.hello') ?></span>
        <span class="hero__title"><?= e($name) ?><?= icon('heart', 'icon hero__heart') ?></span>
      </h1>
      <?= doodle_svg('swoosh') ?>
      <p class="hero__tagline"><?= te('hero.tagline') ?></p>
      <p class="hero__actions">
        <a class="btn btn--primary" href="#experience"><?= icon('sparkle') ?> <?= te('hero.btn_more') ?></a>
        <a class="btn btn--outline" href="#contact"><?= icon('mail') ?> <?= te('hero.btn_contact') ?></a>
      </p>
    </div>

    <ul class="hero__stickers hero__stickers--left" aria-label="<?= te('hero.stickers') ?>">
      <?= $renderStickers($stickers['left']) ?>
      <li class="hero__doodle" aria-hidden="true"><?= doodle_svg('initials') ?></li>
    </ul>
    <ul class="hero__stickers hero__stickers--right" aria-label="<?= te('hero.stickers') ?>">
      <li class="hero__doodle hero__doodle--sparkles" aria-hidden="true"><?= doodle_svg('sparkles') ?></li>
      <?= $renderStickers($stickers['right']) ?>
    </ul>
  </div>
</section>
