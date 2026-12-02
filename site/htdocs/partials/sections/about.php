<?php
/**
 * About me + print button (DD-26). The interests line is only visible in the printed CV.
 * @var string $artistNames  "Eminem, The Beatles, …"
 */
?>
<section id="about" class="section section--white reveal">
  <div class="container narrow about">
    <?= render('components/section_title', ['icon' => 'heart', 'text' => t('about.title')]) ?>
    <p class="about__text"><?= te('about.text') ?></p>
    <p class="print-only"><strong><?= te('print.interests') ?>:</strong> <?= te('print.interests_text', ['artists' => $artistNames]) ?></p>
    <button type="button" class="btn btn--outline btn--sm no-print" data-print><?= icon('print') ?> <?= te('about.print') ?></button>
  </div>
</section>
