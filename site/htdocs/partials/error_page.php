<?php
/** Expects $errorTitle and $errorText (translation keys). */
$pageTitle = t($errorTitle) . ' · ' . owner_name();
$bodyClass = 'page-simple';
$noIndex = true;
require APP_ROOT . '/partials/header.php';
?>
<main id="main" class="simple-main">
  <section class="card card--center">
    <?= icon('paw', 'icon icon--xl') ?>
    <h1><?= te($errorTitle) ?></h1>
    <?php if ($errorText !== ''): ?><p><?= te($errorText) ?></p><?php endif; ?>
    <a class="btn btn--primary" href="<?= e(url('/')) ?>"><?= te('error.back') ?></a>
  </section>
</main>
<?php require APP_ROOT . '/partials/footer.php'; ?>
