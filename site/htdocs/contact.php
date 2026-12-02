<?php
declare(strict_types=1);

/** Contact form handler (FR-07, US-05, AC-11, AC-12). POST only; redirects back to the form. */
require __DIR__ . '/includes/bootstrap.php';

$back = url('/') . '#contact';

if (!is_post()) {
    redirect($back);
}
Csrf::require();

// Honeypot: real people never fill the hidden "website" field. Pretend success to bots.
if (post_str('website') !== '') {
    flash('contact_sent', true);
    redirect($back);
}

$nickname = post_str('nickname');
$message = post_str('message');
$reply = post_str('reply');

$errors = [];
if ($nickname === '' || str_len($nickname) > 50) {
    $errors['nickname'] = 'contact.err.nickname';
}
if ($message === '' || str_len($message) > 1000) {
    $errors['message'] = 'contact.err.message';
}
if (str_len($reply) > 100) {
    $errors['reply'] = 'contact.err.reply';
}

if ($errors) {
    flash('contact_errors', $errors);
    flash('contact_old', ['nickname' => $nickname, 'message' => $message, 'reply' => $reply]);
    redirect($back);
}

try {
    // Max 3 messages per IP in 10 minutes (AC-12)
    $recent = (int) Db::value(
        'SELECT COUNT(*) FROM messages WHERE ip_hash = ? AND created_at > ?',
        [ip_hash(), date('Y-m-d H:i:s', time() - 600)]
    );
    if ($recent >= 3) {
        flash('contact_fail', 'contact.err.rate');
        flash('contact_old', ['nickname' => $nickname, 'message' => $message, 'reply' => $reply]);
        redirect($back);
    }
    Db::insert(
        'INSERT INTO messages (nickname, body, reply_contact, lang, ip_hash, created_at) VALUES (?, ?, ?, ?, ?, ?)',
        [$nickname, $message, $reply !== '' ? $reply : null, I18n::lang(), ip_hash(), date('Y-m-d H:i:s')]
    );
} catch (Throwable $e) {
    error_log('[contact] ' . $e->getMessage());
    flash('contact_fail', 'contact.err.generic');
    flash('contact_old', ['nickname' => $nickname, 'message' => $message, 'reply' => $reply]);
    redirect($back);
}

flash('contact_sent', true);
redirect($back);
