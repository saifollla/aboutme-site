<?php
declare(strict_types=1);

/**
 * Public one-page site (FR-02). This file only gathers data; each section is its own template
 * in partials/sections/, built from reusable pieces in partials/components/.
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/illustrations.php';
require __DIR__ . '/includes/Countdown.php';

$content = require __DIR__ . '/includes/content.php';
$name = owner_name();
$optionalPhoto = static fn (string $path): ?string => is_file(__DIR__ . '/' . $path) ? $path : null;

$pageTitle = t('meta.title', ['name' => $name]);
$isHome = true;
$bodyClass = 'page-home';
$pageStyles = ['components/slider', 'components/hero', 'components/artist-card', 'components/timeline', 'components/flip-card', 'pages/home'];

require __DIR__ . '/partials/header.php';
?>
<main id="main">
  <?= render('sections/hero', [
      'name' => $name,
      'mePhoto' => $optionalPhoto($content['photos']['me']),
      'catPhoto' => $optionalPhoto($content['photos']['teaser']),
  ]) ?>
  <?= render('sections/about', ['artistNames' => implode(', ', array_column($content['artists'], 'name'))]) ?>
  <?= render('sections/education', ['countdown' => Countdown::fromConfig()]) ?>
  <?= render('sections/music', ['artists' => $content['artists']]) ?>
  <?= render('sections/snoopie', ['catPhoto' => $optionalPhoto($content['photos']['teaser'])]) ?>
  <?= render('sections/facts', ['facts' => $content['facts']]) ?>
  <?= render('sections/contact', [
      'errors' => flash('contact_errors') ?? [],
      'old' => flash('contact_old') ?? [],
      'sent' => (bool) flash('contact_sent'),
      'fail' => flash('contact_fail'),
  ]) ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
