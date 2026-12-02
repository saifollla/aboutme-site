<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$pageTitle = t('privacy.title') . ' · ' . owner_name();
$bodyClass = 'page-simple';
require __DIR__ . '/partials/header.php';

$sections = [
    'stored'    => ['privacy.stored.accounts', 'privacy.stored.messages', 'privacy.stored.attempts'],
    'cookies'   => ['privacy.cookies.session', 'privacy.cookies.lang', 'privacy.cookies.paw', 'privacy.cookies.none'],
    'third'     => ['privacy.third.spotify', 'privacy.third.host'],
    'retention' => ['privacy.retention.text'],
    'rights'    => ['privacy.rights.text'],
];
?>
<main id="main" class="simple-main">
  <article class="card prose">
    <h1><?= icon('lock', 'icon icon--accent') ?> <?= te('privacy.title') ?></h1>
    <p class="muted"><?= te('privacy.updated', ['date' => '2026-12-02']) ?></p>
    <p><?= te('privacy.intro') ?></p>
    <?php foreach ($sections as $key => $items): ?>
      <h2><?= te('privacy.' . $key . '.title') ?></h2>
      <ul>
        <?php foreach ($items as $item): ?><li><?= te($item) ?></li><?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
    <p><a class="btn btn--outline" href="<?= e(url('/') . '#contact') ?>"><?= icon('mail') ?> <?= te('nav.contact') ?></a></p>
  </article>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
