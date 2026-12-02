<?php
/**
 * Small pill labels, e.g. the subjects I tutor.
 * @var string[] $items  translated texts
 */
?>
<ul class="chips">
  <?php foreach ($items as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
</ul>
