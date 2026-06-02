/**
 * Site header — off-canvas mobile nav.
 */
(function () {
  'use strict';

  var header = document.querySelector('[data-jt-header]');
  if (!header) {
    return;
  }

  var toggle = header.querySelector('[data-jt-nav-toggle]');
  var nav = header.querySelector('[data-jt-nav]');
  var backdrop = header.querySelector('[data-jt-backdrop]');
  var closeBtn = header.querySelector('[data-jt-nav-close]');
  var navLinks = nav ? nav.querySelectorAll('.jt-header__link, .jt-header__btn, .jt-header__nav-call, .jt-header__nav-social-link, .jt-header__drawer-brand') : [];
  var lastFocused = null;
  var main = document.querySelector('main');
  var mobileQuery = window.matchMedia('(max-width: 767px)');

  function isMobileNav() {
    if (!toggle) {
      return mobileQuery.matches;
    }

    return window.getComputedStyle(toggle).display !== 'none';
  }

  function focusableInNav() {
    if (!nav) {
      return [];
    }

    return Array.prototype.slice.call(
      nav.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )
    ).filter(function (el) {
      return el.offsetParent !== null || el === closeBtn;
    });
  }

  function trapFocus(event) {
    if (!header.classList.contains('jt-header--nav-open') || event.key !== 'Tab' || !isMobileNav()) {
      return;
    }

    var items = focusableInNav();
    if (!items.length) {
      return;
    }

    var first = items[0];
    var last = items[items.length - 1];

    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
      return;
    }

    if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }

  function setOpen(isOpen) {
    header.classList.toggle('jt-header--nav-open', isOpen);
    document.body.classList.toggle('jt-nav-open', isOpen);

    if (nav) {
      if (isMobileNav()) {
        nav.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        if (isOpen) {
          nav.setAttribute('role', 'dialog');
          nav.setAttribute('aria-modal', 'true');
        } else {
          nav.removeAttribute('role');
          nav.removeAttribute('aria-modal');
        }
      } else {
        nav.removeAttribute('aria-hidden');
        nav.removeAttribute('role');
        nav.removeAttribute('aria-modal');
      }
    }

    if (toggle) {
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    if (backdrop) {
      backdrop.hidden = !isOpen;
    }

    if (main && 'inert' in main) {
      main.inert = isOpen && isMobileNav();
    }

    if (isOpen) {
      lastFocused = document.activeElement;
      if (closeBtn && isMobileNav()) {
        closeBtn.focus();
      }
      return;
    }

    if (lastFocused && typeof lastFocused.focus === 'function') {
      lastFocused.focus();
    }
  }

  function openNav() {
    if (!isMobileNav()) {
      return;
    }
    setOpen(true);
  }

  function closeNav() {
    setOpen(false);
  }

  function toggleNav() {
    if (!isMobileNav()) {
      return;
    }
    setOpen(!header.classList.contains('jt-header--nav-open'));
  }

  if (toggle) {
    toggle.addEventListener('click', toggleNav);
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', closeNav);
  }

  if (backdrop) {
    backdrop.addEventListener('click', closeNav);
  }

  navLinks.forEach(function (link) {
    link.addEventListener('click', function () {
      if (isMobileNav()) {
        closeNav();
      }
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && header.classList.contains('jt-header--nav-open')) {
      closeNav();
    }
    trapFocus(event);
  });

  window.addEventListener(
    'resize',
    function () {
      if (!isMobileNav()) {
        closeNav();
      }
    },
    { passive: true }
  );

  mobileQuery.addEventListener('change', function () {
    if (!isMobileNav()) {
      closeNav();
    }
  });

  function onScroll() {
    header.classList.toggle('jt-header--scrolled', window.scrollY > 12);
  }

  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  if (nav && isMobileNav()) {
    nav.setAttribute('aria-hidden', 'true');
  }
})();
