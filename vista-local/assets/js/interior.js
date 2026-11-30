(() => {
  const root = document.documentElement;
  root.classList.add('dms-interior-reveal-ready');

  const menuButton = document.getElementById('dms-interior-menu-button');
  const mobileMenu = document.getElementById('dms-interior-mobile-menu');
  const icon = menuButton?.querySelector('.material-symbols-outlined');

  const closeMenu = () => {
    if (!menuButton || !mobileMenu) return;
    mobileMenu.classList.remove('is-open');
    menuButton.setAttribute('aria-expanded', 'false');
    if (icon) icon.textContent = 'menu';
  };

  menuButton?.addEventListener('click', () => {
    if (!mobileMenu) return;
    const open = mobileMenu.classList.toggle('is-open');
    menuButton.setAttribute('aria-expanded', String(open));
    if (icon) icon.textContent = open ? 'close' : 'menu';
  });

  mobileMenu?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
  window.addEventListener('resize', () => { if (window.innerWidth >= 1100) closeMenu(); }, { passive: true });

  const header = document.getElementById('dms-interior-header');
  const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 12);
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  // Shared floating back-to-top control (Home and all interior pages).
  if (!document.getElementById('dms-back-to-top')) {
    const backToTop = document.createElement('button');
    backToTop.id = 'dms-back-to-top';
    backToTop.className = 'dms-back-to-top';
    backToTop.type = 'button';
    backToTop.setAttribute('aria-label', 'Volver arriba');
    backToTop.title = 'Volver arriba';
    backToTop.tabIndex = -1;
    backToTop.setAttribute('aria-hidden', 'true');
    backToTop.innerHTML = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>';
    document.body.appendChild(backToTop);

    let scheduled = false;
    let visible = false;
    const updateBackToTop = () => {
      scheduled = false;
      const next = window.scrollY > 360;
      if (next === visible) return;
      visible = next;
      if (!visible && document.activeElement === backToTop) {
        header?.querySelector('.dms-interior-brand')?.focus({ preventScroll: true });
      }
      backToTop.classList.toggle('is-visible', visible);
      backToTop.tabIndex = visible ? 0 : -1;
      if (visible) backToTop.removeAttribute('aria-hidden');
      else backToTop.setAttribute('aria-hidden', 'true');
    };
    const scheduleBackToTop = () => {
      if (scheduled) return;
      scheduled = true;
      window.requestAnimationFrame(updateBackToTop);
    };
    backToTop.addEventListener('click', () => {
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      header?.querySelector('.dms-interior-brand')?.focus({ preventScroll: true });
      window.scrollTo({ top: 0, behavior: reduced ? 'instant' : 'smooth' });
    });
    window.addEventListener('scroll', scheduleBackToTop, { passive: true });
    window.addEventListener('pageshow', scheduleBackToTop);
    updateBackToTop();
  }

  // Contact Form 7 can preserve an older field order where the submit button
  // appears before Teléfono/Mensaje. Reorder only the rendered DOM so the
  // WordPress form configuration, mail recipients, AJAX and validation remain
  // untouched. The submit action is placed immediately after Mensaje.
  document.querySelectorAll('.dms-contact-stitch-form-card .wpcf7 form').forEach(form => {
    const textarea = form.querySelector('textarea');
    const submit = form.querySelector('input[type="submit"], button[type="submit"]');
    if (!textarea || !submit) return;

    const messageRow = textarea.closest('p') || textarea.closest('label') || textarea.parentElement;
    const submitRow = submit.closest('p') || submit.parentElement;
    if (!messageRow || !submitRow || messageRow === submitRow) return;

    messageRow.insertAdjacentElement('afterend', submitRow);
    submitRow.classList.add('dms-cf7-submit-row');
  });

  document.querySelectorAll('[data-password-toggle]').forEach(button => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.passwordToggle || '');
      if (!input) return;
      const showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      button.setAttribute('aria-label', showing ? 'Mostrar contraseña' : 'Ocultar contraseña');
      const toggleIcon = button.querySelector('.material-symbols-outlined');
      if (toggleIcon) toggleIcon.textContent = showing ? 'visibility' : 'visibility_off';
    });
  });

  // Google Maps is non-interactive by default so the embedded iframe cannot
  // capture wheel/touchpad scrolling while the visitor moves through Contact.
  // A deliberate click enables interaction with the map.
  document.querySelectorAll('[data-map-enable]').forEach(button => {
    button.addEventListener('click', () => {
      const frame = button.closest('.dms-contact-map-frame');
      if (!frame) return;
      const active = frame.classList.toggle('is-interactive');
      button.setAttribute('aria-pressed', String(active));
      const label = button.querySelector('span:last-child');
      const mapIcon = button.querySelector('.material-symbols-outlined');
      if (label) label.textContent = active ? 'Mapa activo' : 'Interactuar con el mapa';
      if (mapIcon) mapIcon.textContent = active ? 'pan_tool' : 'touch_app';
    });
  });

  const revealItems = [...document.querySelectorAll('.dms-reveal, .dms-reveal-item')];
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (reduceMotion || !('IntersectionObserver' in window)) {
    revealItems.forEach(item => item.classList.add('is-visible'));
  } else {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -12% 0px', threshold: 0.04 });

    revealItems.forEach((item, index) => {
      if (item.classList.contains('dms-reveal-item')) item.style.transitionDelay = `${Math.min((index % 6) * 85, 340)}ms`;
      observer.observe(item);
    });
  }
})();
