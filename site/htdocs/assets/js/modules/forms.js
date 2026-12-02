/**
 * Form helpers: show/hide password, character counter, print buttons (DD-26),
 * and moving keyboard focus to a server message (success/error) after a redirect.
 */
import { $, $$ } from './utils.js';

function initPasswordToggles() {
  $$('[data-toggle-password]').forEach((btn) => {
    const input = document.getElementById(btn.dataset.togglePassword);
    if (!input) return;
    btn.addEventListener('click', () => {
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', String(show));
      btn.setAttribute('aria-label', show ? btn.dataset.hide : btn.dataset.show);
    });
  });
}

function initCounters() {
  $$('[data-counter]').forEach((area) => {
    const out = document.getElementById(area.dataset.counter);
    if (!out) return;
    const template = out.dataset.counterTemplate;
    const update = () => { out.textContent = template.replace('{n}', area.value.length); };
    area.addEventListener('input', update);
    update();
  });
}

function initPrintButtons() {
  $$('[data-print]').forEach((b) => b.addEventListener('click', () => window.print()));
}

function focusServerMessage() {
  const alert = $('[data-focus]');
  if (!alert) return;
  alert.scrollIntoView({ block: 'center', behavior: 'auto' });
  alert.focus({ preventScroll: true });
}

export function initForms() {
  initPasswordToggles();
  initCounters();
  initPrintButtons();
  focusServerMessage();
}
