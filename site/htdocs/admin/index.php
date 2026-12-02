<?php
declare(strict_types=1);

/** Owner admin (FR-08, US-06, AC-13..AC-15). English only — it is visible to the owner alone. */
require dirname(__DIR__) . '/includes/bootstrap.php';
require dirname(__DIR__) . '/includes/PhotoProcessor.php';
no_store();

if (!Db::ready()) {
    abort(503, 'error.db.title', 'error.db.text');
}
$owner = Auth::requireOwner();
$storage = rtrim((string) config('private_storage'), '/');
$self = url('/admin/');

if (is_post()) {
    Csrf::require();
    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    try {
        switch ($action) {
            case 'invite_create':
                flash('new_invite', Auth::createInvite((int) $owner['id']));
                flash('ok', 'Invite created. Copy it now — it will not be shown again.');
                break;
            case 'invite_revoke':
                Db::exec('UPDATE invites SET revoked = 1 WHERE id = ? AND used_by IS NULL', [$id]);
                flash('ok', 'Invite revoked.');
                break;
            case 'user_toggle':
                Db::exec("UPDATE users SET is_active = 1 - is_active WHERE id = ? AND role <> 'owner'", [$id]);
                flash('ok', 'User status changed.');
                break;
            case 'photo_upload':
                $fields = [];
                foreach (['caption', 'alt'] as $f) {
                    foreach (I18n::SUPPORTED as $l) {
                        $v = mb_substr(post_str($f . '_' . $l), 0, 200);
                        if ($f === 'alt' && $v === '') {
                            throw new RuntimeException('Alt text is required in all three languages (accessibility).');
                        }
                        $fields[$f . '_' . $l] = $v;
                    }
                }
                $stored = PhotoProcessor::store($_FILES['photo'] ?? [], $storage);
                Db::insert(
                    'INSERT INTO photos (stored_name, width, height, caption_kk, caption_ru, caption_en, alt_kk, alt_ru, alt_en, sort_order, uploaded_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [$stored['name'], $stored['width'], $stored['height'],
                     $fields['caption_kk'], $fields['caption_ru'], $fields['caption_en'],
                     $fields['alt_kk'], $fields['alt_ru'], $fields['alt_en'],
                     (int) ($_POST['sort_order'] ?? 0), date('Y-m-d H:i:s')]
                );
                flash('ok', 'Photo uploaded (metadata such as GPS location was removed).');
                break;
            case 'photo_delete':
                $p = Db::one('SELECT stored_name FROM photos WHERE id = ?', [$id]);
                if ($p) {
                    PhotoProcessor::delete($storage, $p['stored_name']);
                    Db::exec('DELETE FROM photos WHERE id = ?', [$id]);
                }
                flash('ok', 'Photo deleted.');
                break;
            case 'message_delete':
                Db::exec('DELETE FROM messages WHERE id = ?', [$id]);
                flash('ok', 'Message deleted.');
                break;
        }
    } catch (Throwable $e) {
        flash('err', $e instanceof RuntimeException ? $e->getMessage() : 'Something went wrong.');
        error_log('[admin] ' . $e->getMessage());
    }
    redirect($self . '#' . (string) ($_POST['tab'] ?? 'invites'));
}

// Data minimisation without cron (NFR-04): clean up each time the owner opens the admin page.
Db::exec('DELETE FROM messages WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 90 * 86400)]);
RateLimiter::purge();

$invites = Db::all('SELECT i.*, u.username AS used_name FROM invites i LEFT JOIN users u ON u.id = i.used_by ORDER BY i.id DESC LIMIT 50');
$users = Db::all('SELECT id, username, role, is_active, created_at, last_login_at FROM users ORDER BY role DESC, id');
$photos = Db::all('SELECT * FROM photos ORDER BY sort_order, id DESC');
$messages = Db::all('SELECT * FROM messages ORDER BY id DESC');
$newInvite = flash('new_invite');
$ok = flash('ok');
$err = flash('err');
$now = date('Y-m-d H:i:s');

$pageTitle = 'Admin · ' . owner_name();
$bodyClass = 'page-admin';
$pageStyles = ['components/admin'];
$noIndex = true;
require dirname(__DIR__) . '/partials/header.php';

$hidden = static fn (string $action, string $tab, int $id = 0): string =>
    Csrf::field() . '<input type="hidden" name="action" value="' . e($action) . '"><input type="hidden" name="tab" value="' . e($tab) . '">'
    . ($id ? '<input type="hidden" name="id" value="' . $id . '">' : '');
?>
<main id="main" class="simple-main simple-main--wide" lang="en">
  <h1 class="section__title">Admin</h1>
  <nav class="admin-tabs" aria-label="Admin sections">
    <a href="#invites">Invites</a><a href="#users">Users (<?= count($users) ?>)</a>
    <a href="#photos">Photos (<?= count($photos) ?>)</a><a href="#messages">Messages (<?= count($messages) ?>)</a>
  </nav>

  <?php if ($ok): ?><?= render('components/alert', ['type' => 'success', 'text' => $ok]) ?><?php endif; ?>
  <?php if ($err): ?><?= render('components/alert', ['type' => 'error', 'text' => $err]) ?><?php endif; ?>

  <section id="invites" class="card admin-section">
    <h2>Invites</h2>
    <p class="muted">Each code works once and expires after 7 days. Send it privately to one friend.</p>
    <?php if ($newInvite): ?>
      <p class="invite-code" aria-live="polite"><code><?= e($newInvite) ?></code></p>
    <?php endif; ?>
    <form method="post" action="<?= e($self) ?>"><?= $hidden('invite_create', 'invites') ?>
      <button class="btn btn--primary" type="submit">+ Generate invite</button>
    </form>
    <div class="table-wrap"><table>
      <thead><tr><th>#</th><th>Created</th><th>Expires</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($invites as $i): ?>
        <?php $status = $i['used_by'] ? 'used by ' . $i['used_name'] : ($i['revoked'] ? 'revoked' : ($i['expires_at'] < $now ? 'expired' : 'active')); ?>
        <tr><td><?= (int) $i['id'] ?></td><td><?= e($i['created_at']) ?></td><td><?= e($i['expires_at']) ?></td><td><?= e($status) ?></td>
          <td><?php if ($status === 'active'): ?><form method="post" action="<?= e($self) ?>"><?= $hidden('invite_revoke', 'invites', (int) $i['id']) ?><button class="btn btn--ghost btn--sm" type="submit">Revoke</button></form><?php endif; ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>

  <section id="users" class="card admin-section">
    <h2>Users</h2>
    <div class="table-wrap"><table>
      <thead><tr><th>Username</th><th>Role</th><th>Last login</th><th>Active</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr><td><?= e($u['username']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['last_login_at'] ?? '—') ?></td>
          <td><?= $u['is_active'] ? 'yes' : 'no' ?></td>
          <td><?php if ($u['role'] !== 'owner'): ?><form method="post" action="<?= e($self) ?>"><?= $hidden('user_toggle', 'users', (int) $u['id']) ?><button class="btn btn--ghost btn--sm" type="submit"><?= $u['is_active'] ? 'Deactivate' : 'Activate' ?></button></form><?php endif; ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </section>

  <section id="photos" class="card admin-section">
    <h2>Photos</h2>
    <form class="form admin-upload" method="post" action="<?= e($self) ?>" enctype="multipart/form-data"><?= $hidden('photo_upload', 'photos') ?>
      <div class="field"><label for="photo">Photo (JPEG, PNG or WebP, max 8 MB)</label>
        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required></div>
      <div class="admin-grid">
        <?php foreach (I18n::SUPPORTED as $l): ?>
          <div class="field"><label for="alt_<?= $l ?>">Alt text (<?= strtoupper($l) ?>) *</label>
            <input id="alt_<?= $l ?>" name="alt_<?= $l ?>" maxlength="200" required lang="<?= $l ?>"></div>
          <div class="field"><label for="caption_<?= $l ?>">Caption (<?= strtoupper($l) ?>)</label>
            <input id="caption_<?= $l ?>" name="caption_<?= $l ?>" maxlength="200" lang="<?= $l ?>"></div>
        <?php endforeach; ?>
      </div>
      <div class="field"><label for="sort_order">Order (smaller = first)</label><input id="sort_order" name="sort_order" type="number" value="0"></div>
      <button class="btn btn--primary" type="submit">Upload</button>
    </form>
    <ul class="admin-photos">
      <?php foreach ($photos as $p): ?>
        <li><img src="/photo.php?id=<?= (int) $p['id'] ?>&amp;size=thumb" alt="<?= e($p['alt_en']) ?>" width="120" height="120" loading="lazy">
          <span><?= e($p['caption_en'] ?: $p['alt_en']) ?></span>
          <form method="post" action="<?= e($self) ?>"><?= $hidden('photo_delete', 'photos', (int) $p['id']) ?><button class="btn btn--ghost btn--sm" type="submit">Delete</button></form></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section id="messages" class="card admin-section">
    <h2>Messages</h2>
    <p class="muted">Messages older than 90 days are deleted automatically.</p>
    <?php if (!$messages): ?><p>No messages yet.</p><?php endif; ?>
    <?php foreach ($messages as $m): ?>
      <article class="message">
        <header><strong><?= e($m['nickname']) ?></strong> · <span class="muted"><?= e($m['created_at']) ?> · <?= e(strtoupper($m['lang'])) ?></span></header>
        <p class="message__body"><?= nl2br(e($m['body'])) ?></p>
        <?php if ($m['reply_contact']): ?><p class="muted">Reply to: <?= e($m['reply_contact']) ?></p><?php endif; ?>
        <form method="post" action="<?= e($self) ?>"><?= $hidden('message_delete', 'messages', (int) $m['id']) ?><button class="btn btn--ghost btn--sm" type="submit">Delete</button></form>
      </article>
    <?php endforeach; ?>
  </section>
</main>
<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
