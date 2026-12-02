<?php
/**
 * Interests tab: my cat Snoopie (public teaser → private gallery), cooking (DD-30) and music (FR-03 carousel).
 * @var array       $artists
 * @var array       $cooking  [['key','src'], …] from includes/content.php
 * @var string|null $catPhoto
 */
$total = count($artists);
$dotLabels = [];
foreach ($artists as $i => $a) {
    $dotLabels[] = t('slider.goto', ['n' => $i + 1]) . ' — ' . $a['name'];
}
?>
<h3 class="tabs__heading"><?= te('nav.interests') ?></h3>
<div class="interest interest--cat" id="snoopie">
  <div class="interest__media">
    <?php if ($catPhoto): ?>
      <?= render('components/polaroid', ['src' => $catPhoto, 'width' => 640, 'height' => 640, 'class' => 'polaroid--small polaroid--right',
          'alt' => t('snoopie.img_alt'), 'caption' => 'Snoopie ♥']) ?>
    <?php else: ?>
      <?= cat_svg() ?>
    <?php endif; ?>
  </div>
  <div class="interest__body">
    <h4 class="interest__title"><?= icon('paw', 'icon icon--accent') ?> <?= te('snoopie.title') ?></h4>
    <p><?= te('snoopie.text') ?></p>
    <a class="btn btn--primary" href="<?= e(url('/gallery.php')) ?>"><?= icon('lock') ?> <?= te('snoopie.btn') ?></a>
  </div>
</div>

<div class="interest interest--cooking" id="cooking">
  <h4 class="interest__title"><?= icon('pot', 'icon icon--accent') ?> <?= te('cooking.title') ?></h4>
  <p class="section__subtitle"><?= te('cooking.text') ?></p>
  <ul class="cooking">
    <?php foreach ($cooking as $dish): ?>
      <li><?= render('components/polaroid', ['src' => $dish['src'], 'width' => 640, 'height' => 640, 'class' => 'polaroid--small polaroid--mini',
          'alt' => t('cooking.' . $dish['key'] . '.alt'), 'caption' => t('cooking.' . $dish['key'] . '.caption')]) ?></li>
    <?php endforeach; ?>
  </ul>
</div>

<div class="interest interest--music" id="music">
  <h4 class="interest__title"><?= icon('music', 'icon icon--accent') ?> <?= te('music.title') ?></h4>
  <p class="section__subtitle"><?= te('music.subtitle') ?></p>
  <div class="slider slider--cards" data-slider data-music>
    <ul class="slider__track" tabindex="0" aria-label="<?= te('music.region') ?>" data-slider-track>
      <?php foreach ($artists as $i => $artist): ?>
        <?= render('components/artist_card', ['artist' => $artist, 'n' => $i + 1, 'total' => $total]) ?>
      <?php endforeach; ?>
    </ul>
    <?= render('components/slider_controls', ['dotLabels' => $dotLabels, 'counter' => true]) ?>
  </div>
  <p class="section__note"><?= icon('lock') ?> <?= te('music.note') ?></p>
</div>
