/* Humeen - Neuros-Blue Interactive Controls */
document.addEventListener('DOMContentLoaded', () => {
  const sidepanel = document.getElementById('hbSidepanel');
  const sidepanelBackdrop = document.getElementById('hbSidepanelBackdrop');
  const gridTrigger = document.getElementById('hbGridTrigger');
  const sidepanelClose = document.getElementById('hbSidepanelClose');
  function toggleSidepanel(open) {
    if (!sidepanel || !sidepanelBackdrop) return;
    sidepanel.classList.toggle('open', open);
    sidepanelBackdrop.classList.toggle('open', open);
  }
  if (gridTrigger) gridTrigger.addEventListener('click', () => toggleSidepanel(true));
  if (sidepanelClose) sidepanelClose.addEventListener('click', () => toggleSidepanel(false));
  if (sidepanelBackdrop) sidepanelBackdrop.addEventListener('click', () => toggleSidepanel(false));

  const searchOverlay = document.getElementById('hbSearchOverlay');
  const searchOpen = document.getElementById('hbSearchOpen');
  const searchClose = document.getElementById('hbSearchClose');
  const searchInput = document.getElementById('hbSearchInput');
  if (searchOpen && searchOverlay) {
    searchOpen.addEventListener('click', () => {
      searchOverlay.classList.add('open');
      if (searchInput) setTimeout(() => searchInput.focus(), 150);
    });
  }
  if (searchClose && searchOverlay) {
    searchClose.addEventListener('click', () => searchOverlay.classList.remove('open'));
  }

  const mobileDrawer = document.getElementById('hbMobileDrawer');
  const mobileToggle = document.getElementById('hbMobileToggle');
  const mobileClose = document.getElementById('hbMobileClose');
  if (mobileToggle && mobileDrawer) mobileToggle.addEventListener('click', () => mobileDrawer.classList.add('open'));
  if (mobileClose && mobileDrawer) mobileClose.addEventListener('click', () => mobileDrawer.classList.remove('open'));

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (searchOverlay) searchOverlay.classList.remove('open');
      toggleSidepanel(false);
      if (mobileDrawer) mobileDrawer.classList.remove('open');
    }
  });

  const promptInput = document.getElementById('hbPromptInput');
  document.querySelectorAll('.hb-chip[data-prompt]').forEach((chip) => {
    chip.addEventListener('click', () => {
      if (promptInput) {
        promptInput.value = chip.getAttribute('data-prompt') || '';
        promptInput.focus();
      }
    });
  });

  const faqItems = document.querySelectorAll('.hb-faq-item');
  faqItems.forEach((item) => {
    const trigger = item.querySelector('.hb-faq-trigger');
    if (!trigger) return;
    trigger.addEventListener('click', () => {
      const isOpen = item.classList.contains('open');
      faqItems.forEach((other) => other.classList.remove('open'));
      if (!isOpen) item.classList.add('open');
    });
  });

  const headerEl = document.querySelector('.hb-header');
  const scrollTopBtn = document.getElementById('hbScrollTop');
  window.addEventListener('scroll', () => {
    if (headerEl) headerEl.classList.toggle('scrolled', window.scrollY > 40);
    if (scrollTopBtn) scrollTopBtn.classList.toggle('visible', window.scrollY > 360);
  });
  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  const revealTargets = document.querySelectorAll('.hb-section-header, .hb-feature-card, .hb-step-item, .hb-gallery-item, .hb-faq-item, .hb-blog-card, .hb-about-emblem, .hb-about-content, .hb-prefooter, .hb-footer-grid > div, .hb-reveal');
  revealTargets.forEach((el) => el.classList.add('hb-reveal'));
  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); obs.unobserve(e.target); }
      });
    }, { threshold: 0.14 });
    revealTargets.forEach((el) => obs.observe(el));
  } else {
    revealTargets.forEach((el) => el.classList.add('is-visible'));
  }

  const torchCards = document.querySelectorAll('.hb-mosaic-card, .hb-feature-card, .hb-gallery-item, .hb-blog-card, .hb-prefooter');
  if (torchCards.length) {
    document.addEventListener('mousemove', (e) => {
      torchCards.forEach((card) => {
        const r = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${e.clientX - r.left}px`);
        card.style.setProperty('--my', `${e.clientY - r.top}px`);
      });
    });
  }

  document.querySelectorAll('.hb-btn-grad, .hb-prompt-bar, .hb-prompt-submit, .hb-chip').forEach((btn) => {
    btn.addEventListener('mousemove', (e) => {
      const r = btn.getBoundingClientRect();
      const nx = (e.clientX - r.left) / r.width - 0.5;
      const ny = (e.clientY - r.top) / r.height - 0.5;
      btn.style.transform = `perspective(600px) rotateX(${(-ny * 14).toFixed(2)}deg) rotateY(${(nx * 14).toFixed(2)}deg) translateY(-2px)`;
    });
    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });

  // Custom Trailing Blue Mouse Cursor
  const cOuter = document.createElement('div');
  const cInner = document.createElement('div');
  cOuter.className = 'hb-cursor-outer';
  cInner.className = 'hb-cursor-inner';
  document.body.appendChild(cOuter);
  document.body.appendChild(cInner);

  let mx = -100, my = -100, ox = -100, oy = -100;
  document.addEventListener('mousemove', (e) => {
    mx = e.clientX; my = e.clientY;
    cInner.style.left = `${mx}px`;
    cInner.style.top = `${my}px`;
  });
  (function loopCursor() {
    ox += (mx - ox) * 0.16;
    oy += (my - oy) * 0.16;
    cOuter.style.left = `${ox}px`;
    cOuter.style.top = `${oy}px`;
    requestAnimationFrame(loopCursor);
  })();
  document.querySelectorAll('a, button, .hb-chip, .hb-btn-grad, .hb-prompt-submit').forEach((el) => {
    el.addEventListener('mouseenter', () => { cOuter.classList.add('is-hover'); cInner.classList.add('is-hover'); });
    el.addEventListener('mouseleave', () => { cOuter.classList.remove('is-hover'); cInner.classList.remove('is-hover'); });
  });
});


/* ==========================================================================
   Staggered One-by-One Reveal & Section-Edge Scroll Physics
   ========================================================================== */
(function () {
    // 1. Tag child elements inside sections for one-by-one staggered reveal
    const sections = document.querySelectorAll('section, footer');
    sections.forEach((sec) => {
        if (sec.classList.contains('hb-hero')) return;
        const targets = sec.querySelectorAll('h2, h3, p, .hb-feature-card, .hb-step, .hb-faq-item, .hb-blog-card, .hb-btn-grad, .hb-book-erp-card, .hb-footer-grid > div');
        targets.forEach((el, idx) => {
            el.classList.add('hb-reveal-item');
            el.dataset.staggerIdx = String(Math.min(idx, 8));
        });
    });

    const staggerObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const idx = parseInt(el.dataset.staggerIdx || '0', 10);
            const delayMs = 250 + idx * 160;
            setTimeout(() => {
                el.classList.add('is-visible');
            }, delayMs);
            staggerObserver.unobserve(el);
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.hb-reveal-item').forEach((el) => staggerObserver.observe(el));

    // 2. Subtle section-edge resistance + smooth glide (non-blocking)
    let isTouchOrReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches || ('ontouchstart' in window);
    if (!isTouchOrReduced) {
        let targetY = window.scrollY;
        let currentY = window.scrollY;
        let rafId = null;

        function animateScroll() {
            const diff = targetY - currentY;
            if (Math.abs(diff) < 0.5) {
                currentY = targetY;
                window.scrollTo(0, currentY);
                rafId = null;
                return;
            }
            // Slight resistance near section boundaries, faster glide in between
            currentY += diff * 0.11;
            window.scrollTo(0, currentY);
            rafId = requestAnimationFrame(animateScroll);
        }

        window.addEventListener('wheel', (e) => {
            const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
            // Subtle edge damping when approaching a section top
            const nearEdge = Array.from(sections).some((s) => Math.abs(s.getBoundingClientRect().top) < 60);
            const factor = nearEdge ? 0.55 : 1.15;
            targetY = Math.max(0, Math.min(maxScroll, targetY + e.deltaY * factor));
            if (!rafId) {
                currentY = window.scrollY;
                rafId = requestAnimationFrame(animateScroll);
            }
            e.preventDefault();
        }, { passive: false });
    }
})();
