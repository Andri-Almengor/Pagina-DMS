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
// Progressive enhancement: content is visible by default. Only after this
// function starts successfully do we enable the hidden entrance state. This
// prevents a JS/cache error from leaving the entire Home invisible.
function initReveal() {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const sections = [...document.querySelectorAll('main section:not(#inicio)')];

  // Build reveal groups section-by-section. Instead of fading an entire large
  // section at once, reveal its meaningful blocks in a gentle local sequence.
  const targets = [];

  sections.forEach(section => {
    section.classList.add('reveal-section');

    const wrapper = section.firstElementChild;
    let candidates = [];

    if (wrapper) {
      // First-level content blocks: headings, narrative rows, carousels, etc.
      [...wrapper.children].forEach(child => {
        if (child.matches('.grid')) {
          candidates.push(...child.children);
        } else {
          candidates.push(child);
        }
      });
    }

    // Cards nested in grids are intentionally included even when the section
    // has another outer layout wrapper. Duplicates are removed below.
    candidates.push(...section.querySelectorAll(
      '.grid > *, .partner-card, #featured-news-carousel, .industry-display, .industry-nav, .dms-home-contact-cta__inner > *'
    ));

    candidates = [...new Set(candidates)].filter(el =>
      el && el !== wrapper && !el.closest('[hidden]')
    );

    // If a section has no useful children, animate the section itself.
    if (!candidates.length) candidates = [section];

    candidates.forEach((el, index) => {
      el.classList.add('reveal-item');
      // Local stagger per section. Long enough to read as intentional, but
      // capped so a large grid never feels slow.
      const delay = Math.min(index * 90, 360);
      el.style.setProperty('--reveal-delay', `${delay}ms`);
      targets.push(el);
    });
  });

  const uniqueTargets = [...new Set(targets)];
  if (!uniqueTargets.length) return;

  if (prefersReducedMotion) {
    uniqueTargets.forEach(el => el.classList.add('is-visible'));
    return;
  }

  // Content is visible by default. Only now that JS is alive do we activate
  // the entrance state. We deliberately wait two animation frames before
  // revealing anything so the browser paints the hidden state first; this is
  // what prevents elements already near the viewport from snapping in.
  document.documentElement.classList.add('dms-reveal-ready');

  const reveal = el => {
    if (!el || el.classList.contains('is-visible')) return;
    el.classList.add('is-visible');
  };

  const revealInViewport = () => {
    const trigger = window.innerHeight * 0.88;
    uniqueTargets.forEach(el => {
      if (el.classList.contains('is-visible')) return;
      const rect = el.getBoundingClientRect();
      if (rect.top <= trigger && rect.bottom >= 0) reveal(el);
    });
  };

  let observer = null;
  let raf = 0;
  const scheduleCheck = () => {
    if (raf) return;
    raf = requestAnimationFrame(() => {
      raf = 0;
      revealInViewport();
    });
  };

  const startObservers = () => {
    if ('IntersectionObserver' in window) {
      observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (!entry.isIntersecting) return;
          reveal(entry.target);
          observer.unobserve(entry.target);
        });
      }, {
        rootMargin: '0px 0px -12% 0px',
        threshold: [0.02, 0.08, 0.18]
      });

      uniqueTargets.forEach(el => observer.observe(el));
    }

    revealInViewport();
  };

  window.addEventListener('scroll', scheduleCheck, { passive: true });
  window.addEventListener('resize', scheduleCheck, { passive: true });
  window.addEventListener('pageshow', scheduleCheck, { passive: true });

  requestAnimationFrame(() => {
    requestAnimationFrame(startObservers);
  });

  // Defensive checks for image/font/layout shifts after first paint.
  window.setTimeout(revealInViewport, 350);
  window.setTimeout(revealInViewport, 950);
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
    ['navigation', initNavigation],
    ['hero', initHeroCarousel],
    ['news', initFeaturedNewsCarousel],
  ];

  initializers.forEach(([name, fn]) => {
    try {
      fn();
    } catch (error) {
      console.error(`[DMS] Error inicializando ${name}:`, error);
      if (name === 'reveal') {
        document.documentElement.classList.remove('dms-reveal-ready');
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
