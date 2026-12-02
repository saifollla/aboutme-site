<?php
declare(strict_types=1);

/** Private gallery "Snoopie's corner" (FR-06, US-03, US-04). */
require __DIR__ . '/includes/bootstrap.php';
no_store();

if (!Db::ready()) {
    abort(503, 'error.db.title', 'error.db.text');
}
$user = Auth::requireLogin('gallery');

$lang = I18n::lang();
$photos = Db::all('SELECT id, width, height, caption_' . $lang . ' AS caption, alt_' . $lang . ' AS alt FROM photos ORDER BY sort_order, id DESC');

$pageTitle = t('gallery.title') . ' · ' . owner_name();
$bodyClass = 'page-gallery';
$pageStyles = ['components/gallery'];
$noIndex = true;
require __DIR__ . '/partials/header.php';
?>
<main id="main" class="simple-main simple-main--wide">
  <section class="gallery">
    <?= render('components/section_title', ['icon' => 'paw', 'text' => t('gallery.title'), 'tag' => 'h1']) ?>
    <p class="gallery__hello"><?= te('gallery.hello', ['user' => $user['username']]) ?> <?= te('gallery.intro') ?></p>

    <?php if (!$photos): ?>
      <div class="card card--center">
        <?= icon('paw', 'icon icon--xl') ?>
        <p><?= te('gallery.empty') ?></p>
      </div>
    <?php else: ?>
      <ul class="gallery__grid" data-gallery>
        <?php foreach ($photos as $i => $p): ?>
          <li class="gallery__item">
            <a href="/photo.php?id=<?= (int) $p['id'] ?>" class="gallery__link" data-lightbox-index="<?= $i ?>"
               data-caption="<?= e($p['caption']) ?>" aria-label="<?= te('gallery.open', ['n' => $i + 1]) ?>">
              <img src="/photo.php?id=<?= (int) $p['id'] ?>&amp;size=thumb" alt="<?= e($p['alt']) ?>"
                   width="<?= (int) min(600, $p['width']) ?>" height="<?= (int) round(min(600, $p['width']) * $p['height'] / max(1, $p['width'])) ?>"
                   loading="<?= $i < 4 ? 'eager' : 'lazy' ?>" decoding="async">
            </a>
            <?php if ($p['caption'] !== ''): ?><p class="gallery__caption"><?= e($p['caption']) ?></p><?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <?= render('components/lightbox') ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
