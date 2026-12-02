/**
 * Fun-fact cards (DD-10, DD-24c): tap/Enter flips the card; on touch screens the card
 * follows the finger and springs back; a long swipe (> 90 px) also flips it.
 * Markup: <li><button data-fact aria-pressed="false">front + back</button></li>
 */
import { $$, reduceMotion } from './utils.js';

const FLIP_DISTANCE = 90;

function toggle(card) {
  card.setAttribute('aria-pressed', String(card.getAttribute('aria-pressed') !== 'true'));
}

function enableDrag(card) {
  const item = card.parentNode;
  let start = null;
  let dx = 0;

  item.addEventListener('pointerdown', (e) => {
    if (e.pointerType === 'mouse') return;
    start = { x: e.clientX, y: e.clientY };
    dx = 0;
  });

  item.addEventListener('pointermove', (e) => {
    if (!start) return;
    dx = e.clientX - start.x;
    const vertical = Math.abs(e.clientY - start.y) > Math.abs(dx);
    if (vertical && !item.classList.contains('is-dragging')) { start = null; return; } // let the page scroll
    if (Math.abs(dx) > 8) {
      item.classList.add('is-dragging');
      item.classList.remove('is-returning');
      item.style.transform = `translateX(${(dx * 0.6).toFixed(1)}px) rotate(${(dx / 25).toFixed(2)}deg)`;
    }
  });

  const end = () => {
    if (!start) return;
    start = null;
    if (!item.classList.contains('is-dragging')) return;
    card.dataset.suppressClick = '1';
    setTimeout(() => delete card.dataset.suppressClick, 350);
    if (Math.abs(dx) > FLIP_DISTANCE) toggle(card);
    item.classList.remove('is-dragging');
    item.classList.add('is-returning'); // CSS spring transition
    item.style.transform = '';
  };
  item.addEventListener('pointerup', end);
  item.addEventListener('pointercancel', end);
}

export function initFlipCards() {
  $$('[data-fact]').forEach((card) => {
    card.addEventListener('click', () => {
      if (card.dataset.suppressClick) return; // the tap was the end of a drag
      toggle(card);
    });
    if (!reduceMotion.matches) enableDrag(card);
  });
}
