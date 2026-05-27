(function () {
  'use strict';

  var VERSION = 'wp-auth-desktop-transition-v27-20260525';
  if (typeof window === 'undefined' || typeof document === 'undefined') return;

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn, { once: true });
    } else {
      fn();
    }
  }

  function isMobile() {
    return (
      (window.matchMedia && window.matchMedia('(max-width: 768px)').matches) ||
      ('ontouchstart' in window) ||
      (navigator.maxTouchPoints && navigator.maxTouchPoints > 0)
    );
  }

  function cleanOldLoaders() {
    var selectors = [
      '#wpMagicLoader',
      '.wp-magic-loader',
      '.wp-premium-loader',
      '.wp-loader-overlay',
      '.wp-page-transition',
      '.wp-final-page-transition',
      '.wp-v2-page-transition',
      '.wp-projectuas-transition',
      '.wp-enter-transition',
      '.wp-slow-enter-transition'
    ].join(',');

    document.querySelectorAll(selectors).forEach(function (el) {
      el.style.setProperty('display', 'none', 'important');
      el.style.setProperty('opacity', '0', 'important');
      el.style.setProperty('visibility', 'hidden', 'important');
      el.style.setProperty('pointer-events', 'none', 'important');
      if (el.id === 'wpMagicLoader' && el.parentNode) el.parentNode.removeChild(el);
    });

    if (document.body) {
      document.body.classList.remove(
        'wp-slow-site-entering',
        'wp-site-entering',
        'wp-is-loading',
        'wp-v2-loading',
        'wp-final-leaving',
        'wp-page-leaving',
        'wp-magic-leaving'
      );
    }

    document.documentElement.classList.remove(
      'wp-magic-show-loader',
      'wp-magic-skip-loader',
      'wp-magic-js'
    );
  }

  function isVisibleNode(el) {
    if (!el || el.nodeType !== 1) return false;
    if (el.closest('.bottom-nav')) return false;
    if (el.closest('script, style, template')) return false;
    var rect = el.getBoundingClientRect();
    return rect.width > 0 || rect.height > 0;
  }

  function getRevealTargets() {
    var mobile = isMobile();
    var selector;

    if (mobile) {
      selector = [
        '.wp-login-card', '.wp-register-card', '.auth-card',
        '.top-blue .brand-row', '.hero-card', '.top-blue .stats .stat',
        '.grad-panel', '.profile-hero', '.certificate-modern',
        '.features > *', '.why-list > *', '.lesson-list > *',
        '.module-card', '.video-card', '.lesson-card', '.lesson-row',
        '.job-card', '.benefit-card', '.progress-card', '.question-card',
        '.quiz-review-card', '.admin-profile-card', '.admin-dashboard-card', '.admin-bpjs-card',
        '.card', '.panel', '.box', '.form-card', '.claim-empty-card', '.claim-success-card',
        '.search-box', '.empty-search', '.cta',
        '.wp-home-panel', '.wp-home-feature-card', '.wp-home-stat-card', '.wp-home-progress-card', '.wp-home-cta-modern',
        '.wp-course-panel', '.wp-course-card', '.wp-course-question',
        '.wp-jobs-panel', '.wp-jobs-card', '.wp-jobs-summary-card', '.wp-jobs-app-card', '.wp-jobs-form-card',
        '.wp-benefits-card', '.wp-benefits-summary-card',
        '.wp-profile-card', '.wp-profile-action'
      ].join(',');
    } else {
      selector = [
        '.auth-card', '.wp-login-card', '.wp-register-card', '.wp-login-hero', '.wp-secure-badge', '.wp-badge',
        '.top-blue', '.hero-card', '.grad-panel', '.profile-hero', '.certificate-modern',
        '.stats > *', '.why-list > *', '.features > *', '.feature-card', '.why-card', '.stat',
        '.module-card', '.video-card', '.lesson-card', '.lesson-content', '.lesson-row', '.lesson-list > *',
        '.job-card', '.benefit-card', '.progress-card', '.question-card', '.quiz-review-card',
        '.admin-profile-card', '.admin-dashboard-card', '.admin-bpjs-card',
        '.card', '.panel', '.box', '.form-card', '.claim-empty-card', '.claim-success-card', '.search-box', '.empty-search',
        '.wp-home-hero', '.wp-home-panel', '.wp-home-feature-card', '.wp-home-stat-card', '.wp-home-progress-card', '.wp-home-cta-modern',
        '.wp-course-hero', '.wp-course-panel', '.wp-course-card', '.wp-course-question',
        '.wp-jobs-hero', '.wp-jobs-panel', '.wp-jobs-card', '.wp-jobs-summary-card', '.wp-jobs-app-card', '.wp-jobs-form-card',
        '.wp-benefits-hero', '.wp-benefits-card', '.wp-benefits-summary-card',
        '.wp-profile-hero', '.wp-profile-card', '.wp-profile-action',
        '.container > *', 'main > section', 'main > div', '.cta'
      ].join(',');
    }

    var nodes = Array.prototype.slice.call(document.querySelectorAll(selector));
    var seen = new Set();

    return nodes.filter(function (el) {
      if (!isVisibleNode(el) || seen.has(el)) return false;
      if (el.matches('input, textarea, select, label, button')) return false;
      if (el.closest('.bottom-nav')) return false;
      seen.add(el);
      return true;
    });
  }

  function setupCardReveal(rootNode) {
    var scope = rootNode && rootNode.querySelectorAll ? rootNode : document;
    var items;
    var mobile = isMobile();

    if (scope === document) {
      items = getRevealTargets();
    } else {
      items = Array.prototype.slice.call(scope.querySelectorAll('.card,.panel,.box,.auth-card,.module-card,.job-card,.benefit-card,.lesson-card,.wp-home-panel,.wp-course-card,.wp-profile-card,.wp-profile-action,main > section,main > div,.container > *')).filter(isVisibleNode);
    }

    if (!items.length) {
      document.documentElement.classList.add('wp-mobile-anim-ready');
      return;
    }

    items.forEach(function (el, index) {
      if (!el.classList.contains('wp-alive-reveal')) {
        el.classList.add('wp-alive-reveal');
      }
      var delay = mobile ? Math.min(index * 46, 460) : Math.min(index * 72, 900);
      el.style.setProperty('--wp-alive-delay', delay + 'ms');
    });

    function show(el) {
      el.classList.add('wp-alive-visible');
    }

    requestAnimationFrame(function () {
      document.documentElement.classList.add('wp-mobile-anim-ready');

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
      }, { threshold: mobile ? 0.01 : 0.04, rootMargin: mobile ? '0px 0px 10% 0px' : '0px 0px -3% 0px' });

      items.forEach(function (el) { observer.observe(el); });

      window.setTimeout(function () {
        items.forEach(function (el) {
          if (!el.classList.contains('wp-alive-visible')) show(el);
        });
      }, mobile ? 650 : 1200);
    });
  }

  function isInternalLink(link) {
    if (!link || !link.href) return false;
    if (link.target && link.target !== '_self') return false;
    if (link.hasAttribute('download')) return false;
    if (link.closest('[data-no-transition]')) return false;
    var href = link.getAttribute('href') || '';
    if (!href || href.charAt(0) === '#') return false;
    if (/^(mailto:|tel:|javascript:)/i.test(href)) return false;
    try { return link.origin === window.location.origin; } catch (e) { return false; }
  }

  function isSameHashLink(link) {
    try {
      return link.origin === location.origin &&
        link.pathname.replace(/\/+$/, '') === location.pathname.replace(/\/+$/, '') &&
        link.search === location.search &&
        !!link.hash;
    } catch (e) { return false; }
  }

  function setupPageTransition() {
    document.addEventListener('click', function (event) {
      var link = event.target.closest('a');
      if (!link || !isInternalLink(link) || isSameHashLink(link)) return;
      if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
      if (link.href === window.location.href) return;

      document.body.classList.add('wp-alive-leaving');
      event.preventDefault();

      window.setTimeout(function () {
        window.location.href = link.href;
      }, isMobile() ? 120 : 230);
    }, true);

    document.addEventListener('submit', function (event) {
      if (!event.target || !event.target.matches('form')) return;
      document.body.classList.add('wp-alive-leaving');
    }, true);
  }

  function setupRipple() {
    if (isMobile()) return;
    document.addEventListener('pointerdown', function (event) {
      var target = event.target.closest('button, .btn, .cta, .full-btn, .small-btn, .white-action, .claim-btn, .logout-profile-btn, .google-login-btn, .wp-submit, .wp-google, .search-lowongan-btn, .nav-item, a[class*="btn"]');
      if (!target) return;
      var rect = target.getBoundingClientRect();
      if (!rect.width || !rect.height) return;

      var ink = document.createElement('span');
      var size = Math.max(rect.width, rect.height) * 1.35;
      ink.className = 'wp-alive-ink';
      ink.style.width = ink.style.height = size + 'px';
      ink.style.left = (event.clientX - rect.left - size / 2) + 'px';
      ink.style.top = (event.clientY - rect.top - size / 2) + 'px';

      target.classList.add('wp-alive-ripple-parent');
      target.appendChild(ink);
      window.setTimeout(function () {
        if (ink && ink.parentNode) ink.parentNode.removeChild(ink);
      }, 720);
    }, true);
  }

  function setupPointerGlow() {
    if (isMobile()) return;
    var cards = '.auth-card,.wp-login-card,.wp-register-card,.wp-login-hero,.top-blue,.hero-card,.grad-panel,.profile-hero,.certificate-modern,.stat,.why-card,.feature-card,.module-card,.video-card,.lesson-card,.lesson-content,.lesson-row,.job-card,.benefit-card,.progress-card,.question-card,.quiz-review-card,.admin-profile-card,.admin-dashboard-card,.card,.panel,.box,.form-card,.claim-empty-card,.claim-success-card,.search-box,.wp-home-panel,.wp-home-feature-card,.wp-home-stat-card,.wp-home-progress-card,.wp-home-cta-modern,.wp-course-card,.wp-course-panel,.wp-course-question,.wp-jobs-card,.wp-jobs-summary-card,.wp-jobs-app-card,.wp-jobs-form-card,.wp-benefits-card,.wp-benefits-summary-card,.wp-profile-card,.wp-profile-action';
    document.addEventListener('pointermove', function (event) {
      var card = event.target.closest(cards);
      if (!card || card.closest('.bottom-nav')) return;
      var rect = card.getBoundingClientRect();
      if (!rect.width || !rect.height) return;
      card.style.setProperty('--wp-mx', (((event.clientX - rect.left) / rect.width) * 100).toFixed(2) + '%');
      card.style.setProperty('--wp-my', (((event.clientY - rect.top) / rect.height) * 100).toFixed(2) + '%');
    }, { passive: true });
  }

  function observeNewContent() {
    if (isMobile()) return;
    if (!('MutationObserver' in window)) return;
    var timeout = null;
    var observer = new MutationObserver(function () {
      clearTimeout(timeout);
      timeout = setTimeout(function () { setupCardReveal(document); }, 160);
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  function setupIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  ready(function () {
    if (document.documentElement) {
      document.documentElement.classList.add('wp-mobile-anim-prep');
    }
    document.body.classList.add('wp-alive-page', 'wp-alive-js', 'wp-alive-ready');
    cleanOldLoaders();
    setupCardReveal(document);
    setupPageTransition();
    setupRipple();
    setupPointerGlow();
    observeNewContent();
    setupIcons();

    console.log('WorkerPro animation loaded:', VERSION);
  });

  window.addEventListener('pageshow', function () {
    if (!document.body) return;
    cleanOldLoaders();
    document.body.classList.remove('wp-alive-leaving');
    window.setTimeout(function () { setupCardReveal(document); }, isMobile() ? 40 : 80);
  });
})();

/* =========================================================
   WORKERPRO MOBILE KEYBOARD FIX V20
   Mencegah keyboard HP langsung muncul saat buka login/register.
   Aman: tidak akan blur kalau user sudah benar-benar tap input.
========================================================= */
(function () {
  'use strict';

  if (typeof window === 'undefined' || typeof document === 'undefined') return;

  var isMobile =
    (window.matchMedia && window.matchMedia('(max-width: 768px)').matches) ||
    ('ontouchstart' in window) ||
    (navigator.maxTouchPoints && navigator.maxTouchPoints > 0);

  if (!isMobile) return;

  var userInteracted = false;

  function markInteraction() {
    userInteracted = true;
    window.__wpMobileKeyboardUserInteracted = true;
  }

  ['touchstart', 'pointerdown', 'mousedown', 'keydown'].forEach(function (eventName) {
    document.addEventListener(eventName, markInteraction, {
      capture: true,
      passive: true
    });
  });

  function isTextField(el) {
    if (!el || !el.tagName) return false;
    var tag = el.tagName.toUpperCase();
    if (tag === 'TEXTAREA' || tag === 'SELECT') return true;
    if (tag !== 'INPUT') return false;

    var type = (el.getAttribute('type') || 'text').toLowerCase();
    return [
      'text',
      'email',
      'password',
      'search',
      'tel',
      'url',
      'number'
    ].indexOf(type) !== -1;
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

      // Pindahkan fokus ke body supaya keyboard mobile benar-benar tertutup.
      if (document.body) {
        if (!document.body.hasAttribute('tabindex')) {
          document.body.setAttribute('tabindex', '-1');
        }
        try {
          document.body.focus({ preventScroll: true });
        } catch (e) {
          document.body.focus();
        }
      }
    }
  }

  // Kalau browser mencoba focus otomatis sebelum user tap, langsung blur.
  document.addEventListener('focusin', function (event) {
    if (userInteracted || window.__wpMobileKeyboardUserInteracted) return;
    if (!isTextField(event.target)) return;

    window.setTimeout(function () {
      if (!userInteracted && !window.__wpMobileKeyboardUserInteracted && document.activeElement === event.target) {
        event.target.blur();
      }
    }, 0);
  }, true);

  // Jalankan beberapa kali karena beberapa mobile browser melakukan restore focus terlambat.
  function runGuard() {
    blurAutoFocusedField();
    window.setTimeout(blurAutoFocusedField, 80);
    window.setTimeout(blurAutoFocusedField, 220);
    window.setTimeout(blurAutoFocusedField, 520);
    window.setTimeout(blurAutoFocusedField, 900);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', runGuard, { once: true });
  } else {
    runGuard();
  }

  window.addEventListener('pageshow', function () {
    window.setTimeout(runGuard, 60);
  });

  if ('MutationObserver' in window) {
    var observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (mutation) {
        mutation.addedNodes.forEach(function (node) {
          if (node && node.nodeType === 1) {
            removeAutofocus(node);
          }
        });
      });
    });

    if (document.documentElement) {
      observer.observe(document.documentElement, {
        childList: true,
        subtree: true
      });
    }
  }

  console.log('WorkerPro mobile keyboard fix loaded: wp-mobile-keyboard-fix-v20');
})();
/* wp-mobile-keyboard-fix-v20-end */


/* =========================================================
   wp-auth-desktop-transition-v27-20260525
   Desktop auth link transition for Login/Register/Forgot
========================================================= */
(function () {
  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn, { once: true });
    } else {
      fn();
    }
  }

  ready(function () {
    var authPage = document.querySelector('.wp-login-page, .wp-auth-modern-page, .auth-page');
    if (!authPage) return;

    document.querySelectorAll('.wp-login-page a[href], .wp-auth-modern-page a[href], .auth-page a[href]').forEach(function (link) {
      link.addEventListener('click', function (event) {
        var href = link.getAttribute('href');

        if (
          event.defaultPrevented ||
          event.metaKey ||
          event.ctrlKey ||
          event.shiftKey ||
          event.altKey ||
          !href ||
          href.charAt(0) === '#' ||
          href.indexOf('javascript:') === 0 ||
          link.target === '_blank'
        ) {
          return;
        }

        document.body.classList.add('wp-auth-leaving');
      });
    });
  });
})();

/* marker: wp-auth-desktop-transition-v27-20260525 */


/* =========================================================
   wp-v42-eye-outside-real-fix-20260525
   REAL FIX NOTIFICATION DOT
   Support markup:
   <details class="notif-wrap ...">
     <summary class="wp-home-bell notif-bell">
       <span class="notif-dot"></span>
     </summary>
   </details>
========================================================= */
(function () {
  'use strict';

  var VERSION = 'wp-v42-eye-outside-real-fix-20260525';
  var PREFIX = 'workerpro_notif_read_';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn, { once: true });
    } else {
      fn();
    }
  }

  function getWraps() {
    return Array.prototype.slice.call(document.querySelectorAll('details.notif-wrap, .notif-wrap'));
  }

  function getKey(wrap) {
    if (!wrap) return PREFIX + 'global';

    var key = wrap.getAttribute('data-notif-key');
    if (key) return PREFIX + key;

    var userId = wrap.getAttribute('data-user-id') || 'guest';
    var text = (wrap.textContent || '').replace(/\s+/g, ' ').trim().slice(0, 80);

    return PREFIX + userId + '_' + btoa(unescape(encodeURIComponent(text))).slice(0, 32);
  }

  function removeDots(wrap) {
    if (!wrap) return;

    wrap.classList.add('notif-read');
    wrap.setAttribute('data-notification-read', 'true');

    wrap.querySelectorAll(
      '.notif-dot, .notification-dot, .notif-badge, .notification-badge, .bell-dot, .red-dot, .indicator-dot, .wp-notification-red-dot'
    ).forEach(function (dot) {
      dot.remove();
    });
  }

  function markRead(wrap) {
    if (!wrap) return;

    try {
      localStorage.setItem(getKey(wrap), '1');
    } catch (e) {}

    removeDots(wrap);

    // Kalau cuma ada satu jenis notif, tandai juga body agar pseudo-dot ikut mati
    document.body.classList.add('wp-notifications-read');
  }

  function apply() {
    var anyRead = false;

    getWraps().forEach(function (wrap) {
      var key = getKey(wrap);
      var isRead = false;

      try {
        isRead = localStorage.getItem(key) === '1';
      } catch (e) {}

      if (isRead) {
        anyRead = true;
        removeDots(wrap);
      }

      // Saat details dibuka, notif langsung dianggap dibaca
      if (wrap.tagName && wrap.tagName.toLowerCase() === 'details') {
        wrap.addEventListener('toggle', function () {
          if (wrap.open) markRead(wrap);
        });
      }

      // Klik bell/summary juga langsung hilangkan dot
      var bell = wrap.querySelector('.notif-bell, .wp-home-bell, summary, .bell');
      if (bell) {
        bell.addEventListener('click', function () {
          window.setTimeout(function () {
            markRead(wrap);
          }, 10);
        }, true);
      }
    });

    if (anyRead) {
      document.body.classList.add('wp-notifications-read');
    }
  }

  ready(function () {
    apply();
    window.setTimeout(apply, 150);
    window.setTimeout(apply, 700);
    console.log('WorkerPro real notification fix loaded:', VERSION);
  });

  window.addEventListener('pageshow', function () {
    window.setTimeout(apply, 80);
  });
})();


/* =========================================================
   wp-v42-eye-outside-real-fix-20260525
   FIX ASSESSMENT BUTTON ENABLE
   Support form:
   <form data-enable-on-change>
     <input type="radio" name="...">
     <button data-target-button disabled>...</button>
   </form>
========================================================= */
(function () {
  'use strict';

  var VERSION = 'wp-v42-eye-outside-real-fix-20260525';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn, { once: true });
    } else {
      fn();
    }
  }

  function uniqueRadioNames(form) {
    var names = [];
    var seen = Object.create(null);

    form.querySelectorAll('input[type="radio"][name]').forEach(function (radio) {
      if (!radio.name) return;
      if (seen[radio.name]) return;

      seen[radio.name] = true;
      names.push(radio.name);
    });

    return names;
  }

  function isGroupAnswered(form, name) {
    try {
      return !!form.querySelector('input[type="radio"][name="' + CSS.escape(name) + '"]:checked');
    } catch (e) {
      // Fallback untuk browser lama
      return Array.prototype.slice.call(form.querySelectorAll('input[type="radio"]')).some(function (radio) {
        return radio.name === name && radio.checked;
      });
    }
  }

  function updateAssessmentButton(form) {
    if (!form) return;

    var button =
      form.querySelector('[data-target-button]') ||
      form.querySelector('button[type="submit"]') ||
      form.querySelector('input[type="submit"]');

    if (!button) return;

    var names = uniqueRadioNames(form);

    // Kalau bukan form radio assessment, jangan ganggu.
    if (!names.length) return;

    var answeredCount = names.filter(function (name) {
      return isGroupAnswered(form, name);
    }).length;

    var completed = answeredCount === names.length;

    button.disabled = !completed;
    button.classList.toggle('is-ready', completed);
    button.setAttribute('aria-disabled', completed ? 'false' : 'true');

    // optional progress marker
    form.setAttribute('data-answered-count', String(answeredCount));
    form.setAttribute('data-total-count', String(names.length));
  }

  function setupForm(form) {
    if (!form || form.dataset.wpAssessmentButtonReady === '1') return;

    form.dataset.wpAssessmentButtonReady = '1';

    // Biar browser juga tahu tiap group wajib dijawab
    uniqueRadioNames(form).forEach(function (name) {
      var first = Array.prototype.slice.call(form.querySelectorAll('input[type="radio"]')).find(function (radio) {
        return radio.name === name;
      });

      if (first) {
        first.required = true;
      }
    });

    form.addEventListener('change', function (event) {
      if (event.target && event.target.matches('input[type="radio"], input, select, textarea')) {
        updateAssessmentButton(form);
      }
    }, true);

    form.addEventListener('click', function () {
      window.setTimeout(function () {
        updateAssessmentButton(form);
      }, 0);
    }, true);

    // Initial check untuk jawaban yang sudah terpilih / back-forward cache
    updateAssessmentButton(form);
    window.setTimeout(function () { updateAssessmentButton(form); }, 100);
    window.setTimeout(function () { updateAssessmentButton(form); }, 500);
  }

  function setupAssessmentButtons() {
    document.querySelectorAll('form[data-enable-on-change]').forEach(setupForm);
  }

  ready(function () {
    setupAssessmentButtons();
    window.setTimeout(setupAssessmentButtons, 300);
    window.setTimeout(setupAssessmentButtons, 900);

    console.log('WorkerPro assessment button fix loaded:', VERSION);
  });

  window.addEventListener('pageshow', function () {
    window.setTimeout(setupAssessmentButtons, 80);
  });
})();


/* =========================================================
   wp-v42-eye-outside-real-fix-20260525
   Password eye outside input helper
========================================================= */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn, { once: true });
    } else {
      fn();
    }
  }

  function fixEyeOutside() {
    document.querySelectorAll('.wp-input-wrap, .password-wrap, .input-wrap').forEach(function (wrap) {
      var input = wrap.querySelector('input[type="password"], input[name="password"], input[name="password_confirmation"]');
      var btn = wrap.querySelector('.wp-password-toggle, .password-toggle, .toggle-password, .show-password, .eye-toggle, button[type="button"]');

      if (!input || !btn) return;

      wrap.classList.add('wp-eye-outside');

      // pastikan tombol mata berada setelah input supaya grid kolom kanan benar
      if (btn.previousElementSibling !== input && input.parentNode === wrap && btn.parentNode === wrap) {
        wrap.appendChild(btn);
      }
    });
  }

  ready(function () {
    fixEyeOutside();
    window.setTimeout(fixEyeOutside, 250);
    window.setTimeout(fixEyeOutside, 900);
  });

  window.addEventListener('pageshow', function () {
    window.setTimeout(fixEyeOutside, 80);
  });
})();


/* marker: wp-v43-slider-mobile-only-fix-20260525 */


/* =========================================================
   wp-v45-toast-visible-fix-20260527
   Auto hide flash/toast popup - visible first, hide later.
========================================================= */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn, { once: true });
    } else {
      fn();
    }
  }

  function setupToast(toast) {
    if (!toast || toast.dataset.wpToastV45 === '1') return;
    if (toast.closest('.bottom-nav')) return;

    toast.dataset.wpToastV45 = '1';

    // Paksa muncul dulu.
    toast.classList.remove('wp-toast-hidden', 'wp-toast-hide-v45');
    toast.style.setProperty('opacity', '1', 'important');
    toast.style.setProperty('visibility', 'visible', 'important');
    toast.style.setProperty('display', 'flex', 'important');

    var isError = String(toast.className || '').match(/error|danger/i);
    var delay = isError ? 4200 : 3200;

    window.setTimeout(function () {
      toast.classList.add('wp-toast-hide-v45');

      window.setTimeout(function () {
        if (toast && toast.parentNode) {
          toast.parentNode.removeChild(toast);
        }
      }, 360);
    }, delay);
  }

  function autoHideToasts() {
    var selectors = [
      '.flash',
      '.alert',
      '.toast',
      '.success-toast',
      '.profile-toast',
      '.wp-toast',
      '.wp-flash',
      '[class*="flash"]',
      '[class*="toast"]'
    ].join(',');

    document.querySelectorAll(selectors).forEach(setupToast);
  }

  ready(function () {
    autoHideToasts();
    window.setTimeout(autoHideToasts, 120);
    window.setTimeout(autoHideToasts, 600);
  });

  window.addEventListener('pageshow', function () {
    window.setTimeout(autoHideToasts, 80);
  });
})();

/* marker: wp-v45-toast-visible-fix-20260527 */

