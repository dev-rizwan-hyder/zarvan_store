/* Store UI interactions. No build step, no dependencies beyond Bootstrap's bundle. */
(function () {
    'use strict';

    function ready(fn) {
        if (document.readyState !== 'loading') fn();
        else document.addEventListener('DOMContentLoaded', fn);
    }

    /* ---- Google Translate EN / AR Header Switcher ---- */
    window.googleTranslateElementInit = function () {
        if (typeof window.google === 'undefined' || !window.google.translate) return;
        new window.google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,ar',
            autoDisplay: false
        }, 'google_translate_element');
    };

    ready(function () {
        initOptions();
        initRequiredOptions();
        initGallery();
        initQuantitySteppers();
        initAutoSubmit();
        initFlashDismiss();
        initAttributeBuilder();
        initConfirm();
        initStickyHeader();
        initCartBadgeBounce();
        initHero3DTilt();
        initVanillaTilt3D();
        initSearchOverlay();
        initFilterTabs();
        initCopyPromo();
        initNewsletterForm();
        initMagneticButtons();
        initGoogleTranslateSwitcher();
        initCountdownTimer();
        initTechoTabs();
        initPdpTabs();
        initWishlist();
        initPaymentMethodToggle();
    });

    function formatSar(num) {
        return 'SAR ' + Math.round(num).toLocaleString('en-US');
    }

    function buildComboKey(pairs) {
        pairs.sort(function (a, b) {
            return a[0].localeCompare(b[0], undefined, { numeric: true, sensitivity: 'base' });
        });
        return pairs.map(function (p) { return p[0] + ':' + p[1]; }).join('|');
    }

    /* ---- Product options (Size / Color / RAM / Storage …) ---- */
    function initOptions() {
        var form = document.getElementById('addToCartForm');
        var optionPrices = {};
        var basePrice = 0;
        var baseSale = null;

        if (form) {
            basePrice = parseFloat(form.getAttribute('data-base-price') || '0') || 0;
            var rawSale = form.getAttribute('data-base-sale-price');
            baseSale = rawSale ? parseFloat(rawSale) : null;
            if (baseSale !== null && (isNaN(baseSale) || baseSale <= 0)) baseSale = null;
            try {
                optionPrices = JSON.parse(form.getAttribute('data-option-prices') || '{}') || {};
            } catch (e) {
                optionPrices = {};
            }
        }

        function updateDisplayedPrice() {
            if (!form) return;
            var nowEl = document.querySelector('[data-price-now]');
            var wasEl = document.querySelector('[data-price-was]');
            var saveEl = document.querySelector('[data-price-save]');
            if (!nowEl) return;

            var pairs = [];
            var allSelected = true;
            form.querySelectorAll('[data-option-group]').forEach(function (group) {
                var input = group.querySelector('.option-input');
                var name = input ? (input.name || '').replace(/^options\[|\]$/g, '') : '';
                var val = input ? input.value.trim() : '';
                if (!val) {
                    allSelected = false;
                } else if (name) {
                    pairs.push([name, val]);
                }
            });

            var price = basePrice;
            var sale = baseSale;

            if (allSelected && pairs.length) {
                var key = buildComboKey(pairs);
                if (Object.prototype.hasOwnProperty.call(optionPrices, key)) {
                    var entry = optionPrices[key];
                    if (entry && typeof entry === 'object') {
                        if (entry.price !== '' && entry.price !== null && entry.price !== undefined) {
                            price = parseFloat(entry.price);
                        }
                        if (entry.sale_price !== '' && entry.sale_price !== null && entry.sale_price !== undefined) {
                            sale = parseFloat(entry.sale_price);
                            if (isNaN(sale) || sale <= 0) sale = null;
                        } else {
                            sale = null;
                        }
                    } else if (entry !== '' && entry !== null && !isNaN(parseFloat(entry))) {
                        price = parseFloat(entry);
                        sale = null;
                    }
                }
            }

            var hasSale = sale !== null && sale > 0 && sale < price;
            var effective = sale !== null && sale > 0 ? sale : price;
            nowEl.textContent = formatSar(effective);
            nowEl.classList.toggle('on-sale', hasSale || (sale !== null && sale > 0));

            if (wasEl) {
                wasEl.classList.toggle('d-none', !hasSale);
                if (hasSale) {
                    wasEl.innerHTML = '<span class="visually-hidden">Was </span>' + formatSar(price);
                }
            }
            if (saveEl) {
                var pct = hasSale && price > 0 ? Math.round((1 - sale / price) * 100) : 0;
                saveEl.classList.toggle('d-none', pct <= 0);
                if (pct > 0) saveEl.textContent = 'Save ' + pct + '%';
            }
        }

        document.querySelectorAll('[data-option-group]').forEach(function (group) {
            var input = group.querySelector('.option-input');
            var chosen = group.querySelector('[data-chosen]');
            group.querySelectorAll('.option-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    group.querySelectorAll('.option-btn').forEach(function (b) {
                        b.classList.remove('active');
                        b.setAttribute('aria-checked', 'false');
                    });
                    btn.classList.add('active');
                    btn.setAttribute('aria-checked', 'true');
                    if (input) input.value = btn.getAttribute('data-value');
                    if (chosen) chosen.textContent = btn.getAttribute('data-value');
                    group.classList.remove('has-error');
                    updateDisplayedPrice();
                });
            });
        });

        updateDisplayedPrice();
    }

    function initRequiredOptions() {
        document.querySelectorAll('form[data-require-options]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var firstMissing = null;
                form.querySelectorAll('[data-option-group]').forEach(function (group) {
                    var input = group.querySelector('.option-input');
                    if (input && !input.value) {
                        group.classList.add('has-error');
                        if (!firstMissing) firstMissing = group;
                    }
                });
                if (firstMissing) {
                    e.preventDefault();
                    var btn = firstMissing.querySelector('.option-btn');
                    if (btn) btn.focus();
                }
            });
        });
    }

    /* ---- Product gallery with smooth 3D flip/fade ---- */
    function initGallery() {
        var main = document.getElementById('mainImage');
        var thumbs = document.querySelectorAll('.thumb[data-src]');
        if (!main || !thumbs.length) return;
        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                var nextSrc = thumb.getAttribute('data-src');
                if (main.getAttribute('src') === nextSrc) return;
                main.style.display = '';
                if (main.nextElementSibling) main.nextElementSibling.style.display = '';
                main.style.opacity = '0.2';
                main.style.transform = 'perspective(900px) rotateY(10deg) scale(0.97)';
                setTimeout(function () {
                    main.src = nextSrc;
                    main.style.opacity = '1';
                    main.style.transform = 'perspective(900px) rotateY(0deg) scale(1)';
                }, 150);
                thumbs.forEach(function (t) { t.classList.remove('active'); });
                thumb.classList.add('active');
            });
        });
    }

    /* ---- Quantity steppers ---- */
    function initQuantitySteppers() {
        document.querySelectorAll('[data-qty]').forEach(function (wrap) {
            var input = wrap.querySelector('input');
            if (!input) return;
            var min = parseInt(input.getAttribute('min') || '1', 10);
            var max = input.hasAttribute('max') ? parseInt(input.getAttribute('max'), 10) : Infinity;
            var form = wrap.closest('[data-qty-form]');
            var initial = input.value;

            function sync() {
                var v = parseInt(input.value, 10);
                wrap.querySelector('[data-step="-1"]').disabled = input.disabled || v <= min;
                wrap.querySelector('[data-step="1"]').disabled = input.disabled || v >= max;
                if (form) form.classList.toggle('dirty', input.value !== initial);
            }

            wrap.querySelectorAll('[data-step]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var v = parseInt(input.value, 10) || min;
                    v = Math.min(max, Math.max(min, v + parseInt(btn.getAttribute('data-step'), 10)));
                    input.value = v;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });

            input.addEventListener('change', function () {
                var v = parseInt(input.value, 10);
                if (isNaN(v) || v < min) v = min;
                if (v > max) v = max;
                input.value = v;
                sync();
            });
            input.addEventListener('input', sync);
            sync();
        });
    }

    /* ---- Selects that submit their form on change (sort) ---- */
    function initAutoSubmit() {
        document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
            el.addEventListener('change', function () {
                if (el.form) el.form.submit();
            });
        });
    }

    /* ---- Success flash messages fade after a few seconds ---- */
    function initFlashDismiss() {
        if (typeof bootstrap === 'undefined') return;
        setTimeout(function () {
            document.querySelectorAll('.alert-flash').forEach(function (el) {
                bootstrap.Alert.getOrCreateInstance(el).close();
            });
        }, 5000);
    }

    /* ---- Confirm before destructive submits: <form data-confirm="…"> ---- */
    function initConfirm() {
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
            });
        });
    }

    /* ---- Admin: product attribute builder + per-combination option prices ----
       Rows of [name] [comma separated values]. On submit, they are written as
       attributes[Name][] hidden inputs, which the controller validates as an array. */
    function initAttributeBuilder() {
        var builder = document.querySelector('[data-attr-builder]');
        if (!builder) return;
        var list = builder.querySelector('[data-attr-rows]');
        var tpl = builder.querySelector('template');
        var form = builder.closest('form');
        var priceWrap = builder.querySelector('[data-option-prices-wrap]');
        var priceBody = builder.querySelector('[data-option-prices-body]');
        var priceCap = builder.querySelector('[data-option-prices-cap]');
        var savedPrices = {};

        if (priceWrap) {
            try {
                var parsed = JSON.parse(priceWrap.getAttribute('data-option-prices') || '{}');
                if (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) {
                    savedPrices = parsed;
                }
            } catch (e) {
                savedPrices = {};
            }
        }

        function collectAttrs() {
            var groups = [];
            list.querySelectorAll('.attr-row').forEach(function (row) {
                var key = row.querySelector('[data-attr-key]').value.trim();
                var values = row.querySelector('[data-attr-values]').value.split(',')
                    .map(function (v) { return v.trim(); })
                    .filter(Boolean);
                if (key && values.length) groups.push({ key: key, values: values });
            });
            return groups;
        }

        function captureCurrentOptionPrices() {
            if (!priceBody) return;
            priceBody.querySelectorAll('tr[data-combo-key]').forEach(function (tr) {
                var k = tr.getAttribute('data-combo-key');
                var p = tr.querySelector('[data-opt-price]').value.trim();
                var s = tr.querySelector('[data-opt-sale]').value.trim();
                if (p !== '' || s !== '') {
                    savedPrices[k] = { price: p, sale_price: s };
                } else {
                    delete savedPrices[k];
                }
            });
        }

        function cartesian(groups) {
            return groups.reduce(function (acc, group) {
                var next = [];
                acc.forEach(function (combo) {
                    group.values.forEach(function (val) {
                        next.push(combo.concat([[group.key, val]]));
                    });
                });
                return next;
            }, [[]]);
        }

        function escapeAttr(str) {
            return String(str).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function renderOptionPrices() {
            if (!priceWrap || !priceBody) return;
            captureCurrentOptionPrices();
            var groups = collectAttrs();
            if (!groups.length) {
                priceWrap.classList.add('d-none');
                priceBody.innerHTML = '';
                if (priceCap) priceCap.classList.add('d-none');
                return;
            }

            var combos = cartesian(groups);
            var capped = combos.length > 100;
            if (capped) combos = combos.slice(0, 100);

            priceBody.innerHTML = combos.map(function (pairs) {
                var key = buildComboKey(pairs.slice());
                var label = pairs.map(function (p) { return escapeAttr(p[0] + ': ' + p[1]); }).join(' <span class="text-muted mx-1">/</span> ');
                var existing = savedPrices[key];
                var pVal = '';
                var sVal = '';
                if (existing && typeof existing === 'object') {
                    pVal = existing.price !== null && existing.price !== undefined ? existing.price : '';
                    sVal = existing.sale_price !== null && existing.sale_price !== undefined ? existing.sale_price : '';
                } else if (existing !== null && existing !== undefined) {
                    pVal = existing;
                }
                var ek = escapeAttr(key);
                return '<tr data-combo-key="' + ek + '">'
                    + '<td class="small fw-medium">' + label + '</td>'
                    + '<td><input type="number" step="0.01" min="0" class="form-control form-control-sm num" data-opt-price name="option_prices[' + ek + '][price]" value="' + escapeAttr(pVal) + '" placeholder="Base price"></td>'
                    + '<td><input type="number" step="0.01" min="0" class="form-control form-control-sm num" data-opt-sale name="option_prices[' + ek + '][sale_price]" value="' + escapeAttr(sVal) + '" placeholder="Optional"></td>'
                    + '</tr>';
            }).join('');

            priceWrap.classList.remove('d-none');
            if (priceCap) priceCap.classList.toggle('d-none', !capped);
        }

        function bindRow(row) {
            var rm = row.querySelector('[data-attr-remove]');
            if (rm) rm.addEventListener('click', function () {
                row.remove();
                renderOptionPrices();
            });
            row.querySelectorAll('input').forEach(function (inp) {
                inp.addEventListener('input', renderOptionPrices);
            });
        }

        list.querySelectorAll('.attr-row').forEach(bindRow);
        renderOptionPrices();

        builder.querySelector('[data-attr-add]').addEventListener('click', function () {
            var row = tpl.content.firstElementChild.cloneNode(true);
            list.appendChild(row);
            bindRow(row);
            row.querySelector('input').focus();
        });

        if (!form) return;
        form.addEventListener('submit', function () {
            form.querySelectorAll('input[data-attr-generated]').forEach(function (el) { el.remove(); });
            list.querySelectorAll('.attr-row').forEach(function (row) {
                var key = row.querySelector('[data-attr-key]').value.trim();
                var values = row.querySelector('[data-attr-values]').value.split(',')
                    .map(function (v) { return v.trim(); })
                    .filter(Boolean);
                if (!key || !values.length) return;
                values.forEach(function (v) {
                    var hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'attributes[' + key + '][]';
                    hidden.value = v;
                    hidden.setAttribute('data-attr-generated', '');
                    form.appendChild(hidden);
                });
            });
        });
    }

    function prefersReducedMotion() {
        return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    function isTouchDevice() {
        return ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
    }

    /* ---- 3D Hero Stage Mouse-Tracked Tilt ---- */
    function initHero3DTilt() {
        if (prefersReducedMotion() || isTouchDevice()) return;
        var hero = document.querySelector('.cinema-hero');
        var inner = hero ? hero.querySelector('.cinema-hero-inner') : null;
        if (!hero || !inner) return;
        hero.addEventListener('mousemove', function (e) {
            var r = hero.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            inner.style.transform = 'rotateY(' + (x * 4.5).toFixed(2) + 'deg) rotateX(' + (-y * 4.5).toFixed(2) + 'deg)';
        });
        hero.addEventListener('mouseleave', function () {
            inner.style.transform = 'rotateY(0deg) rotateX(0deg)';
        });
    }

    /* ---- VanillaTilt 3D on Bento, Product Cards, and PDP Stage ---- */
    function initVanillaTilt3D() {
        if (prefersReducedMotion() || isTouchDevice() || typeof window.VanillaTilt === 'undefined') return;
        var bento = document.querySelectorAll('.bento-tile');
        if (bento.length) {
            window.VanillaTilt.init(bento, {
                max: 10,
                speed: 400,
                glare: true,
                'max-glare': 0.18,
                perspective: 1000
            });
        }
        var cards = document.querySelectorAll('.product-card--flagship');
        if (cards.length) {
            window.VanillaTilt.init(cards, {
                max: 7,
                speed: 400,
                glare: true,
                'max-glare': 0.12,
                perspective: 1000
            });
        }
        var pdpMedia = document.querySelectorAll('.pdp-gallery .media');
        if (pdpMedia.length) {
            window.VanillaTilt.init(pdpMedia, {
                max: 6,
                speed: 450,
                glare: true,
                'max-glare': 0.1,
                perspective: 1000
            });
        }
    }

    /* ---- Sticky header blur & shadow past 40px ---- */
    function initStickyHeader() {
        var header = document.querySelector('.site-header');
        if (!header) return;
        function sync() {
            header.classList.toggle('is-scrolled', window.scrollY > 40);
        }
        window.addEventListener('scroll', sync, { passive: true });
        sync();
    }

    /* ---- Cart badge bounce on add-to-cart flash or click ---- */
    function initCartBadgeBounce() {
        var badge = document.querySelector('.header-actions .count');
        if (!badge || prefersReducedMotion()) return;
        if (document.querySelector('.alert-flash')) {
            badge.classList.add('is-bouncing');
        }
        document.querySelectorAll('form[action*="/cart/add"]').forEach(function (f) {
            f.addEventListener('submit', function () {
                badge.classList.remove('is-bouncing');
                void badge.offsetWidth;
                badge.classList.add('is-bouncing');
            });
        });
    }

    /* ---- GSAP 3 + ScrollTrigger entrance & scroll reveals ---- */
    function initGsapAnimations() {
        if (prefersReducedMotion() || typeof window.gsap === 'undefined') return;
        var gsap = window.gsap;
        if (typeof window.ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(window.ScrollTrigger);
        }

        var heroEls = document.querySelectorAll('[data-hero-stagger]');
        if (heroEls.length) {
            gsap.from(heroEls, {
                y: 20,
                opacity: 0,
                duration: 0.7,
                stagger: 0.1,
                ease: 'power3.out',
                clearProps: 'transform,opacity'
            });
        }

        if (typeof window.ScrollTrigger !== 'undefined') {
            var heroBg = document.querySelector('[data-parallax-hero] img');
            if (heroBg) {
                gsap.to(heroBg, {
                    yPercent: 14,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: '.cinema-hero',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true
                    }
                });
            }

            var promoBg = document.querySelector('[data-parallax-promo] img');
            if (promoBg) {
                gsap.to(promoBg, {
                    yPercent: 10,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: '.split-lookbook',
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: true
                    }
                });
            }

            document.querySelectorAll('[data-reveal-section]').forEach(function (sec) {
                var head = sec.querySelector('.section-head');
                if (head) {
                    gsap.from(head, {
                        opacity: 0,
                        y: 28,
                        duration: 0.7,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: sec,
                            start: 'top 88%',
                            once: true
                        }
                    });
                }
                var items = sec.querySelectorAll('[data-reveal-item]');
                if (items.length) {
                    gsap.from(items, {
                        opacity: 0,
                        y: 28,
                        duration: 0.72,
                        stagger: 0.07,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: sec,
                            start: 'top 86%',
                            once: true
                        }
                    });
                } else {
                    gsap.from(sec, {
                        opacity: 0,
                        y: 28,
                        duration: 0.72,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: sec,
                            start: 'top 88%',
                            once: true
                        }
                    });
                }
            });
        }
    }

    /* ---- Velocity-Responsive Kinetic Marquee ---- */
    function initKineticMarquee() {
        var marquee = document.querySelector('.brand-marquee');
        var track = marquee ? marquee.querySelector('.marquee-track') : null;
        if (!marquee || !track || prefersReducedMotion()) return;

        marquee.addEventListener('mouseenter', function () {
            track.style.animationPlayState = 'paused';
        });
        marquee.addEventListener('mouseleave', function () {
            track.style.animationPlayState = 'running';
        });

        if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
            var baseSpeed = 28;
            var boostTimeout = null;
            window.ScrollTrigger.create({
                onUpdate: function (self) {
                    var vel = Math.min(3.0, Math.abs(self.getVelocity()) / 900);
                    var dur = Math.max(9, baseSpeed / (1 + vel));
                    track.style.animationDuration = dur.toFixed(2) + 's';
                    clearTimeout(boostTimeout);
                    boostTimeout = setTimeout(function () {
                        track.style.animationDuration = baseSpeed + 's';
                    }, 180);
                }
            });
        }
    }

    /* ---- Full-Screen Search Overlay ---- */
    function initSearchOverlay() {
        var overlay = document.getElementById('searchOverlay');
        var input = document.getElementById('searchOverlayInput');
        if (!overlay) return;

        function open() {
            overlay.classList.add('is-open');
            overlay.setAttribute('aria-hidden', 'false');
            setTimeout(function () { if (input) input.focus(); }, 120);
        }
        function close() {
            overlay.classList.remove('is-open');
            overlay.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('[data-search-open]').forEach(function (btn) {
            btn.addEventListener('click', open);
        });
        document.querySelectorAll('[data-search-close]').forEach(function (btn) {
            btn.addEventListener('click', close);
        });
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.classList.contains('is-open')) close();
        });
    }

    /* ---- Interactive Filterable Product Showcase ---- */
    function initFilterTabs() {
        var tabs = document.querySelectorAll('[data-filter-tab]');
        var grid = document.querySelector('[data-filter-grid]');
        if (!tabs.length || !grid) return;
        var items = grid.querySelectorAll('[data-product-cat]');

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.getAttribute('data-filter-tab');
                tabs.forEach(function (t) {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });
                tab.classList.add('active');
                tab.setAttribute('aria-selected', 'true');

                items.forEach(function (item) {
                    var match = target === 'all' || item.getAttribute('data-product-cat') === target;
                    item.style.display = match ? '' : 'none';
                });
            });
        });
    }

    /* ---- Copy Promo Code ---- */
    function initCopyPromo() {
        document.querySelectorAll('[data-copy-code]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var code = btn.getAttribute('data-copy-code');
                var status = btn.querySelector('.copy-status');
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code).catch(function () {});
                }
                if (status) {
                    status.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied';
                    setTimeout(function () {
                        status.innerHTML = '<i class="bi bi-copy me-1"></i>Copy code';
                    }, 2200);
                }
            });
        });
    }

    /* ---- Footer Newsletter Feedback ---- */
    function initNewsletterForm() {
        document.querySelectorAll('[data-newsletter-form]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var msg = form.nextElementSibling;
                if (msg) msg.textContent = 'Thank you. You are on the list.';
                form.reset();
            });
        });
    }

    /* ---- Magnetic CTA Pull ---- */
    function initMagneticButtons() {
        if (prefersReducedMotion()) return;
        document.querySelectorAll('[data-magnetic]').forEach(function (btn) {
            btn.addEventListener('mousemove', function (e) {
                var r = btn.getBoundingClientRect();
                var x = (e.clientX - r.left - r.width / 2) * 0.18;
                var y = (e.clientY - r.top - r.height / 2) * 0.18;
                btn.style.transform = 'translate(' + x.toFixed(1) + 'px, ' + y.toFixed(1) + 'px)';
            });
            btn.addEventListener('mouseleave', function () {
                btn.style.transform = '';
            });
        });
    }

    /* ---- Google Translate EN / AR Header Switcher ---- */
    function getCurrentGtLang() {
        var match = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
        if (match && match[1] && match[1].indexOf('/ar') !== -1) return 'ar';
        return 'en';
    }

    function applyLangUI(lang) {
        var isAr = lang === 'ar';
        document.documentElement.setAttribute('lang', isAr ? 'ar' : 'en');
        document.documentElement.setAttribute('dir', isAr ? 'rtl' : 'ltr');
        document.querySelectorAll('[data-gt-lang]').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-gt-lang') === lang);
        });
    }

    function initGoogleTranslateSwitcher() {
        var buttons = document.querySelectorAll('[data-gt-lang]');
        if (!buttons.length) return;

        applyLangUI(getCurrentGtLang());

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var lang = btn.getAttribute('data-gt-lang');
                var val = lang === 'ar' ? '/en/ar' : '/en/en';
                document.cookie = 'googtrans=' + val + '; path=/';
                document.cookie = 'googtrans=' + val + '; path=/; domain=' + location.hostname;
                applyLangUI(lang);

                var select = document.querySelector('.goog-te-combo');
                if (select) {
                    select.value = lang;
                    select.dispatchEvent(new Event('change'));
                } else {
                    window.location.reload();
                }
            });
        });
    }

    /* ---- Deals of the Day Countdown Timer ---- */
    function initCountdownTimer() {
        var box = document.querySelector('[data-countdown]');
        if (!box) return;
        var hEl = box.querySelector('[data-cd-h]');
        var mEl = box.querySelector('[data-cd-m]');
        var sEl = box.querySelector('[data-cd-s]');
        var totalSeconds = 8 * 3600 + 45 * 60 + 30;

        function render() {
            var h = Math.floor(totalSeconds / 3600);
            var m = Math.floor((totalSeconds % 3600) / 60);
            var s = totalSeconds % 60;
            if (hEl) hEl.textContent = String(h).padStart(2, '0');
            if (mEl) mEl.textContent = String(m).padStart(2, '0');
            if (sEl) sEl.textContent = String(s).padStart(2, '0');
        }
        render();
        setInterval(function () {
            totalSeconds = totalSeconds > 0 ? totalSeconds - 1 : 8 * 3600 + 45 * 60 + 30;
            render();
        }, 1000);
    }

    /* ---- Techo Homepage Product Tabs ---- */
    function initTechoTabs() {
        var tabs = document.querySelectorAll('[data-techo-tab]');
        if (!tabs.length) return;
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.getAttribute('data-techo-tab');
                tabs.forEach(function (t) {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });
                tab.classList.add('active');
                tab.setAttribute('aria-selected', 'true');
                document.querySelectorAll('[data-techo-pane]').forEach(function (pane) {
                    pane.classList.toggle('d-none', pane.getAttribute('data-techo-pane') !== target);
                });
            });
        });
    }

    /* ---- PDP Description / Specs / Shipping Tabs ---- */
    function initPdpTabs() {
        var tabs = document.querySelectorAll('[data-pdp-tab]');
        if (!tabs.length) return;
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.getAttribute('data-pdp-tab');
                tabs.forEach(function (t) {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });
                tab.classList.add('active');
                tab.setAttribute('aria-selected', 'true');
                document.querySelectorAll('[data-pdp-pane]').forEach(function (pane) {
                    pane.classList.toggle('d-none', pane.getAttribute('data-pdp-pane') !== target);
                });
            });
        });
    }

    /* ---- Client-Side Wishlist Counter ---- */
    function initWishlist() {
        var badge = document.getElementById('wishlistCount');
        var count = parseInt(localStorage.getItem('zarvan_wishlist_count') || '0', 10);
        if (badge) badge.textContent = count;
        document.querySelectorAll('[data-wishlist-btn]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var active = btn.classList.toggle('text-danger');
                count = Math.max(0, count + (active ? 1 : -1));
                localStorage.setItem('zarvan_wishlist_count', String(count));
                if (badge) badge.textContent = count;
            });
        });
    }

    /* ---- Checkout Payment Method Toggle (COD / Bank Transfer) ---- */
    function initPaymentMethodToggle() {
        var box = document.getElementById('bankDetailsBox');
        var radios = document.querySelectorAll('input[name="payment_method"]');
        if (!box || !radios.length) return;
        function sync() {
            var checked = document.querySelector('input[name="payment_method"]:checked');
            box.classList.toggle('d-none', !checked || checked.value !== 'bank_transfer');
        }
        radios.forEach(function (r) { r.addEventListener('change', sync); });
        sync();
    }
})();
