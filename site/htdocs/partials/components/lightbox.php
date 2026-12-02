<?php
/** Photo viewer dialog (DD-11). Behaviour: assets/js/modules/lightbox.js. No variables. */
?>
<div class="lightbox" role="dialog" aria-modal="true" aria-label="<?= te('lightbox.label') ?>" hidden data-lightbox>
  <button type="button" class="lightbox__close" data-lightbox-close aria-label="<?= te('lightbox.close') ?>"><?= icon('close') ?></button>
  <button type="button" class="lightbox__nav lightbox__nav--prev" data-lightbox-prev aria-label="<?= te('lightbox.prev') ?>"><?= icon('left') ?></button>
  <figure class="lightbox__figure">
    <span class="lightbox__loader" aria-hidden="true"><?= icon('paw') ?></span>
    <img class="lightbox__img" alt="" data-lightbox-img>
    <figcaption class="lightbox__caption" data-lightbox-caption></figcaption>
  </figure>
  <button type="button" class="lightbox__nav lightbox__nav--next" data-lightbox-next aria-label="<?= te('lightbox.next') ?>"><?= icon('right') ?></button>
</div>
