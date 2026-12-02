/**
 * Accessible tabs (WAI-ARIA "tabs with automatic activation", DD-29).
 * - ← → Home End move between tabs; the tab bar is shown only when JS runs (no-JS = all panels stacked)
 * - any link to #<panel id> (menu, stickers, buttons) — or to an element inside a panel, e.g. #music —
 *   opens that tab and scrolls to it; the URL hash is updated so the Back button works
 * Markup: partials/components/tabs.php
 */
import { $, $$, reduceMotion } from './utils.js';

function initTabGroup(root) {
  const list = $('[data-tablist]', root);
  const tabs = $$('[role="tab"]', root);
  const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));
  if (!list || !tabs.length) return null;

  function select(index, { focus = false } = {}) {
    tabs.forEach((tab, i) => {
      const active = i === index;
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
      panels[i].hidden = !active;
    });
    if (focus) tabs[index].focus();
    // sliders/timelines inside a newly visible panel need to measure themselves again
    window.dispatchEvent(new Event('resize'));
    root.dispatchEvent(new CustomEvent('tabchange', { detail: { id: panels[index].id } }));
  }

  tabs.forEach((tab, i) => {
    tab.addEventListener('click', () => {
      select(i);
      history.replaceState(null, '', `#${panels[i].id}`);
    });
    tab.addEventListener('keydown', (e) => {
      const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 };
      if (!(e.key in keys)) return;
      e.preventDefault();
      select((keys[e.key] + tabs.length) % tabs.length, { focus: true });
      history.replaceState(null, '', `#${panels[tabs.findIndex((t) => t.getAttribute('aria-selected') === 'true')].id}`);
    });
  });

  list.hidden = false;
  root.classList.add('tabs--ready');
  select(0);

  return {
    root,
    /** Opens the tab that contains element `el`; returns true if it did. */
    reveal(el) {
      const i = panels.findIndex((p) => p === el || p.contains(el));
      if (i === -1) return false;
      select(i);
      return true;
    },
  };
}

export function initTabs() {
  const groups = $$('[data-tabs]').map(initTabGroup).filter(Boolean);
  if (!groups.length) return;

  /** Open the tab for #hash (if any) and scroll to it. */
  function openFromHash(hash, smooth) {
    const id = decodeURIComponent((hash || '').slice(1));
    const target = id && document.getElementById(id);
    if (!target) return false;
    const group = groups.find((g) => g.reveal(target));
    if (!group) return false;
    const scrollTo = target.getAttribute('role') === 'tabpanel' ? group.root : target;
    scrollTo.scrollIntoView({ behavior: smooth && !reduceMotion.matches ? 'smooth' : 'auto', block: 'start' });
    return true;
  }

  // Links to a panel (or into a panel) anywhere on the page
  document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href^="#"]');
    if (!link || e.defaultPrevented || e.metaKey || e.ctrlKey) return;
    const hash = link.getAttribute('href');
    if (hash.length < 2) return;
    if (openFromHash(hash, true)) {
      e.preventDefault();
      history.pushState(null, '', hash);
    }
  });

  window.addEventListener('hashchange', () => openFromHash(location.hash, true));
  window.addEventListener('popstate', () => openFromHash(location.hash, false));
  if (location.hash) openFromHash(location.hash, false);
}
