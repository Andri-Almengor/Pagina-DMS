/* Skeleton: se muestra solo durante el arranque y se retira cuando el primer hero está listo. */
(() => {
  'use strict';
  const doc = document.documentElement;
  const overlay = document.getElementById('dms-skeleton');
  if (!overlay || !doc.classList.contains('dms-skeleton-loading')) return;
  let ended = false;
  const stop = () => {
    if (ended) return;
    ended = true;
    doc.classList.add('dms-skeleton-leaving');
    // Libera la interacción antes de terminar de desvanecer la silueta.
    window.setTimeout(() => {
      doc.classList.remove('dms-skeleton-loading', 'dms-skeleton-leaving');
      overlay.hidden = true;
    }, 650);
  };
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) { stop(); return; }
  const hero = document.querySelector('.hero-slide[data-slide="0"]');
  const imageReady = hero && hero.complete && hero.naturalWidth ? Promise.resolve() :
    new Promise(resolve => {
      if (!hero) return resolve();
      hero.addEventListener('load', resolve, { once: true });
      hero.addEventListener('error', resolve, { once: true });
    });
  const fontReady = document.fonts?.ready || Promise.resolve();
  const guard = new Promise(resolve => window.setTimeout(resolve, 1900));
  Promise.race([Promise.all([imageReady, fontReady]), guard]).then(() => requestAnimationFrame(stop));
  window.addEventListener('pageshow', event => { if (event.persisted) stop(); });
})();
