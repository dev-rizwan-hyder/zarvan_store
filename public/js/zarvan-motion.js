/* ZARVAN Spatial Motion & GSAP ScrollTrigger Choreography */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  function reducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function isTouch() {
    return ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
  }

  ready(function () {
    initCartDrawerScale();
    initSpecularSpotlights();
    initMagneticPull();
    initFooterWatermarkParallax();
    initSpatialScrollChoreography();
  });

  /* ---- 3D Slide-Out Cart Drawer Backdrop Scale ---- */
  function initCartDrawerScale() {
    var drawer = document.getElementById('cartDrawer');
    var shell = document.getElementById('zarvan-page-shell');
    if (!drawer || !shell) return;

    drawer.addEventListener('show.bs.offcanvas', function () {
      shell.classList.add('is-drawer-open');
    });
    drawer.addEventListener('hide.bs.offcanvas', function () {
      shell.classList.remove('is-drawer-open');
    });
  }

  /* ---- Specular Light Sweep on Bento, Product Cards & PDP Stage ---- */
  function initSpecularSpotlights() {
    if (reducedMotion() || isTouch()) return;
    document.querySelectorAll('.bento-tile, .product-card--flagship, .pdp-gallery .media').forEach(function (el) {
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        var x = ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%';
        var y = ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%';
        el.style.setProperty('--mx', x);
        el.style.setProperty('--my', y);
      });
    });
  }

  /* ---- Magnetic Hover Pull on Gold CTAs & Cart Button ---- */
  function initMagneticPull() {
    if (reducedMotion() || isTouch()) return;
    document.querySelectorAll('.btn-magnetic, .btn-primary, [data-bs-target="#cartDrawer"]').forEach(function (el) {
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        var x = (e.clientX - r.left - r.width / 2) * 0.22;
        var y = (e.clientY - r.top - r.height / 2) * 0.22;
        el.style.transform = 'translate3d(' + x.toFixed(1) + 'px, ' + y.toFixed(1) + 'px, 0)';
      });
      el.addEventListener('mouseleave', function () {
        el.style.transform = '';
      });
    });
  }

  /* ---- Monumental Footer Watermark Mouse Parallax ---- */
  function initFooterWatermarkParallax() {
    if (reducedMotion() || isTouch()) return;
    var footer = document.querySelector('.site-footer');
    var mark = footer ? footer.querySelector('.footer-watermark') : null;
    if (!footer || !mark) return;
    footer.addEventListener('mousemove', function (e) {
      var r = footer.getBoundingClientRect();
      var x = ((e.clientX - r.left) / r.width - 0.5) * 34;
      var y = ((e.clientY - r.top) / r.height - 0.5) * 16;
      mark.style.transform = 'translate3d(' + x.toFixed(1) + 'px, ' + y.toFixed(1) + 'px, 0)';
    });
    footer.addEventListener('mouseleave', function () {
      mark.style.transform = '';
    });
  }

  /* ---- GSAP + ScrollTrigger Inertial Choreography ---- */
  function initSpatialScrollChoreography() {
    if (reducedMotion() || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
    var gsap = window.gsap;
    var ScrollTrigger = window.ScrollTrigger;
    gsap.registerPlugin(ScrollTrigger);

    // Inertial scroll-linked hero zoom-out
    var heroBg = document.querySelector('.cinema-hero-bg');
    if (heroBg) {
      gsap.to(heroBg, {
        scale: 1.12,
        opacity: 0.12,
        ease: 'none',
        scrollTrigger: {
          trigger: '.cinema-hero',
          start: 'top top',
          end: 'bottom top',
          scrub: 0.8
        }
      });
    }

    // Noticeable Velocity-Responsive Marquee Skew & Tilt
    var marquee = document.querySelector('.brand-marquee');
    if (marquee) {
      var resetSkew = null;
      ScrollTrigger.create({
        onUpdate: function (self) {
          var v = Math.max(-9, Math.min(9, self.getVelocity() / 280));
          marquee.style.transform = 'perspective(900px) rotateX(' + (Math.abs(v) * 1.8).toFixed(2) + 'deg) skewX(' + (-v * 1.25).toFixed(2) + 'deg)';
          clearTimeout(resetSkew);
          resetSkew = setTimeout(function () {
            marquee.style.transform = '';
          }, 160);
        }
      });
    }

    // Scrubbed 3D Craftsmanship Layered Frames
    document.querySelectorAll('[data-scrub-frame]').forEach(function (frame, idx) {
      gsap.fromTo(frame,
        { y: idx % 2 === 0 ? 55 : 95, rotationX: 8, transformPerspective: 1100 },
        {
          y: idx % 2 === 0 ? -35 : -65,
          rotationX: -2,
          ease: 'none',
          scrollTrigger: {
            trigger: '.craft-split',
            start: 'top bottom',
            end: 'bottom top',
            scrub: 0.8
          }
        }
      );
    });

    window.addEventListener('load', function () {
      ScrollTrigger.refresh();
    });
  }
})();
