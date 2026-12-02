<?php
/**
 * Public Snoopie teaser → private gallery (FR-06). Only ONE optional public photo here.
 * @var string|null $catPhoto
 */
?>
<section id="snoopie" class="section section--mist reveal no-print">
  <div class="container snoopie">
    <div class="snoopie__media">
      <?php if ($catPhoto): ?>
        <img src="<?= e(asset($catPhoto)) ?>" width="420" height="420" loading="lazy" alt="<?= te('snoopie.img_alt') ?>">
      <?php else: ?>
        <?= cat_svg() ?>
      <?php endif; ?>
    </div>
    <div class="snoopie__body">
      <?= render('components/section_title', ['icon' => 'paw', 'text' => t('snoopie.title')]) ?>
      <p><?= te('snoopie.text') ?></p>
      <a class="btn btn--primary" href="<?= e(url('/gallery.php')) ?>"><?= icon('lock') ?> <?= te('snoopie.btn') ?></a>
    </div>
  </div>
</section>
