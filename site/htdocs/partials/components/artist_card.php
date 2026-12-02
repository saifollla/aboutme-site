<?php
/**
 * One slide of the top-artists carousel (FR-03) with click-to-load Spotify (DD-09).
 * @var array $artist  ['key','name','spotify','color','icon'] from includes/content.php
 * @var int   $n       1-based position
 * @var int   $total   number of artists
 */
?>
<li class="slide artist" aria-roledescription="slide" aria-label="<?= e($artist['name']) ?> · <?= te('slider.slide', ['n' => $n, 'total' => $total]) ?>">
  <div class="artist__card">
    <div class="artist__vinyl"><?= vinyl_svg($artist['color'], $artist['icon']) ?></div>
    <h3 class="artist__name"><?= e($artist['name']) ?></h3>
    <p class="artist__why"><?= te('music.why.' . $artist['key']) ?></p>
    <button type="button" class="btn btn--primary artist__play" data-play
            data-src="https://open.spotify.com/embed/artist/<?= e($artist['spotify']) ?>?utm_source=generator&amp;theme=0"
            data-title="<?= te('music.player_title', ['artist' => $artist['name']]) ?>"
            aria-label="<?= te('music.play_label', ['artist' => $artist['name']]) ?>">
      <?= icon('play') ?> <?= te('music.play') ?>
    </button>
    <div class="artist__player" data-player hidden>
      <button type="button" class="link-button artist__close" data-close-player><?= icon('close') ?> <?= te('music.close') ?></button>
    </div>
  </div>
</li>
