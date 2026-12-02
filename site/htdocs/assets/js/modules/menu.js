/**
 * Mobile menu (05_architecture §4): full-screen panel, Esc closes, focus is trapped while open.
 * Markup: [data-menu-toggle] button + [data-nav] panel.
 */
import { $, $$, trapFocus } from './utils.js';

export function initMenu() {
  const toggle = $('[data-menu-toggle]');
  const nav = $('[data-nav]');
  if (!toggle || !nav) return;
  const label = $('[data-menu-label]', toggle);
  const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

  function setOpen(open) {
    toggle.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('is-open', open);
    document.body.classList.toggle('menu-open', open);
    if (label) label.textContent = open ? toggle.dataset.labelClose : toggle.dataset.labelOpen;
    if (open) $('a, button', nav)?.focus();
  }

  toggle.addEventListener('click', () => setOpen(!isOpen()));
  nav.addEventListener('click', (e) => { if (e.target.closest('a')) setOpen(false); });
  document.addEventListener('keydown', (e) => {
    if (!isOpen()) return;
    if (e.key === 'Escape') { setOpen(false); toggle.focus(); return; }
    trapFocus(e, [...$$('a, button', nav), toggle]);
  });
  window.matchMedia('(min-width: 1100px)').addEventListener('change', (m) => { if (m.matches) setOpen(false); });
}
