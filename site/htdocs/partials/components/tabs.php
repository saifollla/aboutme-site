<?php
/**
 * Accessible tabs (WAI-ARIA tabs pattern). Behaviour: assets/js/modules/tabs.js
 * Without JavaScript the tab bar stays hidden and all panels are shown one after another,
 * each with its own heading — nothing is lost (progressive enhancement).
 * Links to #<panel id> anywhere on the page (menu, stickers) open the right tab.
 *
 * @var string $label  translated accessible name of the tab list
 * @var array  $tabs   [['id' => 'experience', 'label' => '…', 'icon' => 'cap', 'html' => '<panel HTML>', 'class' => '…'], …]
 */
?>
<div class="tabs" data-tabs>
  <div class="tabs__list" role="tablist" aria-label="<?= e($label) ?>" hidden data-tablist>
    <?php foreach ($tabs as $i => $tab): ?>
      <button type="button" role="tab" class="tabs__tab tabs__tab--<?= $i + 1 ?>" id="tab-<?= e($tab['id']) ?>"
              aria-controls="<?= e($tab['id']) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>">
        <?= icon($tab['icon']) ?><span><?= e($tab['label']) ?></span>
      </button>
    <?php endforeach; ?>
  </div>
  <?php foreach ($tabs as $tab): ?>
    <section class="tabs__panel <?= e($tab['class'] ?? '') ?>" id="<?= e($tab['id']) ?>" role="tabpanel"
             aria-labelledby="tab-<?= e($tab['id']) ?>" tabindex="0">
      <?= $tab['html'] ?>
    </section>
  <?php endforeach; ?>
</div>
