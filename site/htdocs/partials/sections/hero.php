<?php
/**
 * Hero slider: 3 slides — me, Snoopie, music (DD-23). Manual only, no autoplay.
 * @var string      $name      owner's first name
 * @var string|null $mePhoto   optional public photo path
 * @var string|null $catPhoto  optional public teaser path
 */
$slides = [
    [
        'media' => $mePhoto
            ? '<img class="hero-slide__photo" src="' . e(asset($mePhoto)) . '" width="320" height="320" alt="' . te('hero.avatar_alt', ['name' => $name]) . '">'
            : avatar_svg($name),
        'title' => t('hero.s1.title', ['name' => $name]), 'icon' => 'sparkle', 'text' => t('hero.s1.text'),
        'actions' => '<a class="btn btn--primary" href="#music">' . icon('music') . ' ' . te('hero.s1.btn_music') . '</a>'
                   . '<a class="btn btn--outline" href="#contact">' . icon('mail') . ' ' . te('hero.s1.btn_contact') . '</a>',
    ],
    [
        'media' => $catPhoto
            ? '<img class="hero-slide__photo" src="' . e(asset($catPhoto)) . '" width="320" height="320" loading="lazy" alt="' . te('snoopie.img_alt') . '">'
            : cat_svg(),
        'title' => t('hero.s2.title'), 'icon' => 'paw', 'text' => t('hero.s2.text'),
        'actions' => '<a class="btn btn--primary" href="' . e(url('/gallery.php')) . '">' . icon('lock') . ' ' . te('hero.s2.btn') . '</a>',
    ],
    [
        'media' => vinyl_svg('#C2185B', 'heart'), 'vinyl' => true,
        'title' => t('hero.s3.title'), 'icon' => 'music', 'text' => t('hero.s3.text'),
        'actions' => '<a class="btn btn--primary" href="#music">' . icon('play') . ' ' . te('hero.s3.btn') . '</a>',
    ],
];
$total = count($slides);
?>
<section class="hero no-print" aria-label="<?= te('hero.region') ?>" data-hero>
  <div class="hero__decor" aria-hidden="true">
    <?= icon('heart', 'icon float float--1') ?><?= icon('paw', 'icon float float--2') ?>
    <?= icon('sparkle', 'icon float float--3') ?><?= icon('heart', 'icon float float--4') ?>
    <?= icon('sparkle', 'icon float float--5') ?><?= icon('paw', 'icon float float--6') ?>
    <?= icon('heart', 'icon float float--7') ?>
  </div>
  <div class="container">
    <p class="hero__greetings" aria-hidden="true"><span>Сәлем!</span><span>Привет!</span><span>Hi!</span></p>
    <div class="slider slider--hero" data-slider>
      <ul class="slider__track" tabindex="0" aria-label="<?= te('hero.region') ?>" data-slider-track>
        <?php foreach ($slides as $i => $s): ?>
          <?= render('components/hero_slide', $s + ['n' => $i + 1, 'total' => $total]) ?>
        <?php endforeach; ?>
      </ul>
      <?= render('components/slider_controls', ['dotLabels' => array_map(static fn ($i) => t('slider.goto', ['n' => $i]), range(1, $total))]) ?>
    </div>
  </div>
</section>
