/* ==========================================================================
   Dapur Selaras Rasa — UI interactions (vanilla JS, no build step)
   ========================================================================== */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initMobileMenu();
    initSidebar();
    initDropdowns();
    initFlash();
    initConfirm();
    initQuantity();
    initGallery();
    initPasswordToggle();
    initAutoSubmit();
    initFilePreview();
    initCopy();
    initAutoDismiss();
    initTabs();
  });

  function on(el, event, handler, opts) {
    if (el) el.addEventListener(event, handler, opts);
  }

  /* Mobile public nav */
  function initMobileMenu() {
    var toggle = document.querySelector('[data-menu-toggle]');
    var menu = document.querySelector('[data-mobile-menu]');
    if (!toggle || !menu) return;
    on(toggle, 'click', function () {
      menu.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', menu.classList.contains('is-open') ? 'true' : 'false');
    });
  }

  /* Admin/customer sidebar */
  function initSidebar() {
    var toggle = document.querySelector('[data-sidebar-toggle]');
    var sidebar = document.querySelector('[data-sidebar]');
    var backdrop = document.querySelector('[data-sidebar-backdrop]');
    if (!toggle || !sidebar) return;

    function close() {
      sidebar.classList.remove('is-open');
      if (backdrop) backdrop.classList.remove('is-open');
    }
    on(toggle, 'click', function () {
      sidebar.classList.toggle('is-open');
      if (backdrop) backdrop.classList.toggle('is-open');
    });
    on(backdrop, 'click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') close();
    });
  }

  /* Dropdown menus */
  function initDropdowns() {
    var triggers = document.querySelectorAll('[data-dropdown-toggle]');
    triggers.forEach(function (trigger) {
      var target = document.querySelector(trigger.getAttribute('data-dropdown-toggle'));
      if (!target) return;
      on(trigger, 'click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        document.querySelectorAll('.dropdown-menu.is-open').forEach(function (m) {
          if (m !== target) m.classList.remove('is-open');
        });
        target.classList.toggle('is-open');
      });
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown-menu.is-open').forEach(function (m) {
          m.classList.remove('is-open');
        });
      }
    });
  }

  /* Auto dismiss flash messages (except errors) */
  function initFlash() {
    document.querySelectorAll('[data-flash]').forEach(function (el) {
      if (el.getAttribute('data-flash') === 'sticky') return;
      setTimeout(function () {
        el.style.transition = 'opacity .4s ease, transform .4s ease';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-6px)';
        setTimeout(function () { el.remove(); }, 450);
      }, 5000);
    });
  }

  function initAutoDismiss() {}

  /* Confirm destructive actions */
  function initConfirm() {
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
      on(el, 'submit', function (e) {
        if (!window.confirm(el.getAttribute('data-confirm'))) {
          e.preventDefault();
        }
      });
      if (el.tagName === 'A' || el.tagName === 'BUTTON') {
        on(el, 'click', function (e) {
          if (!window.confirm(el.getAttribute('data-confirm'))) {
            e.preventDefault();
          }
        });
      }
    });
  }

  /* Quantity steppers */
  function initQuantity() {
    document.querySelectorAll('[data-qty]').forEach(function (wrap) {
      var input = wrap.querySelector('input');
      if (!input) return;
      var min = parseInt(input.getAttribute('min') || '1', 10);
      var max = parseInt(input.getAttribute('max') || '999', 10);
      wrap.querySelectorAll('[data-qty-btn]').forEach(function (btn) {
        on(btn, 'click', function () {
          var dir = btn.getAttribute('data-qty-btn') === 'plus' ? 1 : -1;
          var val = parseInt(input.value || '0', 10) + dir;
          if (isNaN(val)) val = min;
          if (val < min) val = min;
          if (val > max) val = max;
          input.value = val;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        });
      });
    });
  }

  /* Product image gallery */
  function initGallery() {
    document.querySelectorAll('[data-gallery]').forEach(function (gallery) {
      var main = gallery.querySelector('[data-gallery-main]');
      gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (thumb) {
        on(thumb, 'click', function () {
          gallery.querySelectorAll('[data-gallery-thumb]').forEach(function (t) { t.classList.remove('is-active'); });
          thumb.classList.add('is-active');
          if (main) main.src = thumb.getAttribute('data-src');
        });
      });
    });
  }

  /* Password visibility toggle */
  function initPasswordToggle() {
    document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
      var input = document.querySelector(btn.getAttribute('data-password-toggle'));
      if (!input) return;
      on(btn, 'click', function () {
        var isPwd = input.getAttribute('type') === 'password';
        input.setAttribute('type', isPwd ? 'text' : 'password');
        btn.textContent = isPwd ? 'Sembunyikan' : 'Lihat';
      });
    });
  }

  /* Auto submit filter selects */
  function initAutoSubmit() {
    document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
      on(el, 'change', function () { el.form && el.form.submit(); });
    });
  }

  /* File input preview */
  function initFilePreview() {
    document.querySelectorAll('[data-file-preview]').forEach(function (input) {
      var target = document.querySelector(input.getAttribute('data-file-preview'));
      if (!target) return;
      on(input, 'change', function () {
        var file = input.files && input.files[0];
        if (!file) { target.innerHTML = ''; return; }
        if (file.type.indexOf('image') === 0) {
          var url = URL.createObjectURL(file);
          target.innerHTML = '<img src="' + url + '" alt="Pratinjau" style="max-height:160px;border-radius:10px;border:1px solid var(--line)">';
        } else {
          target.textContent = file.name;
        }
      });
    });
  }

  /* Copy to clipboard */
  function initCopy() {
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
      on(btn, 'click', function () {
        var text = btn.getAttribute('data-copy');
        if (navigator.clipboard) {
          navigator.clipboard.writeText(text).then(function () {
            var old = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(function () { btn.textContent = old; }, 1500);
          });
        }
      });
    });
  }

  /* Simple tabs */
  function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach(function (tabs) {
      tabs.querySelectorAll('[data-tab]').forEach(function (tab) {
        on(tab, 'click', function () {
          var id = tab.getAttribute('data-tab');
          tabs.querySelectorAll('[data-tab]').forEach(function (t) { t.classList.remove('is-active'); });
          tab.classList.add('is-active');
          tabs.querySelectorAll('[data-tab-panel]').forEach(function (panel) {
            panel.classList.toggle('hidden', panel.getAttribute('data-tab-panel') !== id);
          });
        });
      });
    });
  }
})();
