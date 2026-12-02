/**
 * Photo viewer for the private gallery (DD-11): opens full-size image, ← → / swipe to browse,
 * Esc or ✕ closes, focus is trapped inside and returned to the thumbnail afterwards.
 * Markup: links [data-lightbox-index] + dialog [data-lightbox] (see gallery.php).
 */
import { $, $$, trapFocus } from './utils.js';

export function initLightbox() {
  const box = $('[data-lightbox]');
  const links = $$('[data-lightbox-index]');
  if (!box || !links.length) return;

  const img = $('[data-lightbox-img]', box);
  const caption = $('[data-lightbox-caption]', box);
  const closeBtn = $('[data-lightbox-close]', box);
  let current = 0;
  let opener = null;

  function show(i) {
    current = (i + links.length) % links.length;
    const link = links[current];
    box.classList.add('is-loading');
    img.onload = () => box.classList.remove('is-loading');
    img.src = link.getAttribute('href');
    img.alt = $('img', link).alt;
    caption.textContent = link.dataset.caption || '';
  }

  function open(i) {
    opener = document.activeElement;
    box.hidden = false;
    box.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    show(i);
    closeBtn.focus();
  }

  function close() {
    box.hidden = true;
    box.classList.remove('is-open');
    document.body.style.overflow = '';
    img.removeAttribute('src');
    opener?.focus();
  }

  links.forEach((a, i) => a.addEventListener('click', (e) => { e.preventDefault(); open(i); }));
  closeBtn.addEventListener('click', close);
  $('[data-lightbox-prev]', box).addEventListener('click', () => show(current - 1));
  $('[data-lightbox-next]', box).addEventListener('click', () => show(current + 1));
  box.addEventListener('click', (e) => { if (e.target === box) close(); });

  document.addEventListener('keydown', (e) => {
    if (box.hidden) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') show(current - 1);
    else if (e.key === 'ArrowRight') show(current + 1);
    else trapFocus(e, $$('button', box));
  });

  // Swipe on touch screens
  let startX = null;
  box.addEventListener('pointerdown', (e) => { if (e.pointerType !== 'mouse') startX = e.clientX; });
  box.addEventListener('pointerup', (e) => {
    if (startX === null) return;
    const d = e.clientX - startX;
    startX = null;
    if (Math.abs(d) > 50) show(current + (d < 0 ? 1 : -1));
  });
}
