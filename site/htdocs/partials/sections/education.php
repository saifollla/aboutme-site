<?php
/**
 * Education timeline with walking paw (DD-24a) and graduation countdown (DD-25).
 * @var Countdown $countdown
 */
$items = [
    ['state' => 'done', 'years' => t('edu.nis.years'), 'name' => t('edu.nis.name'), 'desc' => t('edu.nis.desc'),
     'logo' => ['src' => 'assets/img/logos/nis.webp', 'width' => 110, 'height' => 49, 'alt' => t('edu.nis.logo_alt'), 'wide' => true]],
    ['state' => 'current', 'years' => t('edu.kbtu.years'), 'name' => t('edu.kbtu.name'), 'desc' => t('edu.kbtu.desc'),
     'logo' => ['src' => 'assets/img/logos/kbtu.webp', 'width' => 56, 'height' => 56, 'alt' => t('edu.kbtu.logo_alt')]],
    ['state' => 'future', 'years' => t('edu.grad.years'), 'name' => t('edu.grad.name'), 'desc' => t('edu.grad.desc'),
     'icon' => 'cap', 'extra' => render('components/countdown', ['countdown' => $countdown])],
];
?>
<section id="education" class="section section--mist reveal">
  <div class="container">
    <?= render('components/section_title', ['icon' => 'cap', 'text' => t('edu.title')]) ?>
    <div class="timeline" data-timeline>
      <div class="timeline__line" aria-hidden="true">
        <span class="timeline__fill" data-timeline-fill></span>
        <span class="timeline__paw" data-timeline-paw><?= icon('paw') ?></span>
      </div>
      <ol class="timeline__list">
        <?php foreach ($items as $item): ?><?= render('components/timeline_item', $item) ?><?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
