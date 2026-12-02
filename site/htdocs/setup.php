<?php
declare(strict_types=1);

/**
 * ONE-TIME SETUP: creates the database tables and the owner account.
 * Locks itself as soon as an owner exists. Delete this file after use anyway.
 */
require __DIR__ . '/includes/bootstrap.php';
no_store();
header('X-Robots-Tag: noindex');

$token = (string) config('setup_token', '');
$msg = '';
$done = false;

try {
    $pdo = Db::pdo();
} catch (Throwable $e) {
    http_response_code(500);
    exit('Cannot connect to the database. Check the db settings in config.php.');
}

$tablesExist = Db::ready();
if ($tablesExist && (int) Db::value("SELECT COUNT(*) FROM users WHERE role = 'owner'") > 0) {
    http_response_code(404);
    exit('Not found');
}
if ($token === '' || $token === 'CHANGE-ME') {
    http_response_code(403);
    exit('Set a secret setup_token in config.php first.');
}

if (is_post()) {
    Csrf::require();
    $username = post_str('username');
    $password = (string) ($_POST['password'] ?? '');
    if (!hash_equals($token, (string) ($_POST['token'] ?? ''))) {
        $msg = 'Wrong setup token.';
    } elseif (!preg_match(Auth::USERNAME_RE, $username)) {
        $msg = 'Username: 3–30 characters, Latin letters, numbers, _ and .';
    } elseif (strlen($password) < 12) {
        $msg = 'Owner password must be at least 12 characters.';
    } elseif (!hash_equals($password, (string) ($_POST['password2'] ?? ''))) {
        $msg = 'Passwords do not match.';
    } else {
        if (!$tablesExist) {
            $schema = (string) file_get_contents(__DIR__ . '/includes/schema.' . (Db::driver() === 'sqlite' ? 'sqlite' : 'mysql') . '.sql');
            $schema = preg_replace('/^--.*$/m', '', $schema);
            foreach (array_filter(array_map('trim', explode(';', $schema))) as $sql) {
                $pdo->exec($sql);
            }
        }
        Db::insert(
            'INSERT INTO users (username, password_hash, role, is_active, created_at) VALUES (?, ?, ?, 1, ?)',
            [$username, password_hash($password, PASSWORD_DEFAULT), 'owner', date('Y-m-d H:i:s')]
        );
        $done = true;
    }
}
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Setup</title>
<?php foreach (stylesheets() as $css): ?><link rel="stylesheet" href="<?= e(asset($css)) ?>"><?php endforeach; ?></head>
<body class="page-simple"><main id="main" class="simple-main"><section class="card auth-card">
<h1>Site setup</h1>
<?php if ($done): ?>
  <div class="alert alert--success" role="status">Done! Tables created and owner account saved. Now <strong>delete setup.php</strong> from the server and <a href="/login.php">log in</a>.</div>
<?php else: ?>
  <p class="muted">Creates the database tables and your owner account. Works only once.</p>
  <?php if ($msg): ?><div class="alert alert--error" role="alert"><?= e($msg) ?></div><?php endif; ?>
  <form class="form" method="post" action="/setup.php"><?= Csrf::field() ?>
    <div class="field"><label for="token">Setup token (from config.php)</label><input id="token" name="token" type="password" required autocomplete="off"></div>
    <div class="field"><label for="username">Owner username</label><input id="username" name="username" required autocomplete="username" maxlength="30"></div>
    <div class="field"><label for="password">Owner password (min 12)</label><input id="password" name="password" type="password" required minlength="12" autocomplete="new-password"></div>
    <div class="field"><label for="password2">Repeat password</label><input id="password2" name="password2" type="password" required autocomplete="new-password"></div>
    <button class="btn btn--primary btn--block" type="submit">Create</button>
  </form>
<?php endif; ?>
</section></main></body></html>
