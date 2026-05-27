(function () {
  'use strict';

  var VERSION = 'wp-safe-animation-v33-20260525';
  if (typeof window === 'undefined' || typeof document === 'undefined') return;

  function ready(fn) {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn, { once: true });
    else fn();
  }

  function isMobile() {
    return (window.matchMedia && window.matchMedia('(max-width: 768px)').matches) ||
      ('ontouchstart' in window) ||
      (navigator.maxTouchPoints && navigator.maxTouchPoints > 0);
  }

  function cleanOldLoaders() {
    var selectors = [
      '#wpMagicLoader','.wp-magic-loader','.wp-premium-loader','.wp-loader-overlay',
      '.wp-page-transition','.wp-final-page-transition','.wp-v2-page-transition',
      '.wp-projectuas-transition','.wp-enter-transition','.wp-slow-enter-transition'
    ].join(',');
    document.querySelectorAll(selectors).forEach(function (el) {
      el.style.setProperty('display', 'none', 'important');
      el.style.setProperty('opacity', '0', 'important');
      el.style.setProperty('visibility', 'hidden', 'important');
      el.style.setProperty('pointer-events', 'none', 'important');
      if (el.id === 'wpMagicLoader' && el.parentNode) el.parentNode.removeChild(el);
    });
    if (document.body) {
      document.body.classList.remove('wp-slow-site-entering','wp-site-entering','wp-is-loading','wp-v2-loading','wp-final-leaving','wp-page-leaving','wp-magic-leaving','wp-alive-leaving');
    }
  }

  function setupIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
  }

  function shouldSkip(el) {
    if (!el || el.nodeType !== 1) return true;
    if (el.closest('.bottom-nav, script, style, template, [data-no-animation]')) return true;
    if (el.matches('input, textarea, select, option, br, svg, path, i, .icon, .nav-icon')) return true;
    return false;
  }

  function isVisible(el) {
    if (shouldSkip(el)) return false;
    var style = window.getComputedStyle(el);
    if (style.display === 'none' || style.visibility === 'hidden') return false;
    var rect = el.getBoundingClientRect();
    return rect.width > 0 && rect.height > 0;
  }

  function collectTargets() {
    var selectors = [
      '.brand-row','.hero-card','.stat','.section-title','.why-card','.feature-card','.cta',
      '.header','.progress-steps .step','.grad-panel','.question-card','.progress-card',
      '.module-card','.video-card','.lesson-content','.lesson-row','.search-box','.empty-search',
      '.job-card','.benefit-card','.profile-hero','.card','.claim-empty-card','.claim-success-card',
      '.claim-status-card','.admin-profile-panel','.admin-profile-card','.admin-dashboard-card',
      '.admin-bpjs-card','.certificate-modern','.certificate-frame','.quiz-result-hero','.quiz-review-card',
      '.wp-home-brand','.wp-home-kicker','.wp-home-copy','.wp-home-actions','.wp-home-stat-card',
      '.wp-home-progress-card','.wp-home-feature-card','.wp-home-panel','.wp-home-cta-modern',
      '.wp-course-card','.wp-course-panel','.wp-course-question','.wp-jobs-card','.wp-jobs-summary-card',
      '.wp-jobs-app-card','.wp-jobs-form-card','.wp-benefits-card','.wp-benefits-summary-card',
      '.wp-profile-card','.wp-profile-action',
      '.auth-card','.auth-logo','.auth-card h1','.auth-card p','.auth-card form','.google-login-btn',
      '.auth-actions','.wp-login-hero','.wp-login-card','.wp-login-card h1','.wp-login-intro',
      '.wp-field','.wp-form-row','.wp-submit','.wp-divider','.wp-google','.wp-register-text',
      '.wp-auth-hero','.wp-auth-card','.wp-auth-brand','.wp-auth-pill-link','.wp-auth-badge',
      '.wp-auth-title','.wp-auth-copy','.wp-auth-stat-card','.wp-auth-secure','.wp-auth-card h1',
      '.wp-auth-intro','.wp-auth-field','.wp-auth-submit','.wp-auth-help-card','.wp-auth-bottom-text'
    ];
    var nodes = Array.prototype.slice.call(document.querySelectorAll(selectors.join(',')));
    var seen = new Set();
    return nodes.filter(function (el) {
      if (!isVisible(el)) return false;
      if (seen.has(el)) return false;
      seen.add(el);
      return true;
    }).slice(0, 90);
  }

  function reveal() {
    if (!document.body) return;
    cleanOldLoaders();
    document.body.classList.add('wp-safe-anim-page');
    var mobile = isMobile();
    var items = collectTargets();

    items.forEach(function (el, index) {
      var delay = mobile ? Math.min(index * 48, 640) : Math.min(index * 62, 880);
      el.classList.add('wp-safe-anim-item');
      el.classList.remove('wp-safe-visible');
      el.style.setProperty('--wp-safe-delay', delay + 'ms');
      if (el.matches('.wp-login-hero, .wp-auth-hero')) el.classList.add('wp-safe-left');
      if (el.matches('.wp-login-card, .wp-auth-card')) el.classList.add('wp-safe-right');
    });

    function show(el) {
      el.classList.add('wp-safe-visible');
      el.classList.add('wp-alive-visible');
    }

    requestAnimationFrame(function () {
      document.documentElement.classList.add('wp-safe-anim-ready');
      if (!('IntersectionObserver' in window)) {
        items.forEach(show);
        return;
      }
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            show(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: mobile ? 0.01 : 0.04,
        rootMargin: mobile ? '0px 0px 12% 0px' : '0px 0px -2% 0px'
      });
      items.forEach(function (el) { observer.observe(el); });
      window.setTimeout(function () {
        items.forEach(function (el) {
          if (!el.classList.contains('wp-safe-visible')) show(el);
        });
      }, mobile ? 1300 : 1700);
    });
  }

  function isInternalLink(link) {
    if (!link || !link.href) return false;
    if (link.target && link.target !== '_self') return false;
    if (link.hasAttribute('download')) return false;
    var href = link.getAttribute('href') || '';
    if (!href || href.charAt(0) === '#') return false;
    if (/^(mailto:|tel:|javascript:)/i.test(href)) return false;
    try { return link.origin === window.location.origin; } catch (e) { return false; }
  }

  function setupPageTransition() {
    document.addEventListener('click', function (event) {
      var link = event.target.closest('a');
      if (!link || !isInternalLink(link)) return;
      if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
      if (link.href === window.location.href) return;
      document.body.classList.add('wp-safe-leaving');
      event.preventDefault();
      window.setTimeout(function () { window.location.href = link.href; }, isMobile() ? 90 : 140);
    }, true);

    document.addEventListener('submit', function (event) {
      if (!event.target || !event.target.matches('form')) return;
      document.body.classList.add('wp-safe-leaving');
    }, true);
  }

  function setupRipple() {
    document.addEventListener('pointerdown', function (event) {
      var target = event.target.closest('button, .btn, .full-btn, .small-btn, .white-action, .claim-btn, .logout-profile-btn, .google-login-btn, .wp-submit, .wp-google, .search-lowongan-btn, .nav-item, a[class*="btn"]');
      if (!target || target.closest('[data-no-ripple]')) return;
      var rect = target.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      var ink = document.createElement('span');
      var size = Math.max(rect.width, rect.height) * 1.25;
      ink.className = 'wp-safe-ink';
      ink.style.width = ink.style.height = size + 'px';
      ink.style.left = (event.clientX - rect.left - size / 2) + 'px';
      ink.style.top = (event.clientY - rect.top - size / 2) + 'px';
      target.classList.add('wp-safe-ripple-parent');
      target.appendChild(ink);
      window.setTimeout(function () {
        if (ink && ink.parentNode) ink.parentNode.removeChild(ink);
      }, 720);
    }, true);
  }

  ready(function () {
    reveal();
    setupPageTransition();
    setupRipple();
    setupIcons();
    console.log('WorkerPro safe animation loaded:', VERSION);
  });

  window.addEventListener('pageshow', function () {
    if (!document.body) return;
    document.body.classList.remove('wp-safe-leaving');
    document.documentElement.classList.add('wp-safe-anim-ready');
    cleanOldLoaders();
    window.setTimeout(reveal, 60);
  });
})();

(function () {
  'use strict';
  if (typeof window === 'undefined' || typeof document === 'undefined') return;
  var mobile = (window.matchMedia && window.matchMedia('(max-width: 768px)').matches) ||
    ('ontouchstart' in window) ||
    (navigator.maxTouchPoints && navigator.maxTouchPoints > 0);
  if (!mobile) return;
  var userInteracted = false;
  function markInteraction() { userInteracted = true; window.__wpMobileKeyboardUserInteracted = true; }
  ['touchstart', 'pointerdown', 'mousedown', 'keydown'].forEach(function (eventName) {
    document.addEventListener(eventName, markInteraction, { capture: true, passive: true });
  });
  function isTextField(el) {
    if (!el || !el.tagName) return false;
    var tag = el.tagName.toUpperCase();
    if (tag === 'TEXTAREA' || tag === 'SELECT') return true;
    if (tag !== 'INPUT') return false;
    var type = (el.getAttribute('type') || 'text').toLowerCase();
    return ['text','email','password','search','tel','url','number'].indexOf(type) !== -1;
  }
  function removeAutofocus(root) {
    (root || document).querySelectorAll('input[autofocus], textarea[autofocus], select[autofocus]').forEach(function (el) {
      el.removeAttribute('autofocus');
    });
  }
  function blurAutoFocusedField() {
    removeAutofocus(document);
    if (userInteracted || window.__wpMobileKeyboardUserInteracted) return;
    var active = document.activeElement;
    if (isTextField(active)) {
      active.blur();
      if (document.body) {
        if (!document.body.hasAttribute('tabindex')) document.body.setAttribute('tabindex', '-1');
        document.body.focus();
      }
    }
  }
  document.addEventListener('focusin', function (event) {
    if (userInteracted || window.__wpMobileKeyboardUserInteracted) return;
    if (!isTextField(event.target)) return;
    window.setTimeout(function () {
      if (!userInteracted && !window.__wpMobileKeyboardUserInteracted && document.activeElement === event.target) event.target.blur();
    }, 0);
  }, true);
  function runGuard() {
    blurAutoFocusedField();
    window.setTimeout(blurAutoFocusedField, 80);
    window.setTimeout(blurAutoFocusedField, 220);
    window.setTimeout(blurAutoFocusedField, 520);
    window.setTimeout(blurAutoFocusedField, 900);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', runGuard, { once: true });
  else runGuard();
  window.addEventListener('pageshow', function () { window.setTimeout(runGuard, 60); });
})();
