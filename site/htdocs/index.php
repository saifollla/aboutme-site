<?php
declare(strict_types=1);

/**
 * Public one-page site (FR-02), notebook-style design (DD-29).
 * This file only gathers data; sections live in partials/sections/, built from partials/components/.
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/illustrations.php';
require __DIR__ . '/includes/stickers.php';
require __DIR__ . '/includes/Countdown.php';

$content = require __DIR__ . '/includes/content.php';
$name = owner_name();
$optionalPhoto = static fn (string $path): ?string => is_file(__DIR__ . '/' . $path) ? $path : null;
$catPhoto = $optionalPhoto($content['photos']['teaser']);

$pageTitle = t('meta.title', ['name' => $name]);
$isHome = true;
$bodyClass = 'page-home paper';
$pageStyles = [
    'components/sticker', 'components/polaroid', 'components/hero', 'components/tabs', 'components/timeline',
    'components/flip-card', 'components/slider', 'components/artist-card', 'components/paper-note', 'pages/home',
];

require __DIR__ . '/partials/header.php';
?>
<main id="main">
  <?= render('sections/hero', [
      'name' => $name,
      'mePhoto' => $optionalPhoto($content['photos']['me']),
      'catPhoto' => $catPhoto,
      'stickers' => $content['stickers'],
  ]) ?>
  <?= render('sections/about', ['artistNames' => implode(', ', array_column($content['artists'], 'name'))]) ?>
  <?= render('sections/me', ['content' => $content, 'countdown' => Countdown::fromConfig(), 'catPhoto' => $catPhoto]) ?>
  <?= render('sections/contact', [
      'errors' => flash('contact_errors') ?? [],
      'old' => flash('contact_old') ?? [],
      'sent' => (bool) flash('contact_sent'),
      'fail' => flash('contact_fail'),
  ]) ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
