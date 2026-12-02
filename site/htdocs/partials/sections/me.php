<?php
/**
 * "A little more about me": tabs Experience · Achievements · Interests (DD-29).
 * @var array     $content    includes/content.php
 * @var Countdown $countdown
 * @var string|null $catPhoto
 */
$tabs = [
    ['id' => 'experience', 'icon' => 'cap', 'label' => t('nav.experience'),
     'html' => render('sections/panels/experience', ['work' => $content['work'], 'countdown' => $countdown])],
    ['id' => 'achievements', 'icon' => 'sparkle', 'label' => t('nav.achievements'),
     'html' => render('sections/panels/achievements', ['achievements' => $content['achievements']])],
    ['id' => 'interests', 'icon' => 'paw', 'label' => t('nav.interests'), 'class' => 'no-print',
     'html' => render('sections/panels/interests', ['artists' => $content['artists'], 'cooking' => $content['cooking'], 'catPhoto' => $catPhoto])],
];
?>
<section id="me" class="section section--tabs reveal">
  <div class="container">
    <h2 class="section__title section__title--script"><?= icon('sparkle', 'icon icon--accent') ?> <?= te('tabs.title') ?></h2>
    <?= render('components/tabs', ['label' => t('tabs.label'), 'tabs' => $tabs]) ?>
  </div>
</section>
