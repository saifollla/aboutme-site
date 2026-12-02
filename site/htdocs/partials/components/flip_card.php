<?php
/**
 * Flip card (DD-10). Tap / Enter flips it; on touch screens it can be dragged (flip-cards.js).
 * @var string      $front  translated front title
 * @var string      $back   translated back text
 * @var string|null $icon   icon id (simple cards)
 * @var string|null $art    HTML artwork instead of the icon (e.g. a sticker SVG)
 * @var string|null $tag    small label on the front, e.g. "fun fact"
 * @var string|null $photo     proof photo on the back (assets/…, 800×600); the back text becomes its caption
 * @var string|null $photoAlt  translated alt text for the photo
 */
?>
<li>
  <button type="button" class="fact<?= !empty($art) ? ' fact--art' : '' ?><?= !empty($photo) ? ' fact--photo' : '' ?>" aria-pressed="false" data-fact>
    <span class="fact__face fact__front">
      <?php if (!empty($tag)): ?><span class="fact__tag"><?= e($tag) ?></span><?php endif; ?>
      <?php if (!empty($art)): ?>
        <span class="fact__art"><?= $art ?></span>
      <?php else: ?>
        <span class="fact__icon"><?= icon($icon ?? 'sparkle') ?></span>
      <?php endif; ?>
      <span class="fact__label"><?= e($front) ?></span>
    </span>
    <?php if (!empty($photo)): ?>
      <span class="fact__face fact__back">
        <img class="fact__photo" src="<?= e(asset($photo)) ?>" width="800" height="600" alt="<?= e($photoAlt ?? '') ?>" loading="lazy" decoding="async">
        <span class="fact__text"><?= e($back) ?></span>
      </span>
    <?php else: ?>
      <span class="fact__face fact__back"><?= e($back) ?></span>
    <?php endif; ?>
  </button>
</li>
