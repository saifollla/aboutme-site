/**
 * Entry point (loaded as an ES module, no build step).
 * Each module finds its own elements and does nothing if they are not on the page,
 * so the same entry works for every page. The site still works without JavaScript.
 */
import { initMenu } from './modules/menu.js';
import { initScrollSpy } from './modules/scroll-spy.js';
import { initScrollEffects } from './modules/scroll-effects.js';
import { initReveal } from './modules/reveal.js';
import { initSliders } from './modules/slider.js';
import { initMusic } from './modules/music.js';
import { initFlipCards } from './modules/flip-cards.js';
import { initPawTrail } from './modules/paw-trail.js';
import { initForms } from './modules/forms.js';
import { initLightbox } from './modules/lightbox.js';
import { initTabs } from './modules/tabs.js';
import { initStickers } from './modules/stickers.js';

document.documentElement.classList.add('js');

initMenu();
initTabs();
initStickers();
initScrollSpy();
initScrollEffects();
initReveal();
initSliders().forEach((slider) => {
  if (slider.root.hasAttribute('data-music')) initMusic(slider);
});
initFlipCards();
initPawTrail();
initForms();
initLightbox();
