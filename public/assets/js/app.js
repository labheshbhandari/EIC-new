/* =========================================================
   Exim Integrated Club — front-end JS
   - Theme toggle (light/dark)
   - Navbar scroll state
   - Mobile menu
   - Scroll animations (AOS init)
   - Stat count-up
   - Toast helper
   ========================================================= */

(function () {
  'use strict';

  /* ---------- Theme toggle ---------- */
  const STORAGE_KEY = 'eic-theme';
  const root = document.documentElement;

  function getStoredTheme() {
    return localStorage.getItem(STORAGE_KEY);
  }
  function getPreferredTheme() {
    const stored = getStoredTheme();
    if (stored === 'light' || stored === 'dark') return stored;
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  function setTheme(theme) {
    root.setAttribute('data-theme', theme);
    localStorage.setItem(STORAGE_KEY, theme);
    document.dispatchEvent(new CustomEvent('themechange', { detail: { theme } }));
  }

  // Apply early to avoid flash
  setTheme(getPreferredTheme());

  document.addEventListener('DOMContentLoaded', () => {
    const toggles = document.querySelectorAll('[data-theme-toggle]');
    toggles.forEach(btn => {
      btn.addEventListener('click', () => {
        const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        setTheme(next);
      });
    });

    // Watch for system theme changes (respect only if user hasn't set explicitly)
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
      if (!getStoredTheme()) {
        setTheme(e.matches ? 'dark' : 'light');
      }
    });

    initNavbar();
    initMobileMenu();
    initAOS();
    initCountUp();
    initFadeUpOnLoad();
    initFormEnhancements();
    initImageFallbacks();
    flushFlashes();
  });

  /* ---------- Broken-image fallback (matches PHP image_placeholder) ---------- */
  function initImageFallbacks() {
    const PLACEHOLDER = "data:image/svg+xml;utf8," + encodeURIComponent(
      "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'>" +
      "<defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'>" +
      "<stop offset='0%' stop-color='#0B1F3A'/><stop offset='100%' stop-color='#00C8A8'/>" +
      "</linearGradient></defs>" +
      "<rect width='800' height='500' fill='url(#g)'/>" +
      "<g fill='rgba(255,255,255,0.16)' stroke='rgba(255,255,255,0.25)' stroke-width='2'>" +
      "<path d='M400 150 L520 220 L520 360 L400 430 L280 360 L280 220 Z' fill='none'/>" +
      "<text x='400' y='305' text-anchor='middle' font-family='Arial' font-size='48' font-weight='700' fill='rgba(255,255,255,0.45)'>EIC</text>" +
      "</g></svg>"
    );

    function attach(img) {
      if (img.dataset.fallbackBound) return;
      img.dataset.fallbackBound = "1";
      img.addEventListener("error", function () {
        if (img.src === PLACEHOLDER) return; // already swapped
        img.src = PLACEHOLDER;
      }, { once: false });
      // Re-trigger if already errored before listener attached
      if (img.complete && img.naturalWidth === 0 && img.src && !img.src.startsWith("data:")) {
        img.src = PLACEHOLDER;
      }
    }

    document.querySelectorAll("img").forEach(attach);

    // Catch dynamically inserted images (admin uploads previews etc.)
    new MutationObserver(muts => {
      muts.forEach(m => m.addedNodes.forEach(n => {
        if (n.nodeType !== 1) return;
        if (n.tagName === "IMG") attach(n);
        else n.querySelectorAll && n.querySelectorAll("img").forEach(attach);
      }));
    }).observe(document.body, { childList: true, subtree: true });
  }

  /* ---------- Navbar scroll state ---------- */
  function initNavbar() {
    const nav = document.getElementById('navbar');
    if (!nav) return;
    const onScroll = () => {
      if (window.scrollY > 8) nav.classList.add('navbar-scrolled');
      else nav.classList.remove('navbar-scrolled');
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------- Mobile menu ---------- */
  function initMobileMenu() {
    const btn = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const closeBtn = document.getElementById('mobile-menu-close');
    if (!btn || !menu) return;
    const open = () => { menu.classList.add('open'); document.body.style.overflow = 'hidden'; };
    const close = () => { menu.classList.remove('open'); document.body.style.overflow = ''; };
    btn.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    menu.querySelectorAll('a').forEach(a => a.addEventListener('click', close));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
  }

  /* ---------- AOS init (CDN-loaded) ---------- */
  function initAOS() {
    if (window.AOS) {
      window.AOS.init({
        duration: 700,
        easing: 'ease-out-cubic',
        once: true,
        offset: 60,
        disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
      });
    }
  }

  /* ---------- Stat count-up ---------- */
  function initCountUp() {
    const targets = document.querySelectorAll('[data-counter]');
    if (!targets.length || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const final = parseInt(el.dataset.counter, 10) || 0;
        const suffix = el.dataset.suffix || '';
        const prefix = el.dataset.prefix || '';
        const duration = parseInt(el.dataset.duration, 10) || 1800;
        const startTime = performance.now();
        const tick = (now) => {
          const t = Math.min(1, (now - startTime) / duration);
          const eased = 1 - Math.pow(1 - t, 3);
          const value = Math.floor(eased * final);
          el.textContent = prefix + value.toLocaleString('en-IN') + suffix;
          if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
        obs.unobserve(el);
      });
    }, { threshold: 0.4 });

    targets.forEach(el => observer.observe(el));
  }

  /* ---------- Fade-up everything with .fade-on-load ---------- */
  function initFadeUpOnLoad() {
    document.querySelectorAll('.fade-on-load').forEach((el, i) => {
      el.style.animationDelay = `${i * 80}ms`;
      el.classList.add('fade-up');
    });
  }

  /* ---------- Form enhancements: floating-label, submit lock ---------- */
  function initFormEnhancements() {
    document.querySelectorAll('form[data-eic-form]').forEach(form => {
      form.addEventListener('submit', (e) => {
        const submitBtn = form.querySelector('[type="submit"]');
        if (submitBtn && !submitBtn.disabled) {
          submitBtn.disabled = true;
          const originalText = submitBtn.innerHTML;
          submitBtn.dataset.originalText = originalText;
          submitBtn.innerHTML = '<span class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-current border-t-transparent"></span> Processing…';
          setTimeout(() => {
            // safety: re-enable after 12s if still on page (server didn't redirect)
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
          }, 12000);
        }
      });
    });
  }

  /* ---------- Toast helper ---------- */
  window.eicToast = function (message, type = 'info', duration = 4000) {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<span>${message}</span>`;
    document.body.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(20px)';
      toast.style.transition = 'all .3s ease';
      setTimeout(() => toast.remove(), 300);
    }, duration);
  };

  /* ---------- Read PHP-side flash messages from data attributes ---------- */
  function flushFlashes() {
    const flashContainer = document.getElementById('eic-flashes');
    if (!flashContainer) return;
    flashContainer.querySelectorAll('[data-flash]').forEach(el => {
      window.eicToast(el.textContent.trim(), el.dataset.flash || 'info');
    });
    flashContainer.remove();
  }
})();
