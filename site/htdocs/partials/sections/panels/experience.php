<?php
/**
 * Experience tab: work timeline and education timeline (+ graduation countdown, DD-25).
 * Both lists run newest first: expected/current at the top, earlier below.
 * @var array     $work       from includes/content.php
 * @var Countdown $countdown
 */
$education = [
    ['state' => 'future', 'years' => t('edu.grad.years'), 'name' => t('edu.grad.name'), 'desc' => t('edu.grad.desc'),
     'icon' => 'cap', 'extra' => render('components/countdown', ['countdown' => $countdown])],
    ['state' => 'current', 'years' => t('edu.kbtu.years'), 'name' => t('edu.kbtu.name'), 'desc' => t('edu.kbtu.desc'),
     'logo' => ['src' => 'assets/img/logos/kbtu.webp', 'width' => 56, 'height' => 56, 'alt' => t('edu.kbtu.logo_alt')]],
    ['state' => 'done', 'years' => t('edu.nis.years'), 'name' => t('edu.nis.name'), 'desc' => t('edu.nis.desc'),
     'logo' => ['src' => 'assets/img/logos/nis.webp', 'width' => 110, 'height' => 49, 'alt' => t('edu.nis.logo_alt'), 'wide' => true]],
];
$jobs = [];
foreach ($work as $w) {
    $jobs[] = [
        'state' => $w['state'], 'icon' => $w['icon'],
        'years' => t('work.' . $w['key'] . '.years'), 'name' => t('work.' . $w['key'] . '.name'), 'desc' => t('work.' . $w['key'] . '.desc'),
        'extra' => !empty($w['tags']) ? render('components/chips', ['items' => array_map(static fn ($tag) => t('tag.' . $tag), $w['tags'])]) : '',
    ];
}
$timeline = static function (array $items, string $title, string $icon): string {
    $out = '<div class="experience__col"><h3 class="experience__title">' . icon($icon, 'icon icon--accent') . ' ' . e($title) . '</h3>'
         . '<div class="timeline" data-timeline><div class="timeline__line" aria-hidden="true"><span class="timeline__fill" data-timeline-fill></span>'
         . '<span class="timeline__paw" data-timeline-paw>' . icon('paw') . '</span></div><ol class="timeline__list">';
    foreach ($items as $item) {
        $out .= render('components/timeline_item', $item);
    }
    return $out . '</ol></div></div>';
};
?>
<h3 class="tabs__heading"><?= te('nav.experience') ?></h3>
<div class="experience">
  <?= $timeline($jobs, t('exp.work'), 'phone') ?>
  <?= $timeline($education, t('exp.education'), 'cap') ?>
</div>
