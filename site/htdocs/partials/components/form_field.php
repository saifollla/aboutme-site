<?php
/**
 * Accessible form field: label, input/textarea, hint, error, optional counter and password toggle.
 * Hint, counter and error are linked with aria-describedby; errors set aria-invalid (NFR-03).
 *
 * @var string      $name      field name (also default id)
 * @var string      $label     translated label
 * @var string      $type      'text' | 'password' | 'textarea' | 'number' (default text)
 * @var string      $value     current value (never for passwords)
 * @var bool        $required  show * and set required
 * @var array       $attrs     extra attributes: ['maxlength' => 50, 'autocomplete' => 'nickname', …]
 * @var string|null $hint      translated hint text
 * @var string|null $error     translated error text
 * @var string|null $counter   translated counter template with {n}, e.g. "{n} / 1000"
 * @var bool        $toggle    add show/hide password button
 */
$id = $attrs['id'] ?? $name;
$type = $type ?? 'text';
$describedBy = array_filter([
    $attrs['aria-describedby'] ?? null,
    !empty($counter) ? $id . '-count' : null,
    !empty($hint) ? $id . '-hint' : null,
    !empty($error) ? $id . '-err' : null,
]);
$fieldAttrs = attrs(array_merge($attrs ?? [], [
    'id' => $id,
    'name' => $name,
    'required' => !empty($required),
    'aria-describedby' => $describedBy ? implode(' ', $describedBy) : null,
    'aria-invalid' => !empty($error) ? 'true' : null,
    'data-counter' => !empty($counter) ? $id . '-count' : null,
]));
$value = $value ?? '';
?>
<div class="field<?= !empty($error) ? ' has-error' : '' ?>">
  <label for="<?= e($id) ?>"><?= e($label) ?><?php if (!empty($required) && empty($noStar)): ?> <span class="req" aria-hidden="true">*</span><?php endif; ?></label>
  <?php if ($type === 'textarea'): ?>
    <textarea<?= $fieldAttrs ?>><?= e($value) ?></textarea>
  <?php elseif (!empty($toggle)): ?>
    <div class="password">
      <input type="<?= e($type) ?>"<?= $fieldAttrs ?>>
      <button type="button" class="password__toggle" data-toggle-password="<?= e($id) ?>" aria-pressed="false"
              data-show="<?= te('login.show') ?>" data-hide="<?= te('login.hide') ?>" aria-label="<?= te('login.show') ?>"><?= icon('eye') ?></button>
    </div>
  <?php else: ?>
    <input type="<?= e($type) ?>"<?= $fieldAttrs ?><?= $type !== 'password' ? ' value="' . e($value) . '"' : '' ?>>
  <?php endif; ?>
  <?php if (!empty($counter)): ?>
    <p class="field__hint field__hint--right" id="<?= e($id) ?>-count" data-counter-template="<?= e($counter) ?>"><?= e(str_replace('{n}', (string) str_len($value), $counter)) ?></p>
  <?php endif; ?>
  <?php if (!empty($hint)): ?><p class="field__hint" id="<?= e($id) ?>-hint"><?= e($hint) ?></p><?php endif; ?>
  <?php if (!empty($error)): ?><p class="field__error" id="<?= e($id) ?>-err"><?= e($error) ?></p><?php endif; ?>
</div>
