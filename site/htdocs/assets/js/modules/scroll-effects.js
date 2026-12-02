/**
 * Scroll-linked motion (DD-24): top progress bar, Snoopie's paw walking down each
 * timeline (work + education), hero animations paused off-screen.
 */
import { $, $$, clamp, rafThrottle } from './utils.js';

export function initScrollEffects() {
  const bar = $('.scroll-progress__bar');
  const timelines = $$('[data-timeline]');
  const hero = $('[data-hero]');

  function update() {
    const y = window.scrollY;
    const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    if (bar) bar.style.transform = `scaleX(${(y / max).toFixed(4)})`;

    timelines.forEach((timeline) => {
      const fill = $('[data-timeline-fill]', timeline);
      const paw = $('[data-timeline-paw]', timeline);
      const r = timeline.getBoundingClientRect();
      if (!fill || !paw || r.height === 0) return; // hidden tab
      const p = clamp((window.innerHeight * 0.8 - r.top) / (r.height + window.innerHeight * 0.3), 0, 1);
      fill.style.transform = `scaleY(${p.toFixed(3)})`;
      paw.style.setProperty('--paw-y', `${(p * (fill.parentNode.clientHeight - 30)).toFixed(1)}px`);
    });
  }

  const onScroll = rafThrottle(update);
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  update();

  // Save battery: pause sticker/greeting animations when the hero is not visible
  if (hero && 'IntersectionObserver' in window) {
    new IntersectionObserver(([en]) => hero.classList.toggle('is-offscreen', !en.isIntersecting)).observe(hero);
  }
}
