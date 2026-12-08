(function () {
  'use strict';

  const menuButton = document.getElementById('motortenMobileMenu');
  const nav = document.getElementById('motortenNavRow');

  if (menuButton && nav) {
    const closeMenu = function () {
      nav.classList.remove('mobile-open');
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.setAttribute('aria-label', 'باز کردن منو');
    };

    menuButton.addEventListener('click', function () {
      const opened = nav.classList.toggle('mobile-open');
      menuButton.setAttribute('aria-expanded', opened ? 'true' : 'false');
      menuButton.setAttribute('aria-label', opened ? 'بستن منو' : 'باز کردن منو');
    });

    nav.addEventListener('click', function (event) {
      if (event.target.closest('a')) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('mobile-open')) {
        closeMenu();
        menuButton.focus();
      }
    });

    document.addEventListener('click', function (event) {
      if (!nav.contains(event.target) && !menuButton.contains(event.target)) {
        closeMenu();
      }
    });
  }

  const slider = document.getElementById('motortenHeroSlider');
  if (slider) {
    const slides = Array.from(slider.querySelectorAll('[data-motorten-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-motorten-dot]'));
    const pauseButton = slider.querySelector('[data-motorten-toggle]');
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
    let active = Math.max(0, slides.findIndex(function (slide) { return slide.classList.contains('is-active'); }));
    let timer = null;
    let userPaused = Boolean(reducedMotion && reducedMotion.matches);
    let hovered = false;
    let focused = false;
    let pageHidden = document.hidden;

    function updatePauseButton() {
      if (!pauseButton) return;
      const paused = userPaused || pageHidden || Boolean(reducedMotion && reducedMotion.matches);
      pauseButton.setAttribute('aria-pressed', paused ? 'true' : 'false');
      pauseButton.setAttribute('aria-label', paused ? 'شروع نمایش خودکار بنرها' : 'توقف نمایش خودکار بنرها');
      const icon = pauseButton.querySelector('span');
      if (icon) icon.textContent = paused ? '▶' : 'Ⅱ';
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
      updatePauseButton();
    }

    function start(force) {
      if (timer || userPaused || pageHidden || (reducedMotion && reducedMotion.matches) || slides.length < 2 || (!force && (hovered || focused))) {
        updatePauseButton();
        return;
      }
      timer = window.setInterval(function () { go(active + 1, false); }, 7000);
      updatePauseButton();
    }

    function go(index, manual) {
      if (!slides.length) return;
      active = (index + slides.length) % slides.length;

      slides.forEach(function (slide, i) {
        const isActive = i === active;
        slide.classList.toggle('is-active', isActive);
        slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        if (isActive) slide.removeAttribute('inert');
        else slide.setAttribute('inert', '');
        slide.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach(function (node) {
          if (isActive) {
            if (node.hasAttribute('data-motorten-original-tabindex')) {
              const original = node.getAttribute('data-motorten-original-tabindex');
              node.removeAttribute('data-motorten-original-tabindex');
              if (original === '') node.removeAttribute('tabindex');
              else node.setAttribute('tabindex', original);
            } else if (node.getAttribute('tabindex') === '-1') {
              node.removeAttribute('tabindex');
            }
          } else {
            if (!node.hasAttribute('data-motorten-original-tabindex')) {
              node.setAttribute('data-motorten-original-tabindex', node.hasAttribute('tabindex') ? node.getAttribute('tabindex') : '');
            }
            node.setAttribute('tabindex', '-1');
          }
        });
      });

      dots.forEach(function (dot, i) {
        const selected = i === active;
        dot.classList.toggle('active', selected);
        dot.setAttribute('aria-pressed', selected ? 'true' : 'false');
      });

      if (manual) {
        userPaused = true;
        stop();
      }
    }

    slider.querySelectorAll('[data-motorten-prev]').forEach(function (button) {
      button.addEventListener('click', function () { go(active - 1, true); });
    });
    slider.querySelectorAll('[data-motorten-next]').forEach(function (button) {
      button.addEventListener('click', function () { go(active + 1, true); });
    });
    dots.forEach(function (dot) {
      dot.addEventListener('click', function () { go(Number(dot.dataset.motortenDot), true); });
    });

    if (pauseButton) {
      pauseButton.addEventListener('click', function () {
        userPaused = !userPaused;
        if (userPaused) {
          stop();
        } else {
          // Explicit user intent may resume playback while the pointer/focus is still on the control.
          start(true);
        }
      });
    }

    slider.addEventListener('mouseenter', function () { hovered = true; stop(); });
    slider.addEventListener('mouseleave', function () { hovered = false; start(); });
    slider.addEventListener('focusin', function (event) {
      if (event.target.closest('[data-motorten-toggle]')) return;
      focused = true;
      stop();
    });
    slider.addEventListener('focusout', function (event) {
      if (!slider.contains(event.relatedTarget)) {
        focused = false;
        start();
      }
    });
    slider.addEventListener('touchstart', function () { userPaused = true; stop(); }, { passive: true });

    document.addEventListener('visibilitychange', function () {
      pageHidden = document.hidden;
      if (pageHidden) stop();
      else start();
    });

    if (reducedMotion && typeof reducedMotion.addEventListener === 'function') {
      reducedMotion.addEventListener('change', function (event) {
        if (event.matches) stop();
        else start();
      });
    }

    go(active, false);
    start();
  }
})();
