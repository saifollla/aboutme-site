<?php
/**
 * Graduation countdown + progress bar (DD-25). Calculated on the server, works without JS.
 * @var Countdown $countdown
 */
$p = $countdown->percent();
?>
<div class="countdown">
  <?php if ($countdown->isDone()): ?>
    <p class="countdown__text"><?= icon('cap') ?> <?= te('countdown.done') ?></p>
  <?php else: ?>
    <p class="countdown__text"><?= te('countdown.until', ['time' => $countdown->remaining()]) ?></p>
  <?php endif; ?>
  <progress class="countdown__bar" max="100" value="<?= $p ?>" aria-label="<?= te('countdown.progress_label') ?>"><?= $p ?>%</progress>
  <p class="countdown__percent"><?= te('countdown.progress', ['p' => $p]) ?></p>
</div>
