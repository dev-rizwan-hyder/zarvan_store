/* ZARVAN Techo Layered 3-Slide Hero Choreography */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    var wrap = document.querySelector('[data-techo-hero]');
    if (!wrap) return;

    var slides = Array.prototype.slice.call(wrap.querySelectorAll('.techo-slide-item'));
    var dots = Array.prototype.slice.call(wrap.querySelectorAll('.techo-dot'));
    if (!slides.length) return;

    var current = 0;
    var timer = null;
    var paused = false;
    var touchStartX = 0;
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animateSlide(slide, dir) {
      if (reducedMotion || typeof window.gsap === 'undefined') return;
      var gsap = window.gsap;

      var wm = slide.querySelector('.techo-wm');
      var prod = slide.querySelector('.techo-prod');
      var eyebrow = slide.querySelector('.techo-eyebrow');
      var title = slide.querySelector('.techo-title');
      var sub = slide.querySelector('.techo-sub');
      var cta = slide.querySelector('.techo-cta');

      var tl = gsap.timeline();
      if (wm) {
        tl.fromTo(wm, { x: dir * 180, opacity: 0 }, { x: 0, opacity: 1, duration: 1.0, ease: 'power3.out' }, 0);
      }
      if (prod) {
        var prodFromX = slide.classList.contains('slide-left-prod') ? -120 : 120;
        tl.fromTo(prod, { x: prodFromX, opacity: 0 }, { x: 0, opacity: 1, duration: 0.8, ease: 'power3.out' }, 0.08);
      }
      if (eyebrow) {
        tl.fromTo(eyebrow, { y: -18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.55, ease: 'power3.out' }, 0.14);
      }
      if (title) {
        tl.fromTo(title, { scale: 1.25, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.72, ease: 'power3.out' }, 0.2);
      }
      if (sub) {
        tl.fromTo(sub, { y: 16, opacity: 0 }, { y: 0, opacity: 1, duration: 0.55, ease: 'power3.out' }, 0.32);
      }
      if (cta) {
        tl.fromTo(cta,
          { rotateY: 90, scale: 0.85, opacity: 0 },
          { rotateY: 0, scale: 1, opacity: 1, duration: 0.65, ease: 'power3.out' },
          0.44
        );
      }
    }

    function goTo(index) {
      var next = (index + slides.length) % slides.length;
      if (next === current && slides[current].classList.contains('is-active')) return;
      var dir = next > current ? 1 : -1;

      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === next); });
      dots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === next);
        d.setAttribute('aria-current', i === next ? 'true' : 'false');
      });

      current = next;
      animateSlide(slides[current], dir);
    }

    function startAuto() {
      stopAuto();
      timer = setInterval(function () {
        if (!paused) goTo(current + 1);
      }, 5000);
    }

    function stopAuto() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () {
        goTo(i);
        startAuto();
      });
    });

    wrap.addEventListener('mouseenter', function () { paused = true; });
    wrap.addEventListener('mouseleave', function () { paused = false; });

    wrap.addEventListener('touchstart', function (e) {
      touchStartX = e.changedTouches[0].clientX;
    }, { passive: true });
    wrap.addEventListener('touchend', function (e) {
      var dx = e.changedTouches[0].clientX - touchStartX;
      if (Math.abs(dx) > 45) {
        goTo(dx < 0 ? current + 1 : current - 1);
        startAuto();
      }
    }, { passive: true });

    // Initial entrance on Slide 1
    animateSlide(slides[0], 1);
    startAuto();
  });
})();
