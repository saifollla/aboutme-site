<footer class="site-footer">
  <div class="container footer__inner">
    <p class="footer__made"><?= icon('heart') ?> <?= te('footer.made') ?> · © <?= date('Y') ?> <?= e(owner_name()) ?></p>
    <ul class="footer__links">
      <li><a href="<?= e(url('/privacy.php')) ?>"><?= te('footer.privacy') ?></a></li>
      <li><button type="button" class="link-button" data-print><?= icon('print') ?> <?= te('footer.print') ?></button></li>
      <li class="paw-toggle-wrap">
        <button type="button" class="link-button paw-toggle" data-paw-toggle aria-pressed="true"
                data-on="<?= te('footer.on') ?>" data-off="<?= te('footer.off') ?>">
          <?= icon('paw') ?> <?= te('footer.paw') ?>: <span data-paw-state><?= te('footer.on') ?></span>
        </button>
      </li>
      <li><a href="#top" class="back-to-top"><?= te('footer.top') ?> ↑</a></li>
    </ul>
    <?= render('components/lang_switch', ['short' => false, 'class' => 'lang-switch--footer']) ?>
  </div>
</footer>
<div class="paw-layer" aria-hidden="true" data-paw-layer></div>
</body>
</html>
