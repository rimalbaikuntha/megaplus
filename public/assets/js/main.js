/* ==========================================================================
   Mega Plus Tours and Travels — front-end behaviour
   Vanilla ES2017+, no dependencies, progressive enhancement throughout.
   ========================================================================== */
(function () {
    'use strict';

    var $  = function (sel, ctx) { return (ctx || document).querySelector(sel); };
    var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var MP = window.MP || {};
    window.MP = MP;

    /* ------------------------------------------------------------ toasts */
    var toastStack;
    function toast(message, type) {
        if (!toastStack) {
            toastStack = document.createElement('div');
            toastStack.className = 'toast-stack';
            toastStack.setAttribute('role', 'status');
            toastStack.setAttribute('aria-live', 'polite');
            document.body.appendChild(toastStack);
        }
        var icon = type === 'error'
            ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v5M12 16h.01"/></svg>'
            : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>';
        var el = document.createElement('div');
        el.className = 'toast toast--' + (type || 'success');
        el.innerHTML = icon + '<span></span>';
        el.lastChild.textContent = message;
        toastStack.appendChild(el);
        setTimeout(function () {
            el.classList.add('is-leaving');
            setTimeout(function () { el.remove(); }, 320);
        }, 4800);
    }
    MP.toast = toast;

    /* ------------------------------------------------------------ header */
    (function header() {
        var head = $('.site-header');
        if (!head) return;
        var hero = $('[data-header-watch]');
        var lastY = window.scrollY;
        var threshold = hero ? Math.max(90, hero.offsetHeight - 120) : 40;

        function update() {
            var y = window.scrollY;
            head.dataset.mode = (hero && y < threshold) ? 'float' : 'solid';
            // hide on scroll down, reveal on scroll up — only well past the fold
            if (y > 420 && y > lastY + 6) head.classList.add('is-hidden');
            else if (y < lastY - 6 || y < 420) head.classList.remove('is-hidden');
            lastY = y;
        }

        update();
        window.addEventListener('scroll', function () {
            window.requestAnimationFrame(update);
        }, { passive: true });
        window.addEventListener('resize', function () {
            threshold = hero ? Math.max(90, hero.offsetHeight - 120) : 40;
        });
    })();

    /* ------------------------------------------------------- mobile nav */
    (function mobileNav() {
        var drawer = $('#mobileNav');
        var openBtn = $('[data-nav-open]');
        var closeBtn = $('[data-nav-close]');
        if (!drawer || !openBtn) return;

        function open() {
            drawer.classList.add('is-open');
            document.body.classList.add('is-locked');
            openBtn.setAttribute('aria-expanded', 'true');
            $$('.mnav-link', drawer).forEach(function (link, i) {
                link.style.animationDelay = (0.05 + i * 0.045) + 's';
            });
            var first = $('.mobile-nav__close', drawer);
            if (first) first.focus();
        }
        function close() {
            drawer.classList.remove('is-open');
            document.body.classList.remove('is-locked');
            openBtn.setAttribute('aria-expanded', 'false');
            openBtn.focus();
        }

        openBtn.addEventListener('click', open);
        if (closeBtn) closeBtn.addEventListener('click', close);
        drawer.addEventListener('click', function (e) {
            if (e.target.closest('a')) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && drawer.classList.contains('is-open')) close();
        });
    })();

    /* ------------------------------------------------- dropdown utilities */
    (function utilMenus() {
        $$('[data-util]').forEach(function (util) {
            var btn = $('.util-btn', util);
            if (!btn) return;
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                var wasOpen = util.classList.contains('is-open');
                $$('[data-util]').forEach(function (u) { u.classList.remove('is-open'); });
                util.classList.toggle('is-open', !wasOpen);
                btn.setAttribute('aria-expanded', String(!wasOpen));
            });
        });
        document.addEventListener('click', function () {
            $$('[data-util]').forEach(function (u) {
                u.classList.remove('is-open');
                var b = $('.util-btn', u);
                if (b) b.setAttribute('aria-expanded', 'false');
            });
        });
    })();

    /* ------------------------------------------------- announcement bar */
    (function announce() {
        var bar = $('[data-announce]');
        if (!bar) return;
        var key = 'mp_announce_' + (bar.dataset.announce || '1');
        if (sessionStorage.getItem(key) === 'closed') { bar.classList.add('is-closed'); return; }
        var btn = $('.announce__close', bar);
        if (btn) btn.addEventListener('click', function () {
            bar.classList.add('is-closed');
            try { sessionStorage.setItem(key, 'closed'); } catch (e) {}
        });
    })();

    /* --------------------------------------------------- hero slideshow */
    (function heroSlides() {
        var hero = $('[data-hero]');
        if (!hero) return;
        var slides = $$('.hero__slide', hero);
        var dots = $$('.hero__dot', hero);
        if (slides.length < 2) return;

        var index = 0, timer = null, DURATION = 7000;

        function show(n) {
            index = (n + slides.length) % slides.length;
            slides.forEach(function (s, i) { s.classList.toggle('is-active', i === index); });
            dots.forEach(function (d, i) {
                d.classList.remove('is-active');
                d.setAttribute('aria-selected', String(i === index));
            });
            // restart the dot progress animation
            if (dots[index]) {
                void dots[index].offsetWidth;
                dots[index].classList.add('is-active');
            }
        }
        function start() {
            if (reduceMotion) return;
            stop();
            timer = setInterval(function () { show(index + 1); }, DURATION);
        }
        function stop() { if (timer) { clearInterval(timer); timer = null; } }

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () { show(i); start(); });
        });

        show(0);
        start();

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) stop(); else start();
        });
    })();

    /* ------------------------------------------------------ scroll reveal */
    (function reveal() {
        var items = $$('.reveal');
        if (!items.length) return;
        if (reduceMotion || !('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('is-in'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    io.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        items.forEach(function (el) { io.observe(el); });
    })();

    /* ----------------------------------------------------- count-up stats */
    (function counters() {
        var nums = $$('[data-count-to]');
        if (!nums.length || !('IntersectionObserver' in window)) {
            nums.forEach(function (n) { n.textContent = n.dataset.countTo + (n.dataset.suffix || ''); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                io.unobserve(el);
                var target = parseFloat(el.dataset.countTo) || 0;
                var suffix = el.dataset.suffix || '';
                if (reduceMotion) { el.textContent = target.toLocaleString() + suffix; return; }
                var started = null, DUR = 1500;
                function step(ts) {
                    if (!started) started = ts;
                    var p = Math.min((ts - started) / DUR, 1);
                    var eased = 1 - Math.pow(1 - p, 3);
                    var value = target * eased;
                    el.textContent = (target % 1 === 0 ? Math.round(value).toLocaleString() : value.toFixed(1)) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        }, { threshold: 0.4 });
        nums.forEach(function (n) { io.observe(n); });
    })();

    /* -------------------------------------------------------------- tabs */
    (function tabs() {
        $$('[data-tabs]').forEach(function (group) {
            var buttons = $$('[data-tab]', group);
            var panels = $$('[data-panel]', group);
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var name = btn.dataset.tab;
                    buttons.forEach(function (b) {
                        var on = b === btn;
                        b.classList.toggle('is-active', on);
                        b.setAttribute('aria-selected', String(on));
                    });
                    panels.forEach(function (p) {
                        p.classList.toggle('is-active', p.dataset.panel === name);
                    });
                });
            });
        });
    })();

    /* -------------------------------------------------- accordion / FAQ */
    (function accordions() {
        $$('[data-accordion]').forEach(function (group) {
            var single = group.dataset.accordion === 'single';
            $$('[data-acc-toggle]', group).forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var item = btn.closest('[data-acc-item]');
                    if (!item) return;
                    var open = item.classList.contains('is-open');
                    if (single) {
                        $$('[data-acc-item]', group).forEach(function (other) {
                            other.classList.remove('is-open');
                            var b = $('[data-acc-toggle]', other);
                            if (b) b.setAttribute('aria-expanded', 'false');
                        });
                    }
                    item.classList.toggle('is-open', !open);
                    btn.setAttribute('aria-expanded', String(!open));
                });
            });
        });

        var expandAll = $('[data-expand-all]');
        if (expandAll) {
            expandAll.addEventListener('click', function () {
                var target = $(expandAll.dataset.expandAll);
                if (!target) return;
                var items = $$('[data-acc-item]', target);
                var anyClosed = items.some(function (i) { return !i.classList.contains('is-open'); });
                items.forEach(function (i) {
                    i.classList.toggle('is-open', anyClosed);
                    var b = $('[data-acc-toggle]', i);
                    if (b) b.setAttribute('aria-expanded', String(anyClosed));
                });
                expandAll.textContent = anyClosed ? 'Collapse all days' : 'Expand all days';
            });
        }
    })();

    /* ------------------------------------------------------------ slider */
    (function sliders() {
        $$('[data-slider]').forEach(function (slider) {
            var track = $('.slider__track', slider);
            // Controls may sit inside the slider, or outside it and be paired
            // by name: <div data-slider="quotes"> … <button data-slide-prev="quotes">
            var key = slider.getAttribute('data-slider');
            var prev = $('[data-slide-prev]', slider) ||
                (key ? document.querySelector('[data-slide-prev="' + key + '"]') : null);
            var next = $('[data-slide-next]', slider) ||
                (key ? document.querySelector('[data-slide-next="' + key + '"]') : null);
            if (!track) return;

            function step() {
                var first = track.firstElementChild;
                if (!first) return 320;
                var gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || '24');
                return first.getBoundingClientRect().width + (isNaN(gap) ? 24 : gap);
            }
            function sync() {
                if (!prev || !next) return;
                prev.disabled = track.scrollLeft < 8;
                next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
            }
            if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
            if (next) next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
            track.addEventListener('scroll', function () { window.requestAnimationFrame(sync); }, { passive: true });
            window.addEventListener('resize', sync);
            sync();
        });
    })();

    /* ----------------------------------------------------------- counters */
    (function travellerCounters() {
        $$('[data-counter]').forEach(function (counter) {
            var input = $('input[type="hidden"], input[type="number"]', counter);
            var value = $('[data-counter-value]', counter);
            var minus = $('[data-counter-minus]', counter);
            var plus = $('[data-counter-plus]', counter);
            var min = parseInt(counter.dataset.min || '0', 10);
            var max = parseInt(counter.dataset.max || '20', 10);
            if (!input || !value) return;

            function render() {
                var n = parseInt(input.value || String(min), 10);
                if (isNaN(n)) n = min;
                n = Math.max(min, Math.min(max, n));
                input.value = String(n);
                value.textContent = String(n);
                if (minus) minus.disabled = n <= min;
                if (plus) plus.disabled = n >= max;
                counter.dispatchEvent(new CustomEvent('counter:change', { bubbles: true, detail: { value: n } }));
            }
            if (minus) minus.addEventListener('click', function () { input.value = String(parseInt(input.value || '0', 10) - 1); render(); });
            if (plus) plus.addEventListener('click', function () { input.value = String(parseInt(input.value || '0', 10) + 1); render(); });
            render();
        });
    })();

    /* ----------------------------------------------------- search widget */
    (function searchWidget() {
        var box = $('[data-searchbox]');
        if (!box) return;
        // Minimum travel date is today
        $$('input[type="date"]', box).forEach(function (input) {
            if (!input.min) input.min = new Date().toISOString().slice(0, 10);
        });
        // Return date cannot precede departure
        $$('[data-date-pair]', box).forEach(function (pair) {
            var from = $('[data-date-from]', pair);
            var to = $('[data-date-to]', pair);
            if (!from || !to) return;
            from.addEventListener('change', function () {
                to.min = from.value;
                if (to.value && to.value < from.value) to.value = from.value;
            });
        });
        // Trip-type radios toggle the return-date field
        $$('[data-trip-type]', box).forEach(function (radio) {
            radio.addEventListener('change', function () {
                var wrap = $('[data-return-field]', box);
                if (!wrap) return;
                var oneWay = radio.value === 'one_way' && radio.checked;
                wrap.classList.toggle('hide', oneWay);
                var input = $('input', wrap);
                if (input && oneWay) input.value = '';
            });
        });
    })();

    /* ------------------------------------------------- currency switcher */
    (function currency() {
        var cfg = window.MP_CURRENCY;
        if (!cfg || !cfg.rates) return;

        function format(npr, code) {
            var meta = cfg.rates[code];
            if (!meta) return npr;
            var value = npr * meta.rate;
            var decimals = meta.decimals;
            if (value > 0 && value < 1) decimals = 2;
            return meta.symbol + ' ' + value.toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        }
        MP.formatMoney = function (npr) { return format(npr, cfg.active); };

        MP.repaintPrices = function (code) {
            cfg.active = code || cfg.active;
            $$('[data-npr]').forEach(function (el) {
                var npr = parseFloat(el.dataset.npr);
                if (!isNaN(npr)) el.textContent = format(npr, cfg.active);
            });
        };

        // Switch without a page reload, then persist via the href in the background.
        $$('[data-currency]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var code = link.dataset.currency;
                if (!cfg.rates[code]) return;
                e.preventDefault();
                document.cookie = 'mp_currency=' + code + ';path=/;max-age=31536000;samesite=lax';
                MP.repaintPrices(code);
                $$('[data-currency-label]').forEach(function (el) { el.textContent = code; });
                $$('[data-currency]').forEach(function (l) {
                    l.classList.toggle('is-active', l.dataset.currency === code);
                });
                var util = link.closest('[data-util]');
                if (util) util.classList.remove('is-open');
                toast('Prices now shown in ' + code + '. Bookings are invoiced in NPR.');
            });
        });
    })();

    /* ---------------------------------------------------------- wishlist */
    var Wishlist = (function () {
        var KEY = 'mp_wishlist_v1';

        function read() {
            try { return JSON.parse(localStorage.getItem(KEY) || '[]'); }
            catch (e) { return []; }
        }
        function write(items) {
            try { localStorage.setItem(KEY, JSON.stringify(items)); } catch (e) {}
            paintCount();
        }
        function has(id) { return read().some(function (i) { return i.id === id && i.type === 'package'; }); }

        function toggle(id, meta) {
            var items = read();
            var at = items.findIndex(function (i) { return i.id === id; });
            var added;
            if (at > -1) { items.splice(at, 1); added = false; }
            else { items.unshift(Object.assign({ id: id, type: 'package', at: Date.now() }, meta || {})); added = true; }
            write(items);
            return added;
        }
        function paintCount() {
            var n = read().length;
            $$('[data-wish-count]').forEach(function (el) {
                el.textContent = n ? String(n) : '';
                el.dataset.count = String(n);
            });
        }
        function remove(id) {
            write(read().filter(function (i) { return i.id !== id; }));
        }

        return { read: read, write: write, has: has, toggle: toggle, paintCount: paintCount, remove: remove };
    })();
    MP.wishlist = Wishlist;

    (function wishlistButtons() {
        Wishlist.paintCount();
        $$('[data-wish]').forEach(function (btn) {
            var id = btn.dataset.wish;
            if (Wishlist.has(id)) {
                btn.classList.add('is-saved');
                btn.setAttribute('aria-pressed', 'true');
            }
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var added = Wishlist.toggle(id, {
                    title: btn.dataset.wishTitle || '',
                    url: btn.dataset.wishUrl || '',
                    image: btn.dataset.wishImage || '',
                    price: btn.dataset.wishPrice || '',
                    meta: btn.dataset.wishMeta || ''
                });
                btn.classList.toggle('is-saved', added);
                btn.setAttribute('aria-pressed', String(added));
                btn.setAttribute('aria-label', added ? 'Remove from wishlist' : 'Save to wishlist');
                toast(added ? 'Saved to your wishlist.' : 'Removed from your wishlist.');
            });
        });
    })();

    /* -------------------------------------------------- wishlist page */
    (function wishlistPage() {
        var mount = $('[data-wishlist-mount]');
        if (!mount) return;
        var empty = $('[data-wishlist-empty]');
        var clear = $('[data-wishlist-clear]');
        var enquire = $('[data-wishlist-enquire]');

        function render() {
            var items = Wishlist.read();
            mount.innerHTML = '';
            if (!items.length) {
                if (empty) empty.classList.remove('hide');
                mount.classList.add('hide');
                if (clear) clear.classList.add('hide');
                if (enquire) enquire.classList.add('hide');
                return;
            }
            if (empty) empty.classList.add('hide');
            mount.classList.remove('hide');
            if (clear) clear.classList.remove('hide');
            if (enquire) enquire.classList.remove('hide');

            items.forEach(function (item) {
                var card = document.createElement('article');
                card.className = 'card pkg-card';
                var media = item.image
                    ? '<div class="card__media"><img src="' + esc(item.image) + '" alt="" loading="lazy"></div>'
                    : '';
                card.innerHTML =
                    media +
                    '<div class="card__body">' +
                      '<h3 class="card__title"><a href="' + esc(item.url) + '">' + esc(item.title) + '</a></h3>' +
                      (item.meta ? '<p class="card__text">' + esc(item.meta) + '</p>' : '') +
                      '<div class="card__foot">' +
                        '<div class="price"><span class="price__now" data-npr="' + esc(item.price) + '">' +
                            (MP.formatMoney ? MP.formatMoney(parseFloat(item.price) || 0) : '') +
                        '</span></div>' +
                        '<button type="button" class="btn btn--ghost btn--sm" data-remove="' + esc(item.id) + '">Remove</button>' +
                      '</div>' +
                    '</div>';
                mount.appendChild(card);
            });

            $$('[data-remove]', mount).forEach(function (btn) {
                btn.addEventListener('click', function () {
                    Wishlist.remove(btn.dataset.remove);
                    render();
                    toast('Removed from your wishlist.');
                });
            });
        }

        if (clear) clear.addEventListener('click', function () {
            Wishlist.write([]);
            render();
        });

        if (enquire) enquire.addEventListener('click', function () {
            var titles = Wishlist.read().map(function (i) { return '• ' + i.title; }).join('\n');
            var field = $('#wishlistMessage');
            if (field) {
                field.value = 'I am interested in these saved trips:\n' + titles + '\n\n';
                field.focus();
            }
        });

        render();
    })();

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    /* ------------------------------------------------------- AJAX forms */
    (function ajaxForms() {
        $$('form[data-ajax]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                // clear previous field errors
                $$('.field__error', form).forEach(function (el) { el.remove(); });
                $$('.has-error', form).forEach(function (el) { el.classList.remove('has-error'); });

                var btn = form.querySelector('[type="submit"]');
                var original = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.classList.add('is-busy');
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner"></span> ' + (btn.dataset.busy || 'Sending…');
                }

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin'
                })
                .then(function (r) { return r.json().catch(function () { return { ok: false, message: 'Unexpected response from the server.' }; }); })
                .then(function (data) {
                    if (data.ok) {
                        var target = form.dataset.successTarget ? $(form.dataset.successTarget) : null;
                        if (target) {
                            target.innerHTML =
                                '<div class="alert alert--success">' +
                                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>' +
                                '<div><strong>' + esc(data.message || 'Thank you.') + '</strong>' +
                                (data.reference ? '<div class="small mt-sm">Reference <b>' + esc(data.reference) + '</b> — keep it to track your inquiry.</div>' : '') +
                                '</div></div>';
                            target.classList.remove('hide');
                            target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                        } else {
                            toast(data.message || 'Thank you — we have your message.');
                        }
                        if (form.dataset.reset !== 'false') form.reset();
                        $$('[data-counter]', form).forEach(function (c) {
                            var v = $('[data-counter-value]', c);
                            var i = $('input', c);
                            if (v && i) { i.value = c.dataset.min || '0'; v.textContent = i.value; }
                        });
                        if (form.dataset.hideOnSuccess === 'true') form.classList.add('hide');
                    } else {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(function (name) {
                                var input = form.querySelector('[name="' + name + '"]');
                                if (!input) return;
                                input.classList.add('has-error');
                                var msg = document.createElement('div');
                                msg.className = 'field__error';
                                msg.textContent = data.errors[name];
                                (input.closest('.field') || input.parentNode).appendChild(msg);
                            });
                            var firstBad = form.querySelector('.has-error');
                            if (firstBad) firstBad.focus();
                        }
                        toast(data.message || 'Please check the highlighted fields.', 'error');
                    }
                })
                .catch(function () {
                    toast('Could not reach the server. Please try again, or message us on WhatsApp.', 'error');
                })
                .finally(function () {
                    if (btn) {
                        btn.classList.remove('is-busy');
                        btn.disabled = false;
                        btn.innerHTML = original;
                    }
                });
            });
        });
    })();

    /* ------------------------------------------------- WhatsApp composer */
    (function whatsapp() {
        $$('[data-wa-compose]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                var form = el.dataset.waForm ? $(el.dataset.waForm) : null;
                var lines = [el.dataset.waIntro || 'Hello Mega Plus, I would like to enquire about a trip.'];
                if (form) {
                    $$('[data-wa-field]', form).forEach(function (field) {
                        var label = field.dataset.waField;
                        var value = field.value;
                        if (field.type === 'checkbox' && !field.checked) return;
                        if (value) lines.push(label + ': ' + value);
                    });
                }
                var base = el.dataset.waBase || el.getAttribute('href') || '';
                var number = (base.match(/wa\.me\/(\d+)/) || [])[1] || '';
                var url = 'https://wa.me/' + number + '?text=' + encodeURIComponent(lines.join('\n'));
                el.setAttribute('href', url);
            });
        });
    })();

    /* ------------------------------------------------------- the dock */
    (function dock() {
        var dock = $('[data-dock]');
        if (!dock) return;
        var main = $('[data-dock-toggle]', dock);
        if (!main) return;
        main.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = dock.classList.toggle('is-open');
            main.setAttribute('aria-expanded', String(open));
        });
        document.addEventListener('click', function () {
            dock.classList.remove('is-open');
            main.setAttribute('aria-expanded', 'false');
        });
        dock.addEventListener('click', function (e) { e.stopPropagation(); });
    })();

    /* --------------------------------------------------------- to top */
    (function toTop() {
        var btn = $('[data-to-top]');
        if (!btn) return;
        window.addEventListener('scroll', function () {
            btn.classList.toggle('is-visible', window.scrollY > 700);
        }, { passive: true });
        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    })();

    /* -------------------------------------------------------- lightbox */
    (function lightbox() {
        var items = $$('[data-lightbox]');
        if (!items.length) return;

        var box = document.createElement('div');
        box.className = 'lightbox';
        box.setAttribute('role', 'dialog');
        box.setAttribute('aria-modal', 'true');
        box.setAttribute('aria-label', 'Image viewer');
        box.innerHTML =
            '<button class="lightbox__close" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg></button>' +
            '<button class="lightbox__prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg></button>' +
            '<button class="lightbox__next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg></button>' +
            '<img alt="">';
        document.body.appendChild(box);

        var img = $('img', box);
        var current = 0;
        var sources = items.map(function (i) { return i.dataset.lightbox || (i.querySelector('img') || {}).src; });

        function open(n) {
            current = (n + sources.length) % sources.length;
            img.src = sources[current];
            box.classList.add('is-open');
            document.body.classList.add('is-locked');
        }
        function close() {
            box.classList.remove('is-open');
            document.body.classList.remove('is-locked');
            img.src = '';
        }

        items.forEach(function (item, i) {
            item.addEventListener('click', function () { open(i); });
        });
        $('.lightbox__close', box).addEventListener('click', close);
        $('.lightbox__prev', box).addEventListener('click', function (e) { e.stopPropagation(); open(current - 1); });
        $('.lightbox__next', box).addEventListener('click', function (e) { e.stopPropagation(); open(current + 1); });
        box.addEventListener('click', function (e) { if (e.target === box || e.target === img) close(); });
        document.addEventListener('keydown', function (e) {
            if (!box.classList.contains('is-open')) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') open(current - 1);
            if (e.key === 'ArrowRight') open(current + 1);
        });
    })();

    /* -------------------------------------------------- budget estimator */
    (function estimator() {
        var form = $('[data-estimator]');
        if (!form) return;

        var out = {
            total: $('[data-est-total]'),
            range: $('[data-est-range]'),
            lines: $('[data-est-lines]')
        };

        // Indicative per-person daily costs in NPR, by region and comfort level.
        var REGIONS = {
            nepal:     { flight: 0,      day: { budget: 4500,  standard: 8500,  premium: 17000 }, label: 'Nepal' },
            india:     { flight: 26000,  day: { budget: 5000,  standard: 9500,  premium: 20000 }, label: 'India' },
            thailand:  { flight: 46000,  day: { budget: 6500,  standard: 12000, premium: 26000 }, label: 'Thailand' },
            malaysia:  { flight: 52000,  day: { budget: 6500,  standard: 12500, premium: 26000 }, label: 'Malaysia' },
            singapore: { flight: 58000,  day: { budget: 11000, standard: 19000, premium: 38000 }, label: 'Singapore' },
            dubai:     { flight: 62000,  day: { budget: 11000, standard: 19000, premium: 42000 }, label: 'Dubai / UAE' },
            maldives:  { flight: 68000,  day: { budget: 16000, standard: 32000, premium: 78000 }, label: 'Maldives' },
            bali:      { flight: 58000,  day: { budget: 7000,  standard: 13500, premium: 30000 }, label: 'Bali' },
            europe:    { flight: 165000, day: { budget: 17000, standard: 28000, premium: 56000 }, label: 'Europe' }
        };
        var VISA = { nepal: 0, india: 0, thailand: 3500, malaysia: 5500, singapore: 7500, dubai: 14000, maldives: 0, bali: 5000, europe: 16000 };

        function compute() {
            var region = form.querySelector('[name="region"]').value;
            var days = parseInt(form.querySelector('[name="days"]').value, 10) || 1;
            var people = parseInt(form.querySelector('[name="people"]').value, 10) || 1;
            var style = form.querySelector('[name="style"]:checked');
            style = style ? style.value : 'standard';

            var cfg = REGIONS[region] || REGIONS.nepal;
            var flights = cfg.flight * people;
            var ground = cfg.day[style] * days * people;
            var visa = (VISA[region] || 0) * people;
            var insurance = Math.round(days * 420 * people);
            var subtotal = flights + ground + visa + insurance;
            var total = Math.round(subtotal / 500) * 500;

            if (out.total) {
                out.total.textContent = MP.formatMoney ? MP.formatMoney(total) : ('Rs. ' + total.toLocaleString());
                out.total.dataset.npr = String(total);
            }
            if (out.range) {
                out.range.textContent = 'Typically ' +
                    (MP.formatMoney ? MP.formatMoney(Math.round(total * 0.85)) : Math.round(total * 0.85)) + ' – ' +
                    (MP.formatMoney ? MP.formatMoney(Math.round(total * 1.2)) : Math.round(total * 1.2)) +
                    ' for ' + people + (people === 1 ? ' traveller' : ' travellers') + ', ' + days + ' days in ' + cfg.label + '.';
            }
            if (out.lines) {
                var rows = [
                    ['Flights', flights],
                    ['Hotels, meals & transport', ground],
                    ['Visa fees', visa],
                    ['Travel insurance', insurance]
                ];
                out.lines.innerHTML = rows.filter(function (r) { return r[1] > 0; }).map(function (r) {
                    return '<div class="estimate__line"><span>' + r[0] + '</span><b data-npr="' + r[1] + '">' +
                        (MP.formatMoney ? MP.formatMoney(r[1]) : r[1]) + '</b></div>';
                }).join('');
            }

            var hidden = form.querySelector('[name="estimated_budget"]');
            if (hidden) hidden.value = String(total);
        }

        form.addEventListener('input', compute);
        form.addEventListener('change', compute);
        form.addEventListener('counter:change', compute);
        form.addEventListener('submit', function (e) { e.preventDefault(); compute(); });
        compute();
    })();

    /* ------------------------------------------------- itinerary builder */
    (function builder() {
        var wrap = $('[data-builder]');
        if (!wrap) return;
        var list = $('[data-builder-list]', wrap);
        var addBtn = $('[data-builder-add]', wrap);
        var count = 0;

        function addDay(prefill) {
            count++;
            var row = document.createElement('div');
            row.className = 'builder-day';
            row.innerHTML =
                '<div class="builder-day__n">' + count + '</div>' +
                '<div class="builder-day__fields">' +
                  '<input type="text" class="input" name="day_title[]" placeholder="Where are you this day? e.g. Pokhara — Sarangkot sunrise" value="' + esc(prefill || '') + '">' +
                  '<input type="text" class="input" name="day_note[]" placeholder="Anything you want included that day (optional)">' +
                '</div>' +
                '<button type="button" class="builder-day__remove" aria-label="Remove this day">' +
                  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>' +
                '</button>';
            list.appendChild(row);
            $('.builder-day__remove', row).addEventListener('click', function () {
                row.remove();
                renumber();
            });
            var input = $('input', row);
            if (input && !prefill) input.focus();
        }

        function renumber() {
            count = 0;
            $$('.builder-day', list).forEach(function (row) {
                count++;
                $('.builder-day__n', row).textContent = String(count);
            });
            var hidden = $('[name="trip_days"]', wrap);
            if (hidden) hidden.value = String(count);
        }

        if (addBtn) addBtn.addEventListener('click', function () { addDay(''); renumber(); });
        addDay(''); addDay(''); addDay('');
        renumber();
    })();

    /* ---------------------------------------- filter form auto-submit */
    (function autoFilters() {
        $$('[data-autosubmit]').forEach(function (form) {
            $$('select, input[type="checkbox"], input[type="radio"]', form).forEach(function (field) {
                field.addEventListener('change', function () { form.submit(); });
            });
        });
    })();

    /* ------------------------------------------- live site-wide search */
    (function siteSearch() {
        var input = $('[data-live-search]');
        if (!input) return;
        var results = $('[data-live-results]');
        var timer = null;

        input.addEventListener('input', function () {
            var q = input.value.trim();
            clearTimeout(timer);
            if (q.length < 2) { if (results) { results.innerHTML = ''; results.classList.add('hide'); } return; }
            timer = setTimeout(function () {
                fetch(input.dataset.liveSearch + '?q=' + encodeURIComponent(q), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (!results) return;
                    if (!data.items || !data.items.length) {
                        results.innerHTML = '<div class="util__note">No matches. Try a country or a trip name.</div>';
                        results.classList.remove('hide');
                        return;
                    }
                    results.innerHTML = data.items.map(function (item) {
                        return '<a href="' + esc(item.url) + '"><span>' + esc(item.title) + '</span>' +
                               '<span class="small muted">' + esc(item.kind) + '</span></a>';
                    }).join('');
                    results.classList.remove('hide');
                })
                .catch(function () {});
            }, 220);
        });
    })();

    /* ------------------------------------------------ print the itinerary */
    (function printItinerary() {
        $$('[data-print]').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                // open every collapsed panel so the printed sheet is complete
                $$('[data-acc-item]').forEach(function (i) { i.classList.add('is-open'); });
                $$('[data-panel]').forEach(function (p) { p.classList.add('is-active'); });
                window.print();
            });
        });
    })();

    /* ------------------------------------------------------- share button */
    (function share() {
        $$('[data-share]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var payload = {
                    title: btn.dataset.shareTitle || document.title,
                    text: btn.dataset.shareText || '',
                    url: btn.dataset.share || location.href
                };
                if (navigator.share) {
                    navigator.share(payload).catch(function () {});
                } else if (navigator.clipboard) {
                    navigator.clipboard.writeText(payload.url).then(function () {
                        toast('Link copied to your clipboard.');
                    });
                }
            });
        });
    })();

    /* ------------------------------------- prefill forms from the URL */
    (function prefill() {
        var params = new URLSearchParams(location.search);
        if (!params.toString()) return;
        ['destination', 'package', 'travel_date', 'subject', 'type'].forEach(function (key) {
            var value = params.get(key);
            if (!value) return;
            $$('[name="' + key + '"]').forEach(function (field) {
                if (!field.value) field.value = value;
            });
        });
        if (params.get('enquire') === '1') {
            var form = $('#inquiryForm');
            if (form) setTimeout(function () {
                form.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                var first = form.querySelector('input:not([type=hidden])');
                if (first) first.focus({ preventScroll: true });
            }, 300);
        }
    })();


    /* ------------------------------- range slider with a live read-out */
    (function ranges() {
        $$('input[type="range"][data-range-output]').forEach(function (range) {
            var out = document.querySelector(range.getAttribute('data-range-output'));
            if (!out) return;
            function paint() {
                var npr = parseFloat(range.value);
                out.setAttribute('data-npr', String(npr));
                out.textContent = typeof MP.formatMoney === 'function'
                    ? MP.formatMoney(npr)
                    : npr.toLocaleString();
                if (range.max && npr >= parseFloat(range.max)) {
                    out.textContent = out.textContent + '+';
                }
            }
            range.addEventListener('input', paint);
            paint();
        });
    })();

    /* -------------------------- filter rail toggle on narrow viewports */
    (function filterToggle() {
        $$('[data-filter-toggle]').forEach(function (button) {
            var target = document.querySelector(button.getAttribute('data-filter-toggle') || '.filters');
            if (!target) return;
            button.setAttribute('aria-expanded', 'false');
            button.addEventListener('click', function (e) {
                e.preventDefault();
                var open = target.classList.toggle('is-open');
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            });
        });
    })();

    /* ------------------------------------------- smooth in-page anchors */
    (function anchors() {
        document.addEventListener('click', function (e) {
            var link = e.target.closest('a[href^="#"]:not([href="#"])');
            if (!link) return;
            var target = document.getElementById(link.getAttribute('href').slice(1));
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            history.replaceState(null, '', link.getAttribute('href'));
        });
    })();

})();
