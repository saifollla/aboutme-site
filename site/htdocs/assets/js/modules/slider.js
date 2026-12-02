/**
 * Reusable slider on top of native CSS scroll-snap (DD-08, DD-23).
 * Used by the hero and the top-artists carousel. Swiping is native; this adds
 * arrows, dots, counter, keyboard (← → Home End) and mouse drag.
 *
 * Markup:
 *   <div data-slider>
 *     <ul data-slider-track tabindex="0"> <li class="slide">…</li> … </ul>
 *     <button data-slider-prev> <div data-slider-dots><button class="slider__dot">…</div>
 *     <span data-slider-counter> <button data-slider-next>
 *   </div>
 *
 * Emits `slidechange` (detail.index) on the root element.
 */
import { $, $$, clamp, reduceMotion, rafThrottle } from './utils.js';

export class Slider {
  constructor(root) {
    this.root = root;
    this.track = $('[data-slider-track]', root);
    this.slides = $$('.slide', this.track);
    this.dots = $$('.slider__dot', root);
    this.prev = $('[data-slider-prev]', root);
    this.next = $('[data-slider-next]', root);
    this.counter = $('[data-slider-counter]', root);
    this.index = -1;

    this.track.addEventListener('scroll', rafThrottle(() => this.setActive(this.nearest())), { passive: true });
    this.prev?.addEventListener('click', () => this.goTo(this.index - 1));
    this.next?.addEventListener('click', () => this.goTo(this.index + 1));
    this.dots.forEach((dot, i) => dot.addEventListener('click', () => this.goTo(i)));
    this.track.addEventListener('keydown', (e) => this.onKey(e));
    window.addEventListener('resize', () => { if (this.index >= 0) this.track.scrollLeft = this.targetLeft(this.index); });
    this.enableMouseDrag();
    this.setActive(0);
  }

  /** scrollLeft that puts slide i in its snap position (start- or center-aligned). */
  targetLeft(i) {
    const s = this.slides[i];
    if (getComputedStyle(s).scrollSnapAlign.includes('start')) {
      return s.offsetLeft - parseFloat(getComputedStyle(this.track).scrollPaddingLeft || 0);
    }
    return s.offsetLeft + s.offsetWidth / 2 - this.track.clientWidth / 2;
  }

  nearest() {
    let best = 0;
    let bestDist = Infinity;
    this.slides.forEach((_, i) => {
      const d = Math.abs(this.targetLeft(i) - this.track.scrollLeft);
      if (d < bestDist) { bestDist = d; best = i; }
    });
    return best;
  }

  goTo(i) {
    const target = clamp(i, 0, this.slides.length - 1);
    this.track.scrollTo({ left: this.targetLeft(target), behavior: reduceMotion.matches ? 'auto' : 'smooth' });
    this.setActive(target);
  }

  setActive(i) {
    if (i === this.index) return;
    this.index = i;
    this.slides.forEach((s, k) => s.classList.toggle('is-active', k === i));
    this.dots.forEach((d, k) => (k === i ? d.setAttribute('aria-current', 'true') : d.removeAttribute('aria-current')));
    if (this.counter) this.counter.textContent = `${i + 1} / ${this.slides.length}`;
    if (this.prev) this.prev.disabled = i === 0;
    if (this.next) this.next.disabled = i === this.slides.length - 1;
    this.root.dispatchEvent(new CustomEvent('slidechange', { detail: { index: i } }));
  }

  onKey(e) {
    if (e.target !== this.track) return;
    const keys = { ArrowRight: this.index + 1, ArrowLeft: this.index - 1, Home: 0, End: this.slides.length - 1 };
    if (e.key in keys) { e.preventDefault(); this.goTo(keys[e.key]); }
  }

  /** Desktop: drag with the mouse (touch screens already swipe natively). */
  enableMouseDrag() {
    let drag = null;
    this.track.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse' || e.button !== 0 || e.target.closest('a, button, iframe')) return;
      drag = { x: e.clientX, left: this.track.scrollLeft, moved: false };
      this.track.style.scrollSnapType = 'none';
      this.track.style.scrollBehavior = 'auto';
    });
    window.addEventListener('pointermove', (e) => {
      if (!drag) return;
      const dx = e.clientX - drag.x;
      if (Math.abs(dx) > 4) drag.moved = true;
      this.track.scrollLeft = drag.left - dx;
    });
    window.addEventListener('pointerup', () => {
      if (!drag) return;
      const { moved } = drag;
      drag = null;
      this.track.style.scrollSnapType = '';
      this.track.style.scrollBehavior = '';
      if (moved) this.goTo(this.nearest());
    });
  }
}

/** Creates a Slider for every [data-slider] on the page. */
export function initSliders() {
  return $$('[data-slider]').map((root) => new Slider(root));
}
