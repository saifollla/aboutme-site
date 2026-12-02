<?php
/**
 * Fun facts & plans as flip cards (DD-10). Hidden in the printed CV unless config print_fun_facts = true.
 * @var array $facts  from includes/content.php
 */
?>
<section id="facts" class="section section--white reveal<?= config('print_fun_facts') ? '' : ' no-print' ?>">
  <div class="container">
    <?= render('components/section_title', ['icon' => 'sparkle', 'text' => t('facts.title')]) ?>
    <p class="section__subtitle"><?= te('facts.hint') ?></p>
    <ul class="facts">
      <?php foreach ($facts as $f): ?>
        <?= render('components/flip_card', ['icon' => $f['icon'], 'front' => t('facts.' . $f['n'] . '.front'), 'back' => t('facts.' . $f['n'] . '.back')]) ?>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
