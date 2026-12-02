/**
 * Click-to-load Spotify player for the top-artists carousel (FR-03, DD-09, AC-04).
 * No third-party request happens until the visitor presses Play.
 * Switching to another card closes the player (the vinyl stops spinning).
 *
 * Markup inside each .slide: <button data-play data-src data-title> + <div data-player hidden>
 *   with <button data-close-player>.
 */
import { $ } from './utils.js';

export function initMusic(slider) {
  const { root, slides } = slider;

  function closeAll(except = null) {
    slides.forEach((slide) => {
      if (slide === except) return;
      const player = $('[data-player]', slide);
      $('iframe', player)?.remove();
      if (player) player.hidden = true;
      slide.classList.remove('is-playing');
    });
  }

  function play(button) {
    const slide = button.closest('.slide');
    const i = slides.indexOf(slide);
    if (i !== slider.index) slider.goTo(i);
    closeAll(slide);

    const player = $('[data-player]', slide);
    if (!$('iframe', player)) {
      const frame = document.createElement('iframe');
      frame.src = button.dataset.src;
      frame.title = button.dataset.title;
      frame.loading = 'lazy';
      frame.allow = 'autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture';
      player.prepend(frame);
    }
    player.hidden = false;
    slide.classList.add('is-playing');
    $('[data-close-player]', slide)?.focus();
  }

  root.addEventListener('click', (e) => {
    const playBtn = e.target.closest('[data-play]');
    const closeBtn = e.target.closest('[data-close-player]');
    if (playBtn) {
      play(playBtn);
    } else if (closeBtn) {
      const slide = closeBtn.closest('.slide');
      closeAll();
      $('[data-play]', slide)?.focus();
    }
  });

  root.addEventListener('slidechange', (e) => closeAll(slides[e.detail.index]));
}
