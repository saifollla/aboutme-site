/**
 * Interactive hero stickers (DD-29).
 * - desktop with a mouse: stickers drift a little with the pointer (parallax depth per sticker)
 * - click / tap: a springy "pop"; the link itself then opens the tab (tabs.js)
 * Everything visual is CSS (components/sticker.css); this only sets --px/--py and .is-popping.
 */
import { $, $$, reduceMotion, rafThrottle } from './utils.js';

export function initStickers() {
  const hero = $('[data-hero]');
  const stickers = $$('[data-sticker]');
  if (!hero || !stickers.length) return;

  stickers.forEach((s) => {
    s.addEventListener('click', () => {
      s.classList.remove('is-popping');
      void s.offsetWidth; // restart the animation
      s.classList.add('is-popping');
    });
    s.addEventListener('animationend', () => s.classList.remove('is-popping'));
  });

  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
  if (!finePointer.matches || reduceMotion.matches) return;

  const depth = stickers.map((_, i) => 6 + (i % 3) * 5); // 6, 11, 16 px
  const move = rafThrottle((x, y) => {
    stickers.forEach((s, i) => {
      s.style.setProperty('--px', `${(x * depth[i]).toFixed(1)}px`);
      s.style.setProperty('--py', `${(y * depth[i]).toFixed(1)}px`);
    });
  });
  hero.addEventListener('pointermove', (e) => {
    const r = hero.getBoundingClientRect();
    move((e.clientX - r.left) / r.width - 0.5, (e.clientY - r.top) / r.height - 0.5);
  });
  hero.addEventListener('pointerleave', () => move(0, 0));
}
