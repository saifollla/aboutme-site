<?php
/**
 * Contact form on a taped, torn paper note that "pops" on hover / while typing (FR-07, US-05, DD-29).
 * The owner's email/phone never appear (AC-11).
 * @var array       $errors  field => translation key
 * @var array       $old     previous input after a failed submit
 * @var bool        $sent    show success message
 * @var string|null $fail    translation key of a general error
 */
$err = static fn (string $f): ?string => isset($errors[$f]) ? t($errors[$f]) : null;
?>
<section id="contact" class="section section--contact reveal no-print">
  <div class="container">
   <div class="paper-note" data-paper-note>
    <span class="paper-note__tape" aria-hidden="true"></span>
    <div class="paper-note__sheet">
    <p class="paper-note__kicker" aria-hidden="true"><?= te('contact.kicker') ?></p>
    <h2 class="paper-note__title"><?= te('contact.title') ?></h2>
    <p class="paper-note__intro"><?= te('contact.intro') ?></p>
    <ul class="perks">
      <li><span class="perks__icon"><?= icon('lock') ?></span><?= te('contact.perk1') ?></li>
      <li><span class="perks__icon perks__icon--lilac"><?= icon('clock') ?></span><?= te('contact.perk2') ?></li>
      <li><span class="perks__icon perks__icon--peach"><?= icon('heart') ?></span><?= te('contact.perk3') ?></li>
    </ul>

    <?php if ($sent): ?><?= render('components/alert', ['type' => 'success', 'text' => t('contact.sent'), 'focus' => true]) ?><?php endif; ?>
    <?php if ($fail): ?><?= render('components/alert', ['type' => 'error', 'text' => t($fail), 'focus' => true]) ?>
    <?php elseif ($errors): ?><?= render('components/alert', ['type' => 'error', 'text' => t('contact.err.summary'), 'focus' => true]) ?><?php endif; ?>

    <form class="form paper-note__form" method="post" action="<?= e(url('/contact.php')) ?>" novalidate>
      <?= Csrf::field() ?>
      <div class="hp" aria-hidden="true">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>
      <?= render('components/form_field', [
          'name' => 'nickname', 'label' => t('contact.nickname'), 'required' => true, 'value' => $old['nickname'] ?? '',
          'attrs' => ['id' => 'c-nickname', 'maxlength' => 50, 'autocomplete' => 'nickname'], 'error' => $err('nickname'),
      ]) ?>
      <?= render('components/form_field', [
          'name' => 'message', 'type' => 'textarea', 'label' => t('contact.message'), 'required' => true, 'value' => $old['message'] ?? '',
          'attrs' => ['id' => 'c-message', 'maxlength' => 1000, 'rows' => 5], 'counter' => t('contact.counter'), 'error' => $err('message'),
      ]) ?>
      <?= render('components/form_field', [
          'name' => 'reply', 'label' => t('contact.reply'), 'value' => $old['reply'] ?? '',
          'attrs' => ['id' => 'c-reply', 'maxlength' => 100, 'autocomplete' => 'off'], 'hint' => t('contact.reply_hint'), 'error' => $err('reply'),
      ]) ?>
      <p class="form__notice"><?= icon('lock') ?> <span><?= te('contact.notice') ?> <a href="<?= e(url('/privacy.php')) ?>"><?= te('footer.privacy') ?></a></span></p>
      <button type="submit" class="btn btn--primary btn--send"><?= te('contact.send') ?> <?= icon('heart') ?></button>
    </form>
    </div>
   </div>
  </div>
</section>
