<?php
declare(strict_types=1);

/** Sign up with a one-time invite code (FR-04, US-06). */
require __DIR__ . '/includes/bootstrap.php';
no_store();

if (!Db::ready()) {
    abort(503, 'error.db.title', 'error.db.text');
}
if (Auth::user()) {
    redirect(url('/gallery.php'));
}

$errors = [];
$old = ['code' => '', 'username' => ''];

if (is_post()) {
    Csrf::require();
    $old['code'] = post_str('code');
    $old['username'] = post_str('username');
    $errors = Auth::register($old['code'], $old['username'], (string) ($_POST['password'] ?? ''), (string) ($_POST['password2'] ?? ''));
    if (!$errors) {
        flash('notice', 'login.registered');
        redirect(url('/login.php'));
    }
    http_response_code(422);
}

$generalError = $errors[0] ?? null; // rate limit message
$pageTitle = t('register.title') . ' · ' . owner_name();
$bodyClass = 'page-simple';
$noIndex = true;
require __DIR__ . '/partials/header.php';

$err = static fn (string $f): ?string => isset($errors[$f]) ? t($errors[$f]) : null;
?>
<main id="main" class="simple-main">
  <section class="card auth-card">
    <div class="auth-card__icon"><?= icon('heart') ?></div>
    <h1><?= te('register.title') ?></h1>
    <p class="muted"><?= te('register.intro') ?></p>

    <?php if ($generalError): ?><?= render('components/alert', ['type' => 'error', 'text' => t($generalError), 'focus' => true]) ?>
    <?php elseif ($errors): ?><?= render('components/alert', ['type' => 'error', 'text' => t('contact.err.summary'), 'focus' => true]) ?><?php endif; ?>

    <form class="form" method="post" action="<?= e(url('/register.php')) ?>" novalidate>
      <?= Csrf::field() ?>
      <?= render('components/form_field', [
          'name' => 'code', 'label' => t('register.code'), 'value' => $old['code'], 'required' => true, 'noStar' => true,
          'attrs' => ['autocomplete' => 'off', 'autocapitalize' => 'characters', 'spellcheck' => 'false', 'maxlength' => 40],
          'hint' => t('register.code_hint'), 'error' => $err('code'),
      ]) ?>
      <?= render('components/form_field', [
          'name' => 'username', 'label' => t('register.username'), 'value' => $old['username'], 'required' => true, 'noStar' => true,
          'attrs' => ['autocomplete' => 'username', 'autocapitalize' => 'none', 'spellcheck' => 'false', 'maxlength' => 30, 'pattern' => '[A-Za-z0-9_.]{3,30}'],
          'hint' => t('register.username_hint'), 'error' => $err('username'),
      ]) ?>
      <?= render('components/form_field', [
          'name' => 'password', 'type' => 'password', 'label' => t('register.password'), 'required' => true, 'noStar' => true, 'toggle' => true,
          'attrs' => ['autocomplete' => 'new-password', 'minlength' => 10, 'maxlength' => 128],
          'hint' => t('register.password_hint'), 'error' => $err('password'),
      ]) ?>
      <?= render('components/form_field', [
          'name' => 'password2', 'type' => 'password', 'label' => t('register.password2'), 'required' => true, 'noStar' => true,
          'attrs' => ['autocomplete' => 'new-password', 'maxlength' => 128], 'error' => $err('password2'),
      ]) ?>
      <button type="submit" class="btn btn--primary btn--block"><?= te('register.submit') ?></button>
    </form>
    <p class="auth-card__alt"><?= te('register.have_account') ?> <a href="<?= e(url('/login.php')) ?>"><?= te('nav.login') ?></a></p>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
