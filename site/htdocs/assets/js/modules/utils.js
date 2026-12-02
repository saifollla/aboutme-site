/**
 * Small shared helpers used by every module.
 */

/** First element matching `sel` inside `root` (default: document). */
export const $ = (sel, root = document) => root.querySelector(sel);

/** All elements matching `sel` as a real array. */
export const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

export const clamp = (v, min, max) => Math.max(min, Math.min(max, v));

/** Live "reduce motion" preference (NFR-03). Read `.matches` when you need it. */
export const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/** Runs `fn` at most once per animation frame (for scroll/resize handlers). */
export function rafThrottle(fn) {
  let queued = false;
  return (...args) => {
    if (queued) return;
    queued = true;
    window.requestAnimationFrame(() => { queued = false; fn(...args); });
  };
}

/** localStorage can be blocked (private mode, settings) — never let that break the page. */
export const storage = {
  get(key) {
    try { return window.localStorage.getItem(key); } catch (e) { return null; }
  },
  set(key, value) {
    try { window.localStorage.setItem(key, value); } catch (e) { /* ignore */ }
  },
};

/** Keeps Tab / Shift+Tab inside `container` (menus, dialogs). */
export function trapFocus(event, focusables) {
  if (event.key !== 'Tab' || !focusables.length) return;
  const i = focusables.indexOf(document.activeElement);
  const last = focusables.length - 1;
  if (event.shiftKey && i <= 0) { event.preventDefault(); focusables[last].focus(); }
  else if (!event.shiftKey && i === last) { event.preventDefault(); focusables[0].focus(); }
}
