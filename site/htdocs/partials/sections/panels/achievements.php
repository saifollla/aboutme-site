<?php
/**
 * Achievements tab: flip cards with sticker artwork; the back shows a proof photo + explanation (DD-10, DD-29, DD-30).
 * @var array $achievements  from includes/content.php
 */
?>
<h3 class="tabs__heading"><?= te('nav.achievements') ?></h3>
<p class="section__subtitle"><?= te('ach.hint') ?></p>
<ul class="facts facts--achievements">
  <?php foreach ($achievements as $a): ?>
    <?= render('components/flip_card', [
        'art' => sticker_svg($a['sticker']),
        'front' => t('ach.' . $a['key'] . '.front'),
        'back' => t('ach.' . $a['key'] . '.back'),
        'tag' => !empty($a['fun']) ? t('ach.fun') : null,
        'photo' => $a['photo'] ?? null,
        'photoAlt' => t('ach.' . $a['key'] . '.img_alt'),
    ]) ?>
  <?php endforeach; ?>
</ul>
