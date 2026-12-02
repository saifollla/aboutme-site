/**
 * Scroll-linked motion (DD-24): top progress bar, Snoopie's paw walking along the
 * education timeline, light hero parallax. Also pauses hero animations off-screen.
 */
import { $, clamp, reduceMotion, rafThrottle } from './utils.js';

export function initScrollEffects() {
  const bar = $('.scroll-progress__bar');
  const timeline = $('[data-timeline]');
  const fill = $('[data-timeline-fill]');
  const paw = $('[data-timeline-paw]');
  const hero = $('[data-hero]');
  const decor = hero ? $('.hero__decor', hero) : null;
  const horizontal = window.matchMedia('(min-width: 900px)'); // timeline layout switches here (main CSS)

  function update() {
    const y = window.scrollY;
    const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    if (bar) bar.style.transform = `scaleX(${(y / max).toFixed(4)})`;

    if (timeline && fill && paw) {
      const r = timeline.getBoundingClientRect();
      const p = clamp((window.innerHeight * 0.8 - r.top) / (r.height + window.innerHeight * 0.3), 0, 1);
      const line = fill.parentNode;
      if (horizontal.matches) {
        fill.style.transform = `scaleX(${p.toFixed(3)})`;
        paw.style.setProperty('--paw-x', `${(p * line.clientWidth).toFixed(1)}px`);
      } else {
        fill.style.transform = `scaleY(${p.toFixed(3)})`;
        paw.style.setProperty('--paw-y', `${(p * (line.clientHeight - 30)).toFixed(1)}px`);
      }
    }

    if (decor && !reduceMotion.matches && y < window.innerHeight * 1.2) {
      decor.style.transform = `translate3d(0, ${(y * 0.25).toFixed(1)}px, 0)`;
    }
  }

  const onScroll = rafThrottle(update);
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  update();

  // Save battery: pause floating decorations when the hero is not visible
  if (hero && 'IntersectionObserver' in window) {
    new IntersectionObserver(([en]) => hero.classList.toggle('is-offscreen', !en.isIntersecting)).observe(hero);
  }
}
