<?php
declare(strict_types=1);

/** Log out (FR-05). POST + CSRF so other sites can't log you out. */
require __DIR__ . '/includes/bootstrap.php';
no_store();

if (is_post()) {
    Csrf::require();
    Auth::logout();
    flash('notice', 'login.logged_out');
}
redirect(url('/login.php'));
