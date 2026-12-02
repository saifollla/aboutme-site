/**
 * Paw-print cursor trail, desktop only (DD-27).
 * - only with a real mouse; hidden on touch devices
 * - ON by default, OFF under reduced motion; the footer toggle is remembered (localStorage)
 * - max 8 paws re-used from a pool; one paw every ~40 px; paused over forms and the lightbox
 * Markup: [data-paw-layer] + footer button [data-paw-toggle] with [data-paw-state].
 */
import { $, reduceMotion, storage } from './utils.js';

const POOL_SIZE = 8;
const STEP_PX = 40;
const STORAGE_KEY = 'pawTrail';

export function initPawTrail() {
  const layer = $('[data-paw-layer]');
  const toggle = $('[data-paw-toggle]');
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');

  if (!layer || !finePointer.matches) {
    const wrap = toggle?.closest('.paw-toggle-wrap');
    if (wrap) wrap.hidden = true;
    return;
  }

  const saved = storage.get(STORAGE_KEY);
  let enabled = saved ? saved === 'on' : !reduceMotion.matches;

  const pool = Array.from({ length: POOL_SIZE }, () => {
    const paw = document.createElement('span');
    paw.className = 'paw-print';
    paw.innerHTML = '<svg class="icon" viewBox="0 0 24 24" width="20" height="20"><use href="#i-paw"></use></svg>';
    layer.append(paw);
    return paw;
  });
  let next = 0;
  let last = null;
  let side = 1;

  function render() {
    if (!toggle) return;
    toggle.setAttribute('aria-pressed', String(enabled));
    $('[data-paw-state]', toggle).textContent = enabled ? toggle.dataset.on : toggle.dataset.off;
  }
  toggle?.addEventListener('click', () => {
    enabled = !enabled;
    storage.set(STORAGE_KEY, enabled ? 'on' : 'off');
    render();
  });
  render();

  function step(x, y, angle) {
    side = -side; // alternate left / right paw
    const offsetX = Math.cos(angle + Math.PI / 2) * 7 * side;
    const offsetY = Math.sin(angle + Math.PI / 2) * 7 * side;
    const paw = pool[next];
    next = (next + 1) % pool.length;
    paw.classList.remove('is-on');
    paw.style.transform = `translate(${Math.round(x + offsetX)}px, ${Math.round(y + offsetY)}px) rotate(${Math.round(angle * 180 / Math.PI + 90)}deg)`;
    void paw.offsetWidth; // restart the CSS fade animation
    paw.classList.add('is-on');
  }

  document.addEventListener('pointermove', (e) => {
    if (!enabled || e.pointerType !== 'mouse') return;
    if (e.target.closest?.('input, textarea, select, form, iframe, .lightbox:not([hidden])')) { last = null; return; }
    if (!last) { last = { x: e.clientX, y: e.clientY }; return; }
    const dx = e.clientX - last.x;
    const dy = e.clientY - last.y;
    if (dx * dx + dy * dy < STEP_PX * STEP_PX) return;
    step(e.clientX, e.clientY, Math.atan2(dy, dx));
    last = { x: e.clientX, y: e.clientY };
  }, { passive: true });
}
