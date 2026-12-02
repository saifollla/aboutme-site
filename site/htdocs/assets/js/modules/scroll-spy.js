/**
 * Highlights the menu link of the section currently on screen.
 * Markup: <a data-spy="music"> … <section id="music">.
 */
import { $$ } from './utils.js';

export function initScrollSpy() {
  const links = $$('[data-spy]');
  if (!links.length || !('IntersectionObserver' in window)) return;

  const byId = Object.fromEntries(links.map((a) => [a.dataset.spy, a]));
  const io = new IntersectionObserver((entries) => {
    entries.filter((en) => en.isIntersecting).forEach((en) => {
      links.forEach((a) => { a.classList.remove('is-active'); a.removeAttribute('aria-current'); });
      const active = byId[en.target.id];
      if (active) { active.classList.add('is-active'); active.setAttribute('aria-current', 'location'); }
    });
  }, { rootMargin: '-45% 0px -50% 0px' });

  Object.keys(byId).forEach((id) => {
    const section = document.getElementById(id);
    if (section) io.observe(section);
  });
}
