<?php
/**
 * Shared page header.
 * Expects: $pageTitle (string), optional $bodyClass (string), $isHome (bool),
 * $pageStyles (extra CSS components for this page, e.g. ['components/gallery']), $noIndex (bool).
 */
$isHome = $isHome ?? false;
$bodyClass = $bodyClass ?? '';
$lang = I18n::lang();
$currentUser = Auth::userSafe();
$sectionHref = static function (string $id) use ($isHome): string {
    return $isHome ? '#' . $id : url('/') . '#' . $id;
};
?><!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= te('meta.description', ['name' => owner_name()]) ?>">
  <meta name="theme-color" content="#FFFFFF">
  <meta name="color-scheme" content="light">
  <?php if (!empty($noIndex)): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
  <?php foreach (I18n::SUPPORTED as $code): ?>
  <link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e(I18n::switchUrl($code)) ?>">
  <?php endforeach; ?>
  <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">
  <?php foreach (stylesheets($pageStyles ?? []) as $css): ?>
  <link rel="stylesheet" href="<?= e(asset($css)) ?>">
  <?php endforeach; ?>
  <link rel="stylesheet" href="<?= e(asset('assets/css/print.css')) ?>" media="print">
  <script type="module" src="<?= e(asset('assets/js/main.js')) ?>"></script>
</head>
<body class="<?= e($bodyClass) ?>">
<?php require APP_ROOT . '/partials/icons.php'; ?>
<a class="skip-link" href="#main"><?= te('nav.skip') ?></a>
<div class="scroll-progress" aria-hidden="true"><span class="scroll-progress__bar"></span></div>

<header class="site-header" id="top" data-header>
  <div class="container header__inner">
    <a class="brand" href="<?= e(url('/')) ?>">
      <?= icon('heart', 'icon brand__icon') ?><span><?= e(owner_name()) ?></span>
    </a>

    <nav class="main-nav" id="main-nav" aria-label="<?= te('nav.main') ?>" data-nav>
      <ul class="main-nav__list">
        <li><a href="<?= e($sectionHref('about')) ?>" data-spy="about"><?= te('nav.about') ?></a></li>
        <li><a href="<?= e($sectionHref('education')) ?>" data-spy="education"><?= te('nav.education') ?></a></li>
        <li><a href="<?= e($sectionHref('music')) ?>" data-spy="music"><?= te('nav.music') ?></a></li>
        <li><a href="<?= e($sectionHref('snoopie')) ?>" data-spy="snoopie"><?= te('nav.snoopie') ?></a></li>
        <li><a href="<?= e($sectionHref('facts')) ?>" data-spy="facts"><?= te('nav.facts') ?></a></li>
        <li><a href="<?= e($sectionHref('contact')) ?>" data-spy="contact"><?= te('nav.contact') ?></a></li>
        <?php if ($currentUser): ?>
          <li class="main-nav__private"><a href="<?= e(url('/gallery.php')) ?>"><?= icon('lock') ?> <?= te('nav.gallery') ?></a></li>
          <?php if ($currentUser['role'] === 'owner'): ?>
            <li class="main-nav__private"><a href="<?= e(url('/admin/')) ?>"><?= te('nav.admin') ?></a></li>
          <?php endif; ?>
          <li class="main-nav__mobile-only">
            <form method="post" action="<?= e(url('/logout.php')) ?>"><?= Csrf::field() ?>
              <button type="submit" class="btn btn--ghost btn--block"><?= te('nav.logout') ?></button>
            </form>
          </li>
        <?php else: ?>
          <li class="main-nav__mobile-only"><a class="btn btn--primary btn--block" href="<?= e(url('/login.php')) ?>"><?= icon('lock') ?> <?= te('nav.login') ?></a></li>
        <?php endif; ?>
      </ul>
    </nav>

    <div class="header__tools">
      <?= render('components/lang_switch', ['short' => true]) ?>
      <?php if ($currentUser): ?>
        <form class="header__account" method="post" action="<?= e(url('/logout.php')) ?>"><?= Csrf::field() ?>
          <button type="submit" class="btn btn--ghost btn--sm"><?= te('nav.logout') ?></button>
        </form>
      <?php else: ?>
        <a class="btn btn--primary btn--sm header__account" href="<?= e(url('/login.php')) ?>"><?= icon('lock') ?><span><?= te('nav.login') ?></span></a>
      <?php endif; ?>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" data-menu-toggle
              data-label-open="<?= te('nav.menu_open') ?>" data-label-close="<?= te('nav.menu_close') ?>">
        <?= icon('menu', 'icon menu-toggle__open') ?><?= icon('close', 'icon menu-toggle__close') ?>
        <span class="sr-only" data-menu-label><?= te('nav.menu_open') ?></span>
      </button>
    </div>
  </div>
</header>

<div class="print-header" aria-hidden="true">
  <p class="print-header__name"><?= e(owner_name()) ?></p>
  <p class="print-header__sub"><?= te('print.subtitle') ?> · <?= te('print.website') ?>: <?= e(site_url()) ?></p>
</div>
