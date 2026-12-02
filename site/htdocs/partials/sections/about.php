<?php
/**
 * About me as a taped index card + print button (DD-26). The interests line shows only in the printed CV.
 * @var string $artistNames
 */
?>
<section id="about" class="section reveal">
  <div class="container narrow">
    <article class="index-card">
      <span class="tape tape--left" aria-hidden="true"></span>
      <?= render('components/section_title', ['icon' => 'heart', 'text' => t('about.title')]) ?>
      <p class="about__text"><?= te('about.text') ?></p>
      <p class="print-only"><strong><?= te('print.interests') ?>:</strong> <?= te('print.interests_text', ['artists' => $artistNames]) ?></p>
      <button type="button" class="btn btn--outline btn--sm no-print" data-print><?= icon('print') ?> <?= te('about.print') ?></button>
    </article>
  </div>
</section>
