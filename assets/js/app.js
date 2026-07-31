/**
 * N Camera — UI interactions + motion
 */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Quantity +/- controls
  document.querySelectorAll('[data-qty]').forEach(function (wrap) {
    var input = wrap.querySelector('input');
    var minus = wrap.querySelector('[data-qty-minus]');
    var plus = wrap.querySelector('[data-qty-plus]');
    if (!input) return;

    function clamp(v) {
      var min = parseInt(input.min || '1', 10);
      var max = parseInt(input.max || '99', 10);
      return Math.min(max, Math.max(min, v));
    }

    if (minus) {
      minus.addEventListener('click', function () {
        input.value = clamp(parseInt(input.value || '1', 10) - 1);
        input.dispatchEvent(new Event('change'));
      });
    }
    if (plus) {
      plus.addEventListener('click', function () {
        input.value = clamp(parseInt(input.value || '1', 10) + 1);
        input.dispatchEvent(new Event('change'));
      });
    }
  });

  // Gallery thumbnails on product detail
  var mainImg = document.querySelector('[data-gallery-main]');
  document.querySelectorAll('[data-gallery-thumb]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var src = btn.getAttribute('data-gallery-thumb');
      if (mainImg && src) {
        mainImg.classList.add('is-fading');
        mainImg.style.opacity = '0.35';
        window.setTimeout(function () {
          mainImg.src = src;
          mainImg.style.transition = 'opacity 0.35s ease';
          mainImg.style.opacity = '1';
        }, 120);
      }
      document.querySelectorAll('[data-gallery-thumb]').forEach(function (b) {
        b.classList.remove('active');
      });
      btn.classList.add('active');
    });
  });

  // Header shadow on scroll
  var header = document.querySelector('[data-site-header]');
  if (header) {
    var onScrollHeader = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    onScrollHeader();
    window.addEventListener('scroll', onScrollHeader, { passive: true });
  }

  // Scroll reveal
  function initReveal() {
    var targets = document.querySelectorAll(
      '.section .section-head, .section [data-product-grid] > *, .section .lens-card, .section .journal-card, .newsletter > .container, .pagination-nc'
    );

    targets.forEach(function (el, i) {
      el.classList.add('reveal');
      var delay = (i % 4) + 1;
      el.classList.add('reveal-delay-' + delay);
    });

    if (reduceMotion) {
      targets.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    if (!('IntersectionObserver' in window)) {
      targets.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    targets.forEach(function (el) {
      observer.observe(el);
    });
  }

  initReveal();

  // Soft parallax on hero background
  var heroBg = document.querySelector('.hero-bg');
  if (heroBg && !reduceMotion) {
    var ticking = false;
    window.addEventListener(
      'scroll',
      function () {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(function () {
          var y = Math.min(window.scrollY * 0.25, 120);
          heroBg.style.transform = 'scale(1.05) translate3d(0, ' + y + 'px, 0)';
          ticking = false;
        });
      },
      { passive: true }
    );
  }

  // Homepage brand filter pills — fade then hide
  var filterWrap = document.querySelector('[data-brand-filter]');
  var productGrid = document.querySelector('[data-product-grid]');
  if (filterWrap && productGrid) {
    filterWrap.querySelectorAll('[data-brand]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var brandId = btn.getAttribute('data-brand');
        filterWrap.querySelectorAll('[data-brand]').forEach(function (b) {
          b.classList.remove('active');
        });
        btn.classList.add('active');

        var cards = productGrid.querySelectorAll('[data-brand-id]');
        cards.forEach(function (card) {
          var match = brandId === '0' || card.getAttribute('data-brand-id') === brandId;

          if (reduceMotion) {
            card.classList.toggle('is-hidden', !match);
            card.classList.remove('is-filtering-out');
            return;
          }

          if (!match) {
            card.classList.add('is-filtering-out');
            window.setTimeout(function () {
              if (card.classList.contains('is-filtering-out')) {
                card.classList.add('is-hidden');
              }
            }, 320);
          } else {
            card.classList.remove('is-hidden');
            // force reflow for fade-in
            void card.offsetWidth;
            card.classList.remove('is-filtering-out');
            card.classList.add('is-visible');
          }
        });
      });
    });
  }
})();
