/* DMS: release the hero as soon as its image is available. */
(() => {
  'use strict';
  const doc = document.documentElement;
  const overlay = document.getElementById('dms-skeleton');
  if (!overlay || !doc.classList.contains('dms-skeleton-loading')) return;
  let ended = false;
  let guard;
  const finish = () => {
    doc.classList.remove('dms-skeleton-loading', 'dms-skeleton-leaving');
    overlay.hidden = true;
    document.dispatchEvent(new Event('dms:hero-ready'));
  };
  const stop = (immediate = false) => {
    if (ended) return;
    ended = true;
    clearTimeout(guard);
    if (immediate) { finish(); return; }
    doc.classList.add('dms-skeleton-leaving');
    window.setTimeout(finish, 320);
  };
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) { stop(true); return; }
  const hero = document.querySelector('.hero-slide[data-slide="0"]');
  guard = window.setTimeout(stop, 1600);
  if (!hero || hero.complete) {
    requestAnimationFrame(() => stop());
  } else {
    hero.addEventListener('load', () => stop(), { once: true });
    hero.addEventListener('error', () => stop(), { once: true });
  }
  window.addEventListener('pageshow', event => { if (event.persisted) stop(true); });
})();
