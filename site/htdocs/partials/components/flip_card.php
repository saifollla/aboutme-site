<?php
/**
 * Flip card (DD-10). Behaviour: assets/js/modules/flip-cards.js
 * @var string $icon   icon id
 * @var string $front  translated front text
 * @var string $back   translated back text
 */
?>
<li>
  <button type="button" class="fact" aria-pressed="false" data-fact>
    <span class="fact__face fact__front">
      <span class="fact__icon"><?= icon($icon) ?></span>
      <span class="fact__label"><?= e($front) ?></span>
    </span>
    <span class="fact__face fact__back"><?= e($back) ?></span>
  </button>
</li>
