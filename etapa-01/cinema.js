/* DMS — Etapa 1: intro cinematográfica opcional sobre el carrusel v22 */
(() => {
  'use strict';
  const html = document.documentElement;
  const video = document.getElementById('dms-cinema-video');
  const curtain = document.getElementById('dms-cinema');
  const skip = document.getElementById('dms-cinema-skip');
  if (!video || !curtain || !html.classList.contains('dms-cinema-start')) return;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  let closing = false;
  let timer;
  let touchStart = null;
  function unbind() {
    window.removeEventListener('wheel', wheel);
    window.removeEventListener('keydown', key);
    window.removeEventListener('touchstart', touchBegin);
    window.removeEventListener('touchmove', touchMove);
  }
  function finish(interrupted = false) {
    if (closing) return;
    closing = true;
    clearTimeout(timer);
    html.classList.add('dms-cinema-reveal');
    if (interrupted) html.classList.add('dms-cinema-interrupted');
    video.pause();
    window.scrollTo({top: 0, behavior: 'instant'});
    setTimeout(() => {
      html.classList.remove('dms-cinema-start', 'dms-cinema-reveal', 'dms-cinema-interrupted');
      curtain.hidden = true;
      document.dispatchEvent(new CustomEvent('dms:intro-finished'));
      unbind();
    }, interrupted ? 760 : 1480);
  }
  function wheel(e) {
    if (closing) return;
    if (e.cancelable) e.preventDefault();
    finish(true);
  }
  function key(e) {
    if (!['ArrowUp','ArrowDown','PageUp','PageDown','Home','End',' ','Escape'].includes(e.key)) return;
    if (e.cancelable) e.preventDefault();
    finish(true);
  }
  function touchBegin(e) { touchStart = e.touches?.[0]?.clientY ?? null; }
  function touchMove(e) {
    const y = e.touches?.[0]?.clientY;
    if (touchStart !== null && typeof y === 'number' && Math.abs(touchStart - y) > 14) {
      if (e.cancelable) e.preventDefault();
      finish(true);
    }
  }
  window.addEventListener('wheel', wheel, {passive:false});
  window.addEventListener('keydown', key);
  window.addEventListener('touchstart', touchBegin, {passive:true});
  window.addEventListener('touchmove', touchMove, {passive:false});
  skip?.addEventListener('click', () => finish(true));
  reduce.addEventListener?.('change', () => { if (reduce.matches) finish(true); });
  const src = video.querySelector('source[data-src]');
  if (reduce.matches || navigator.connection?.saveData || !src) {
    finish(true);
    return;
  }
  video.muted = true;
  video.playsInline = true;
  if (matchMedia('(max-width: 767px)').matches && video.dataset.mobilePoster) {
    video.poster = video.dataset.mobilePoster;
  }
  video.addEventListener('timeupdate', () => { if (video.currentTime >= 5) finish(); });
  video.addEventListener('error', () => finish(true), {once:true});
  video.addEventListener('ended', () => finish(), {once:true});
  src.src = src.dataset.src;
  video.load();
  video.play()?.catch(() => finish(true));
  timer = setTimeout(() => finish(), 7600);
})();