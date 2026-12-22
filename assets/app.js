(() => {
  'use strict';

  const doc = document;
  const root = doc.documentElement;
  root.classList.add('js');

  const $ = (selector, scope = doc) => scope.querySelector(selector);
  const $$ = (selector, scope = doc) => Array.from(scope.querySelectorAll(selector));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const supportsIO = 'IntersectionObserver' in window;

  /* ---------------------------------------------------------------
     Header, scroll progress, back-to-top
  --------------------------------------------------------------- */
  const header = $('[data-header]');
  const progressBar = $('[data-scroll-progress]');
  const toTop = $('[data-to-top]');
  let scrollTicking = false;

  const onScroll = () => {
    const top = window.scrollY || root.scrollTop || 0;

    if (header) header.classList.toggle('is-scrolled', top > 24);

    if (progressBar) {
      const max = root.scrollHeight - window.innerHeight;
      const ratio = max > 0 ? Math.min(1, Math.max(0, top / max)) : 0;
      progressBar.style.transform = `scaleX(${ratio})`;
    }

    if (toTop) toTop.classList.toggle('is-visible', top > 680);
    scrollTicking = false;
  };

  window.addEventListener('scroll', () => {
    if (!scrollTicking) {
      window.requestAnimationFrame(onScroll);
      scrollTicking = true;
    }
  }, { passive: true });
  onScroll();

  if (toTop) {
    toTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
  }

  /* ---------------------------------------------------------------
     Mobile navigation drawer
  --------------------------------------------------------------- */
  const navToggle = $('[data-nav-toggle]');
  const navDrawer = $('#mobileNav');
  const navBackdrop = $('[data-nav-backdrop]');
  const navClose = $('[data-nav-close]');
  let navLastFocus = null;

  const openNav = () => {
    if (!navDrawer) return;
    navLastFocus = doc.activeElement;
    doc.body.classList.add('menu-open');
    navDrawer.classList.add('is-open');
    navDrawer.removeAttribute('inert');
    navDrawer.setAttribute('aria-hidden', 'false');
    if (navBackdrop) navBackdrop.classList.add('is-open');
    if (navToggle) {
      navToggle.setAttribute('aria-expanded', 'true');
      navToggle.setAttribute('aria-label', 'Tutup menu navigasi');
    }
    window.setTimeout(() => {
      if (navClose) navClose.focus();
    }, 60);
  };

  const closeNav = (restoreFocus = true) => {
    if (!navDrawer || !navDrawer.classList.contains('is-open')) return;
    doc.body.classList.remove('menu-open');
    navDrawer.classList.remove('is-open');
    navDrawer.setAttribute('inert', '');
    navDrawer.setAttribute('aria-hidden', 'true');
    if (navBackdrop) navBackdrop.classList.remove('is-open');
    if (navToggle) {
      navToggle.setAttribute('aria-expanded', 'false');
      navToggle.setAttribute('aria-label', 'Buka menu navigasi');
    }
    if (restoreFocus) {
      if (navToggle) navToggle.focus();
      else if (navLastFocus && typeof navLastFocus.focus === 'function') navLastFocus.focus();
    }
  };

  if (navToggle && navDrawer) {
    navToggle.addEventListener('click', () => {
      if (navDrawer.classList.contains('is-open')) closeNav();
      else openNav();
    });
    if (navClose) navClose.addEventListener('click', () => closeNav());
    if (navBackdrop) navBackdrop.addEventListener('click', () => closeNav());
    $$('a', navDrawer).forEach((link) => {
      link.addEventListener('click', () => closeNav(false));
    });
  }

  /* ---------------------------------------------------------------
     Admin sidebar drawer
  --------------------------------------------------------------- */
  const adminOpen = $('[data-admin-open]');
  const adminClose = $('[data-admin-close]');
  const adminOverlay = $('[data-admin-overlay]');
  const adminSidebar = $('#adminSidebar');
  const adminMobileMq = window.matchMedia('(max-width: 1024px)');

  const setAdminSidebarInert = (inert) => {
    if (!adminSidebar) return;
    if (inert) {
      adminSidebar.setAttribute('inert', '');
      adminSidebar.setAttribute('aria-hidden', 'true');
    } else {
      adminSidebar.removeAttribute('inert');
      adminSidebar.removeAttribute('aria-hidden');
    }
  };

  const syncAdminSidebarMode = () => {
    if (!adminSidebar) return;
    const isOpen = doc.body.classList.contains('sidebar-open');
    setAdminSidebarInert(adminMobileMq.matches && !isOpen);
  };

  const openAdminSidebar = () => {
    setAdminSidebarInert(false);
    doc.body.classList.add('sidebar-open');
    if (adminOpen) adminOpen.setAttribute('aria-expanded', 'true');
    window.setTimeout(() => {
      if (adminClose) adminClose.focus();
    }, 60);
  };

  const closeAdminSidebar = (restoreFocus = true) => {
    if (!doc.body.classList.contains('sidebar-open')) return;
    doc.body.classList.remove('sidebar-open');
    syncAdminSidebarMode();
    if (adminOpen) {
      adminOpen.setAttribute('aria-expanded', 'false');
      if (restoreFocus) adminOpen.focus();
    }
  };

  if (adminOpen && adminSidebar) {
    syncAdminSidebarMode();
    adminOpen.addEventListener('click', openAdminSidebar);
    if (adminClose) adminClose.addEventListener('click', () => closeAdminSidebar());
    if (adminOverlay) adminOverlay.addEventListener('click', () => closeAdminSidebar());
  }

  doc.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeNav();
      closeAdminSidebar();
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 980) closeNav(false);
    if (window.innerWidth > 1024) closeAdminSidebar(false);
    syncAdminSidebarMode();
  });

  /* ---------------------------------------------------------------
     Reveal on scroll
  --------------------------------------------------------------- */
  const revealEls = $$('[data-reveal]');
  if (revealEls.length) {
    if (!supportsIO || reduceMotion) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1, rootMargin: '0px 0px -36px 0px' });

      revealEls.forEach((el) => revealObserver.observe(el));
    }
  }

  /* ---------------------------------------------------------------
     Active navigation link
  --------------------------------------------------------------- */
  const navLinks = $$('[data-nav-link]');
  const navSections = navLinks
    .map((link) => {
      const id = link.getAttribute('href');
      return id && id.startsWith('#') ? doc.querySelector(id) : null;
    })
    .filter(Boolean);

  if (navSections.length && supportsIO) {
    const setActive = (id) => {
      navLinks.forEach((link) => {
        link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
      });
    };

    const sectionObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) setActive(entry.target.id);
      });
    }, { rootMargin: '-38% 0px -55% 0px', threshold: 0 });

    navSections.forEach((section) => sectionObserver.observe(section));
  }

  /* ---------------------------------------------------------------
     Animated counters
  --------------------------------------------------------------- */
  const counters = $$('[data-count]');

  const animateCounter = (el) => {
    if (el.dataset.counted === '1') return;
    el.dataset.counted = '1';

    const target = parseFloat(el.dataset.count);
    const prefix = el.dataset.countPrefix || '';
    const suffix = el.dataset.countSuffix || '';
    if (!Number.isFinite(target)) return;

    const format = (value) => `${prefix}${Math.round(value).toLocaleString('id-ID')}${suffix}`;

    if (reduceMotion) {
      el.textContent = format(target);
      return;
    }

    const duration = parseInt(el.dataset.countDuration || '1300', 10);
    const startTime = performance.now();

    const tick = (now) => {
      const progress = Math.min(1, (now - startTime) / duration);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = format(target * eased);
      if (progress < 1) window.requestAnimationFrame(tick);
      else el.textContent = format(target);
    };

    el.textContent = format(0);
    window.requestAnimationFrame(tick);
  };

  if (counters.length) {
    if (!supportsIO || reduceMotion) {
      // Biarkan nilai akhir statis tetap tampil.
    } else {
      const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.45 });

      counters.forEach((el) => counterObserver.observe(el));
    }
  }

  /* ---------------------------------------------------------------
     Spotlight hover untuk kartu gelap
  --------------------------------------------------------------- */
  const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (canHover && !reduceMotion) {
    $$('[data-spotlight]').forEach((card) => {
      card.addEventListener('pointermove', (event) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
        card.style.setProperty('--my', `${event.clientY - rect.top}px`);
      });
    });
  }

  /* ---------------------------------------------------------------
     Formulir pendaftaran: progress + loading state
  --------------------------------------------------------------- */
  const regForm = $('[data-registration-form]');
  if (regForm) {
    const requiredFields = $$('[required]', regForm);
    const progressLabel = $('[data-progress-label]');
    const progressFill = $('[data-progress-fill]');
    const progressBarEl = $('[data-progress-bar]');
    const submitBtn = $('.btn-submit', regForm);
    const submitLabel = submitBtn ? $('.btn-label', submitBtn) : null;

    const updateProgress = () => {
      let completed = 0;
      requiredFields.forEach((field) => {
        if (field.type === 'checkbox') {
          if (field.checked) completed += 1;
        } else if (String(field.value || '').trim() !== '') {
          completed += 1;
        }
      });

      const percent = requiredFields.length
        ? Math.round((completed / requiredFields.length) * 100)
        : 0;

      if (progressLabel) progressLabel.textContent = `${percent}%`;
      if (progressFill) progressFill.style.transform = `scaleX(${percent / 100})`;
      if (progressBarEl) progressBarEl.setAttribute('aria-valuenow', String(percent));
    };

    regForm.addEventListener('input', updateProgress);
    regForm.addEventListener('change', updateProgress);
    updateProgress();

    const setIdleState = () => {
      if (!submitBtn) return;
      submitBtn.classList.remove('is-loading');
      submitBtn.disabled = false;
      submitBtn.removeAttribute('aria-busy');
      regForm.removeAttribute('aria-busy');
      if (submitLabel) {
        submitLabel.textContent = submitLabel.dataset.idleText || 'Kirim Pendaftaran';
      }
    };

    regForm.addEventListener('submit', () => {
      if (!submitBtn) return;
      if (submitLabel && !submitLabel.dataset.idleText) {
        submitLabel.dataset.idleText = submitLabel.textContent.trim();
      }
      if (submitLabel) submitLabel.textContent = 'Mengirim data...';
      submitBtn.classList.add('is-loading');
      submitBtn.setAttribute('aria-busy', 'true');
      regForm.setAttribute('aria-busy', 'true');
      // Tunda disabled satu tick agar proses submit tetap berjalan normal.
      window.setTimeout(() => { submitBtn.disabled = true; }, 0);
    });

    window.addEventListener('pageshow', () => {
      setIdleState();
      updateProgress();
    });
  }

  /* ---------------------------------------------------------------
     Salin nomor pendaftaran
  --------------------------------------------------------------- */
  $$('[data-copy-target]').forEach((button) => {
    button.addEventListener('click', async () => {
      const target = doc.getElementById(button.dataset.copyTarget);
      if (!target) return;
      const text = target.textContent.trim();
      let copied = false;

      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(text);
          copied = true;
        }
      } catch (error) {
        copied = false;
      }

      if (!copied) {
        try {
          const range = doc.createRange();
          range.selectNodeContents(target);
          const selection = window.getSelection();
          selection.removeAllRanges();
          selection.addRange(range);
          copied = doc.execCommand('copy');
          selection.removeAllRanges();
        } catch (error) {
          copied = false;
        }
      }

      const label = $('[data-copy-label]', button);
      if (label) {
        if (!label.dataset.idleText) label.dataset.idleText = label.textContent.trim();
        label.textContent = copied ? 'Nomor tersalin!' : 'Salin manual';
        button.classList.toggle('is-copied', copied);
        window.clearTimeout(button._copyTimer);
        button._copyTimer = window.setTimeout(() => {
          label.textContent = label.dataset.idleText;
          button.classList.remove('is-copied');
        }, 2300);
      }
    });
  });

  /* ---------------------------------------------------------------
     Tampilkan / sembunyikan password (login admin)
  --------------------------------------------------------------- */
  $$('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
      const input = doc.getElementById(button.dataset.togglePassword);
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.classList.toggle('is-visible', show);
      button.setAttribute('aria-pressed', String(show));
      button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
      input.focus({ preventScroll: true });
    });
  });
})();
