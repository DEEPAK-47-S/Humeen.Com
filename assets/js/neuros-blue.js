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
            const delayMs = 40 + idx * 70;
            setTimeout(() => {
                el.classList.add('is-visible');
            }, delayMs);
            staggerObserver.unobserve(el);
        });
    }, { threshold: 0.05 });

    document.querySelectorAll('.hb-reveal-item').forEach((el) => staggerObserver.observe(el));

})();


/* Header: hide once on first downward scroll, auto-reappear with glassmorphism */
(function () {
    const hdr = document.querySelector('.hb-header');
    if (!hdr) return;
    let didFirstBounce = false;
    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        if (y > 80) {
            hdr.classList.add('is-glass');
        } else {
            hdr.classList.remove('is-glass');
            didFirstBounce = false;
        }
        if (!didFirstBounce && y > 140) {
            didFirstBounce = true;
            hdr.classList.add('is-hidden');
            setTimeout(() => {
                hdr.classList.remove('is-hidden');
            }, 350);
        }
    }, { passive: true });
})();


/* Nav link vertical text-roll setup */
(function () {
    document.querySelectorAll('.hb-nav-link').forEach((link) => {
        if (link.dataset.rollInit) return;
        link.dataset.rollInit = '1';
        const txt = link.textContent.trim();
        link.setAttribute('data-text', txt);
        link.innerHTML = '<span class="hb-nav-roll">' + txt + '</span>';
    });
})();


/* Neuros vertical liquid-blue close strip next to #hbSidepanel */
(function () {
    const sp = document.getElementById('hbSidepanel');
    if (!sp || document.getElementById('hbSidepanelStrip')) return;
    const strip = document.createElement('div');
    strip.id = 'hbSidepanelStrip';
    strip.className = 'hb-sidepanel-strip';
    strip.innerHTML = '<button type="button" aria-label="Close panel">&times; Close</button>';
    document.body.appendChild(strip);

    const syncStrip = () => {
        const open = sp.classList.contains('is-open') || sp.classList.contains('active') || sp.classList.contains('open');
        strip.classList.toggle('is-open', open);
    };
    new MutationObserver(syncStrip).observe(sp, { attributes: true, attributeFilter: ['class'] });
    strip.querySelector('button').addEventListener('click', () => {
        const closeBtn = sp.querySelector('.hb-search-close, [aria-label*="Close"]');
        if (closeBtn) closeBtn.click();
        sp.classList.remove('is-open', 'active', 'open');
        syncStrip();
    });
})();


/* Inject Neuros-style CONTACTS block into mobile drawer if missing */
(function () {
    const drawer = document.getElementById('hbMobileDrawer');
    if (!drawer || drawer.querySelector('.hb-mobile-contacts')) return;
    const block = document.createElement('div');
    block.className = 'hb-mobile-contacts';
    block.innerHTML =
        '<div class="hb-mobile-contacts-label">CONTACTS</div>' +
        '<div style="color:#fff;font-size:15px;font-weight:600;margin-bottom:8px;">+91 98400 00000</div>' +
        '<a href="mailto:hey@humeen.com" class="hb-mc-email">hey@humeen.com</a>' +
        '<div class="hb-social-row" style="margin-bottom:20px;">' +
            '<a href="https://www.facebook.com/profile.php?id=61580547124915" target="_blank" rel="noopener" class="hb-social-link" style="background:transparent;border:none;color:#fff;"><i class="fab fa-facebook-f"></i></a>' +
            '<a href="https://www.instagram.com/humeenofficial/?hl=en" target="_blank" rel="noopener" class="hb-social-link" style="background:transparent;border:none;color:#fff;"><i class="fab fa-instagram"></i></a>' +
            '<a href="https://www.linkedin.com/company/humeen/" target="_blank" rel="noopener" class="hb-social-link" style="background:transparent;border:none;color:#fff;"><i class="fab fa-linkedin-in"></i></a>' +
            '<a href="https://www.youtube.com/@humeenofficial" target="_blank" rel="noopener" class="hb-social-link" style="background:transparent;border:none;color:#fff;"><i class="fab fa-youtube"></i></a>' +
        '</div>' +
        '<a href="contact.html" class="hb-btn-grad w-100 justify-content-center">Get in touch</a>';
    const nav = drawer.querySelector('.hb-mobile-nav');
    if (nav) nav.insertAdjacentElement('afterend', block);
})();


/* ==========================================================================
   Static Contact Form -> n8n Webhook POST Handler (No Backend / No API Keys)
   ========================================================================== */
(function () {
    const N8N_WEBHOOK_URL = 'https://deepak47.app.n8n.cloud/webhook/9365d1b9-5f72-48a6-8ab8-6ad5bc7f5911';

    document.querySelectorAll('form[action="contact.php"]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            let statusEl = form.querySelector('.hb-form-status');
            if (!statusEl) {
                statusEl = document.createElement('div');
                statusEl.className = 'hb-form-status';
                statusEl.style.cssText = 'margin-top:14px;font-size:14px;font-weight:600;';
                form.appendChild(statusEl);
            }

            const origText = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = 'Sending...';
            }
            statusEl.textContent = '';

            try {
                const payload = new URLSearchParams(new FormData(form));
                payload.append('source_page', window.location.pathname);
                await fetch(N8N_WEBHOOK_URL, {
                    method: 'POST',
                    mode: 'no-cors',
                    body: payload
                });
                statusEl.style.color = '#16a34a';
                statusEl.textContent = 'Thank you! Your message has been sent successfully.';
                form.reset();
            } catch (err) {
                statusEl.style.color = '#dc2626';
                statusEl.textContent = 'Unable to send right now. Please try again or email hey@humeen.com.';
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origText;
                }
            }
        });
    });
})();


/* Replace #hbGridTrigger icon with Neuros 2x2 rounded-square SVG */
(function () {
    const btn = document.getElementById('hbGridTrigger');
    if (!btn) return;
    btn.innerHTML =
        '<svg class="hb-grid-svg" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' +
            '<rect x="2" y="2" width="6.5" height="6.5" rx="1.8" stroke="#ffffff" stroke-width="1.7"/>' +
            '<rect x="11.5" y="2" width="6.5" height="6.5" rx="1.8" stroke="#ffffff" stroke-width="1.7"/>' +
            '<rect x="2" y="11.5" width="6.5" height="6.5" rx="1.8" stroke="#ffffff" stroke-width="1.7"/>' +
            '<rect x="11.5" y="11.5" width="6.5" height="6.5" rx="1.8" stroke="#ffffff" stroke-width="1.7"/>' +
        '</svg>';
})();
