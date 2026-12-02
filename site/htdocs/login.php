<?php
declare(strict_types=1);

/** Login (FR-04, US-03, AC-06..AC-08). */
require __DIR__ . '/includes/bootstrap.php';
no_store();

$next = is_string($_GET['next'] ?? null) ? $_GET['next'] : 'gallery';

if (!Db::ready()) {
    abort(503, 'error.db.title', 'error.db.text');
}
if (Auth::user()) {
    redirect(url(safe_next($next)));
}

$error = null;
$username = '';

if (is_post()) {
    Csrf::require();
    $username = post_str('username');
    $password = (string) ($_POST['password'] ?? '');
    $result = ($username === '' || $password === '') ? 'invalid' : Auth::attempt($username, $password);
    if ($result === 'ok') {
        redirect(url(safe_next($next)));
    }
    $error = $result === 'blocked' ? 'login.blocked' : 'login.error';
    http_response_code($result === 'blocked' ? 429 : 401);
}

$notice = flash('notice');
$pageTitle = t('login.title') . ' · ' . owner_name();
$bodyClass = 'page-simple';
$noIndex = true;
require __DIR__ . '/partials/header.php';
?>
<main id="main" class="simple-main">
  <section class="card auth-card">
    <div class="auth-card__icon"><?= icon('lock') ?></div>
    <h1><?= te('login.title') ?></h1>
    <p class="muted"><?= te('login.intro') ?></p>

    <?php if ($notice): ?><?= render('components/alert', ['type' => 'info', 'text' => t($notice)]) ?><?php endif; ?>
    <?php if ($error): ?><?= render('components/alert', ['type' => 'error', 'text' => t($error), 'focus' => true, 'id' => 'login-err']) ?><?php endif; ?>

    <form class="form" method="post" action="<?= e(url('/login.php', ['next' => $next])) ?>" novalidate>
      <?= Csrf::field() ?>
      <?= render('components/form_field', [
          'name' => 'username', 'label' => t('login.username'), 'value' => $username, 'required' => true, 'noStar' => true,
          'attrs' => ['autocomplete' => 'username', 'autocapitalize' => 'none', 'spellcheck' => 'false', 'maxlength' => 30,
                      'autofocus' => !$error, 'aria-describedby' => $error ? 'login-err' : null],
      ]) ?>
      <?= render('components/form_field', [
          'name' => 'password', 'type' => 'password', 'label' => t('login.password'), 'required' => true, 'noStar' => true, 'toggle' => true,
          'attrs' => ['autocomplete' => 'current-password', 'maxlength' => 128, 'aria-describedby' => $error ? 'login-err' : null],
      ]) ?>
      <button type="submit" class="btn btn--primary btn--block"><?= te('login.submit') ?></button>
    </form>
    <p class="auth-card__alt"><?= te('login.have_invite') ?> <a href="<?= e(url('/register.php')) ?>"><?= te('login.register') ?></a></p>
  </section>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
