<?php
/**
 * Top-artists carousel (FR-03). Player loads only after Play (AC-04).
 * @var array $artists  from includes/content.php
 */
$total = count($artists);
$dotLabels = [];
foreach ($artists as $i => $a) {
    $dotLabels[] = t('slider.goto', ['n' => $i + 1]) . ' — ' . $a['name'];
}
?>
<section id="music" class="section section--white reveal no-print">
  <div class="container">
    <?= render('components/section_title', ['icon' => 'music', 'text' => t('music.title')]) ?>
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
</section>
