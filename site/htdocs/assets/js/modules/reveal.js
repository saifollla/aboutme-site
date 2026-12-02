/**
 * Sections fade in the first time they scroll into view (DD-07).
 * Only elements BELOW the fold are hidden, and only once JS runs — no flicker, nothing lost without JS.
 * Markup: class="reveal".
 */
import { $$, reduceMotion } from './utils.js';

export function initReveal() {
  if (reduceMotion.matches || !('IntersectionObserver' in window)) return;

  const items = $$('.reveal').filter((el) => el.getBoundingClientRect().top > window.innerHeight);
  items.forEach((el) => el.classList.add('reveal-pending'));

  const io = new IntersectionObserver((entries) => {
    entries.filter((en) => en.isIntersecting).forEach((en) => {
      en.target.classList.add('is-visible');
      io.unobserve(en.target);
    });
  }, { rootMargin: '0px 0px -10% 0px' });
  items.forEach((el) => io.observe(el));

  // Never print hidden content
  window.addEventListener('beforeprint', () => items.forEach((el) => el.classList.add('is-visible')));
}
