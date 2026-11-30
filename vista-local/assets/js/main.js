const industriesData = [
  {
    tag: "Soluciones",
    title: "Corporativos",
    desc: "Las empresas corporativas internacionales y nacionales encuentran en DMS su aliada en el área de proyectos."
  },
  {
    tag: "Soluciones",
    title: "Gobiernos",
    desc: "DMS trabaja de la mano con entidades gubernamentales, gobiernos locales y municipalidades en diseño y elaboración de proyectos sostenibles."
  },
  {
    tag: "Soluciones",
    title: "Sector Banca",
    desc: "DMS es líder en el mercado nacional en la puesta en funcionamiento de salas con alta tecnología, video walls, y sistemas centralizados de alarmas, integrados en una sola plataforma."
  },
  {
    tag: "Soluciones",
    title: "Sector Educación",
    desc: "El sector Educación contiene el potencial mas alto en desarrollo. Ha sido el sector que ha evolucionado mas lentamente por las restricciones presupuestarias que contiene."
  },
  {
    tag: "Soluciones",
    title: "Sector Médico - Farmacéutico",
    desc: "El Sector Medico y Farmacéutico internacional desarrolla proyectos en sus plantas y cuartos limpios los cuales requieren de una alta preparación."
  },
  {
    tag: "Soluciones",
    title: "Sector Transporte",
    desc: "El Sector Transporte ha requerido un apoyo sustancial en el desarrollo de tecnologías que sustenten su operación."
  }
];

  let currentIndustry = 0;
  let industryTransitionTimer;
  let industryEnterTimer;

  function selectIndustry(index) {
    const data = industriesData[index];
    if (!data) return;

    const display = document.getElementById('industry-display');
    const content = document.getElementById('industry-content');
    const buttons = document.querySelectorAll('#industry-nav .industry-btn');

    // Update navigation immediately so the selected tab responds to the click.
    buttons.forEach((btn, idx) => {
      const dot = btn.querySelector('.rounded-full');
      const isActive = idx === index;
      btn.setAttribute('aria-pressed', String(isActive));
      if (isActive) {
        btn.classList.add('bg-surface-subtle', 'text-primary', 'shadow-sm');
        btn.classList.remove('text-secondary', 'hover:bg-surface-subtle');
        if (dot) dot.classList.add('bg-primary-container');
        if (dot) dot.classList.remove('bg-transparent');
      } else {
        btn.classList.remove('bg-surface-subtle', 'text-primary', 'shadow-sm');
        btn.classList.add('text-secondary', 'hover:bg-surface-subtle');
        if (dot) dot.classList.remove('bg-primary-container');
        if (dot) dot.classList.add('bg-transparent');
      }
    });

    // Clicking the active tab again should not replay the animation.
    if (index === currentIndustry) return;

    const previousIndustry = currentIndustry;
    const movingForward = index > previousIndustry;
    currentIndustry = index;

    const updateContent = () => {
      const tag = document.getElementById('ind-tag');
      const title = document.getElementById('ind-title');
      const desc = document.getElementById('ind-desc');
      if (tag) tag.innerText = data.tag;
      if (title) title.innerText = data.title;
      if (desc) desc.innerText = data.desc;
    };

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!display || !content || reduceMotion) {
      updateContent();
      return;
    }

    // Cancel a previous transition if the visitor clicks through tabs quickly.
    clearTimeout(industryTransitionTimer);
    clearTimeout(industryEnterTimer);
    content.classList.remove(
      'is-leaving-next',
      'is-leaving-prev',
      'is-entering-next',
      'is-entering-prev',
      'is-entered'
    );

    // 1) The current information softly fades/slides out.
    content.classList.add(movingForward ? 'is-leaving-next' : 'is-leaving-prev');

    industryTransitionTimer = window.setTimeout(() => {
      // 2) Change text while it is hidden.
      updateContent();

      content.classList.remove('is-leaving-next', 'is-leaving-prev');
      content.classList.add(movingForward ? 'is-entering-next' : 'is-entering-prev');

      // Force the entering starting state to be painted before animating to rest.
      void content.offsetWidth;

      requestAnimationFrame(() => {
        content.classList.remove('is-entering-next', 'is-entering-prev');
        content.classList.add('is-entered');

        // Remove the helper class once the entrance animation has completed.
        industryEnterTimer = window.setTimeout(() => {
          content.classList.remove('is-entered');
        }, 560);
      });
    }, 200);
  }


// ---------- Navigation ----------
function initNavigation() {
  const header = document.getElementById('site-header');
  const menuButton = document.getElementById('mobile-menu-button');
  const mobileMenu = document.getElementById('mobile-menu');
  const menuIcon = menuButton?.querySelector('.material-symbols-outlined');

  const closeMenu = () => {
    if (!mobileMenu || !menuButton) return;
    mobileMenu.classList.remove('is-open');
    menuButton.setAttribute('aria-expanded', 'false');
    if (menuIcon) menuIcon.textContent = 'menu';
  };

  menuButton?.addEventListener('click', () => {
    const open = mobileMenu.classList.toggle('is-open');
    menuButton.setAttribute('aria-expanded', String(open));
    if (menuIcon) menuIcon.textContent = open ? 'close' : 'menu';
  });

  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', event => {
      const targetId = link.getAttribute('href');
      if (!targetId || targetId === '#') return;
      const target = document.querySelector(targetId);
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      closeMenu();
    });
  });

  const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 12);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  const links = [...document.querySelectorAll('header nav .nav-link[href^="#"]')];
  const sections = links
    .map(link => document.querySelector(link.getAttribute('href')))
    .filter(Boolean);

  if ('IntersectionObserver' in window) {
    const spy = new IntersectionObserver(entries => {
      const visible = entries
        .filter(entry => entry.isIntersecting)
        .sort((a,b) => b.intersectionRatio - a.intersectionRatio)[0];
      if (!visible) return;
      links.forEach(link => {
        const active = link.getAttribute('href') === `#${visible.target.id}`;
        link.classList.toggle('is-active', active);
        if (active) link.setAttribute('aria-current','page');
        else link.removeAttribute('aria-current');
      });
    }, { rootMargin: '-25% 0px -60% 0px', threshold: [0, .15, .35, .6] });
    sections.forEach(section => spy.observe(section));
  }
}

// ---------- Reveal on scroll ----------
// Animate independent content blocks once, not their enclosing sections.
function initReveal() {
  const root = document.documentElement;
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (motion.matches || !('IntersectionObserver' in window)) return;

  const targets = [];
  document.querySelectorAll('main section:not(#inicio)').forEach(section => {
    const wrapper = section.firstElementChild;
    if (!wrapper) return;
    const explicit = [...section.querySelectorAll('.reveal-item')];
    const candidates = new Set(explicit);
    // Preserve the explicit groups in v22. Include unmarked blocks such as
    // the contact call-to-action or an empty news state without nesting them.
    [...wrapper.children].forEach(child => {
      const blocks = child.matches('.grid') ? [...child.children] : [child];
      blocks.forEach(block => {
        if (!block.querySelector('.reveal-item')) candidates.add(block);
      });
    });
    [...candidates].filter(el =>
      !el.closest('[hidden]') &&
      ![...candidates].some(parent => parent !== el && parent.contains(el))
    ).forEach(el => targets.push(el));
  });

  const items = [...new Set(targets)];
  if (!items.length) return;
  const pending = new Set(items);
  let observer;
  const show = (el, delay = 0, instant = false) => {
    if (!pending.delete(el)) return;
    el.style.setProperty('--dms-scroll-delay', delay + 'ms');
    el.classList.toggle('dms-scroll-instant', instant);
    el.classList.add('dms-scroll-shown', 'is-visible');
    observer?.unobserve(el);
  };
  const showAll = () => {
    items.forEach(el => show(el, 0, true));
    root.classList.remove('dms-scroll-ready');
    observer?.disconnect();
  };

  observer = new IntersectionObserver(entries => {
    const entering = entries.filter(entry => entry.isIntersecting && pending.has(entry.target))
      .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top ||
                     a.boundingClientRect.left - b.boundingClientRect.left);
    const interval = window.innerWidth < 768 ? 45 : 65;
    entering.forEach((entry, i) => show(entry.target, Math.min(i * interval, 195)));
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0 });

  // Establish observers before hiding anything; no scroll-time layout scans.
  items.forEach(el => {
    el.classList.add('dms-scroll-item');
    if (el.getBoundingClientRect().bottom <= 0) show(el, 0, true);
    else observer.observe(el);
  });
  document.addEventListener('focusin', event => {
    const item = event.target.closest?.('.dms-scroll-item');
    if (item) {
      item.classList.add('dms-scroll-instant');
      show(item, 0, true);
    }
  });
  const onMotionChange = event => { if (event.matches) showAll(); };
  if (motion.addEventListener) motion.addEventListener('change', onMotionChange);
  else motion.addListener?.(onMotionChange);
  window.addEventListener('pageshow', event => { if (event.persisted) showAll(); });
  root.classList.add('dms-scroll-ready');
}

// ---------- Opening hero: image first, then a single typewriter sequence ----------
function initHeroEntrance() {
  const root = document.documentElement;
  const hero = document.getElementById('inicio');
  const heading = hero?.querySelector('.hero-copy h1');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!heading || motion.matches || document.hidden ||
      (location.hash && location.hash !== '#inicio') ||
      hero.getBoundingClientRect().bottom <= 0) return;

  const original = [...heading.childNodes];
  const originalLabel = heading.getAttribute('aria-label');
  const fragment = document.createDocumentFragment();
  let count = 0;
  // Keep original line breaks, word wrapping and the full heading dimensions.
  // Only glyph opacity changes, never the text container's width or height.
  original.forEach(node => {
    if (node.nodeType !== Node.TEXT_NODE) {
      fragment.appendChild(node.cloneNode(true));
      return;
    }
    node.textContent.split(/(\s+)/).forEach(part => {
      if (!part) return;
      if (/^\s+$/.test(part)) {
        fragment.appendChild(document.createTextNode(part));
        return;
      }
      const word = document.createElement('span');
      word.className = 'dms-hero-word';
      word.setAttribute('aria-hidden', 'true');
      Array.from(part).forEach(character => {
        const letter = document.createElement('span');
        letter.className = 'dms-hero-letter';
        letter.textContent = character;
        letter.style.setProperty('--dms-letter-delay', (340 + count++ * 29) + 'ms');
        word.appendChild(letter);
      });
      fragment.appendChild(word);
    });
  });
  if (!count) return;
  const accessibleTitle = original.map(node => node.nodeName === 'BR' ? ' ' : node.textContent)
    .join('').replace(/\s+/g, ' ').trim();
  const ctaDelay = 340 + (count - 1) * 29 + 220;
  let started = false;
  let finished = false;
  let timer;
  let fallback;
  const finish = () => {
    if (finished) return;
    finished = true;
    clearTimeout(timer);
    clearTimeout(fallback);
    root.classList.remove('dms-hero-motion', 'dms-hero-started');
    heading.replaceChildren(...original);
    if (originalLabel === null) heading.removeAttribute('aria-label');
    else heading.setAttribute('aria-label', originalLabel);
    hero.style.removeProperty('--dms-cta-delay');
    document.removeEventListener('dms:hero-ready', begin);
    document.removeEventListener('focusin', finish);
    document.removeEventListener('pointerdown', finish);
    document.removeEventListener('visibilitychange', onVisibility);
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('pageshow', onPageShow);
    if (motion.removeEventListener) motion.removeEventListener('change', onMotion);
    else motion.removeListener?.(onMotion);
  };
  const begin = () => {
    if (finished || started) return;
    started = true;
    root.classList.add('dms-hero-started');
    timer = window.setTimeout(finish, ctaDelay + 850);
  };
  const onVisibility = () => { if (document.hidden) finish(); };
  const onScroll = () => { if (hero.getBoundingClientRect().bottom < 100) finish(); };
  const onPageShow = event => { if (event.persisted) finish(); };
  const onMotion = event => { if (event.matches) finish(); };

  heading.setAttribute('aria-label', accessibleTitle);
  heading.replaceChildren(fragment);
  hero.style.setProperty('--dms-cta-delay', ctaDelay + 'ms');
  root.classList.add('dms-hero-motion');
  document.addEventListener('focusin', finish);
  document.addEventListener('pointerdown', finish);
  document.addEventListener('visibilitychange', onVisibility);
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('pageshow', onPageShow);
  if (motion.addEventListener) motion.addEventListener('change', onMotion);
  else motion.addListener?.(onMotion);

  // The skeleton releases the first image before the text starts.
  // The independent fallback keeps the page usable if that script fails.
  if (root.classList.contains('dms-skeleton-loading')) {
    document.addEventListener('dms:hero-ready', begin, { once: true });
    fallback = window.setTimeout(begin, 3600);
  } else {
    requestAnimationFrame(begin);
  }
}

// ---------- Hero carousel: 10 seconds ----------
function initHeroCarousel() {
  const slides = [...document.querySelectorAll('.hero-slide')];
  const dots = [...document.querySelectorAll('[data-hero-dot]')];
  const hero = document.getElementById('inicio');
  if (slides.length < 2) return;

  const phoneView = window.matchMedia('(max-width: 767px)');
  let current = 0;
  let timer;

  const show = index => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      const active = i === current;
      slide.classList.toggle('is-active', active);
      slide.setAttribute('aria-hidden', String(!active));
    });
    hero?.classList.toggle('showing-clients', current === 1);
    dots.forEach((dot, i) => {
      dot.classList.toggle('is-active', i === current);
      dot.setAttribute('aria-pressed', String(i === current));
    });
  };

  const stop = () => {
    clearInterval(timer);
    timer = undefined;
  };

  const start = () => {
    stop();
    if (document.hidden) return;
    timer = setInterval(() => show(current + 1), 10000);
  };

  const syncResponsiveMode = () => {
    hero?.classList.remove('hero-static-phone');
    show(current);
    start();
  };

  dots.forEach(dot => dot.addEventListener('click', () => {
    show(Number(dot.dataset.heroDot));
    start();
  }));

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stop();
    else start();
  });

  if (typeof phoneView.addEventListener === 'function') {
    phoneView.addEventListener('change', syncResponsiveMode);
  } else if (typeof phoneView.addListener === 'function') {
    phoneView.addListener(syncResponsiveMode);
  }

  syncResponsiveMode();

}

// ---------- Featured news carousel: 5 seconds ----------
function initFeaturedNewsCarousel() {
  const carousel = document.getElementById('featured-news-carousel');
  const slides = [...document.querySelectorAll('[data-news-slide]')];
  const dots = [...document.querySelectorAll('[data-news-dot]')];
  const prev = document.getElementById('featured-news-prev');
  const next = document.getElementById('featured-news-next');
  if (!carousel || slides.length < 2) return;

  let current = 0;
  let timer;

  const show = index => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      const active = i === current;
      slide.classList.toggle('is-active', active);
      slide.setAttribute('aria-hidden', String(!active));
    });
    dots.forEach((dot, i) => {
      dot.classList.toggle('is-active', i === current);
      dot.setAttribute('aria-pressed', String(i === current));
    });
  };

  const start = () => {
    clearInterval(timer);
    timer = setInterval(() => show(current + 1), 5000);
  };

  prev?.addEventListener('click', () => { show(current - 1); start(); });
  next?.addEventListener('click', () => { show(current + 1); start(); });
  dots.forEach(dot => dot.addEventListener('click', () => { show(Number(dot.dataset.newsDot)); start(); }));

  // Keep auto-rotation but restart cleanly after keyboard/mouse interaction.
  carousel.addEventListener('focusin', () => clearInterval(timer));
  carousel.addEventListener('focusout', start);

  show(0);
  start();
}

// ---------- Startup ----------
function bootDmsHome() {
  // Reveal first so a failure in an unrelated widget can never leave content hidden.
  const initializers = [
    ['reveal', initReveal],
    ['hero-entrance', initHeroEntrance],
    ['navigation', initNavigation],
    ['hero', initHeroCarousel],
    ['news', initFeaturedNewsCarousel],
  ];

  initializers.forEach(([name, fn]) => {
    try {
      fn();
    } catch (error) {
      console.error(`[DMS] Error inicializando ${name}:`, error);
      if (name === 'hero-entrance') {
        document.documentElement.classList.remove('dms-hero-motion', 'dms-hero-started');
      }
      if (name === 'reveal') {
        document.documentElement.classList.remove('dms-reveal-ready', 'dms-scroll-ready');
        document.querySelectorAll('.reveal-section, .reveal-item').forEach(el => el.classList.add('is-visible'));
      }
    }
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootDmsHome, { once: true });
} else {
  bootDmsHome();
}
