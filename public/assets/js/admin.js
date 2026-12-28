/* Mega Plus — admin dashboard behaviour. No dependencies. */
(function () {
    'use strict';

    var $  = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    /* ------------------------------------------------- sidebar on mobile */
    (function sidebar() {
        var side = $('[data-side]');
        var burger = $('[data-side-toggle]');
        if (!side || !burger) return;
        burger.addEventListener('click', function () {
            var open = side.classList.toggle('is-open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (window.innerWidth > 900) return;
            if (side.contains(e.target) || burger.contains(e.target)) return;
            side.classList.remove('is-open');
        });
    })();

    /* ------------------------------------- slug generated from a title */
    (function slugs() {
        $$('[data-slug-from]').forEach(function (field) {
            var source = $('[name="' + field.dataset.slugFrom + '"]');
            if (!source) return;
            var touched = field.value.trim() !== '';
            field.addEventListener('input', function () { touched = true; });
            source.addEventListener('input', function () {
                if (touched) return;
                field.value = source.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            });
        });
    })();

    /* -------------------------------------- character counters on meta */
    (function counters() {
        $$('[data-count-for]').forEach(function (out) {
            var field = $('#' + out.dataset.countFor);
            if (!field) return;
            var max = parseInt(out.dataset.countMax || field.getAttribute('maxlength') || '0', 10);
            function paint() {
                var n = field.value.length;
                out.textContent = max ? (n + ' / ' + max) : String(n);
                out.classList.toggle('is-over', max > 0 && n > max);
            }
            field.addEventListener('input', paint);
            paint();
        });
    })();

    /* --------------------------------------------- repeater field rows */
    (function repeaters() {
        $$('[data-repeater]').forEach(function (wrap) {
            var list = $('[data-repeater-list]', wrap);
            var add  = $('[data-repeater-add]', wrap);
            var tpl  = $('[data-repeater-template]', wrap);
            if (!list || !add || !tpl) return;

            function renumber() {
                $$('.adm-repeater__row', list).forEach(function (row, i) {
                    var n = $('.adm-repeater__n', row);
                    if (n) n.textContent = String(i + 1);
                    $$('[data-name]', row).forEach(function (input) {
                        input.name = wrap.dataset.repeater + '[' + i + '][' + input.dataset.name + ']';
                    });
                });
            }

            function bind(row) {
                var remove = $('[data-repeater-remove]', row);
                if (remove) remove.addEventListener('click', function () { row.remove(); renumber(); });
            }

            $$('.adm-repeater__row', list).forEach(bind);

            add.addEventListener('click', function () {
                var row = document.createElement('div');
                row.className = 'adm-repeater__row';
                row.innerHTML = tpl.innerHTML;
                list.appendChild(row);
                bind(row);
                renumber();
                var first = $('input, textarea', row);
                if (first) first.focus();
            });

            renumber();
        });
    })();

    /* ---------------------------------- image picker from the library */
    (function imagePicker() {
        $$('[data-image-field]').forEach(function (wrap) {
            var input = $('input[type="text"]', wrap);
            var img   = $('img', wrap);
            var pick  = $('[data-image-pick]', wrap);
            var clear = $('[data-image-clear]', wrap);

            function paint() {
                if (!img) return;
                if (input.value.trim()) {
                    img.src = input.value.trim();
                    img.style.display = '';
                } else {
                    img.removeAttribute('src');
                    img.style.display = 'none';
                }
            }
            input.addEventListener('input', paint);
            if (clear) clear.addEventListener('click', function () { input.value = ''; paint(); });
            if (pick) pick.addEventListener('click', function () {
                openLibrary(function (path) { input.value = path; paint(); });
            });
            paint();
        });
    })();

    /* A small modal that lists everything in the media library. */
    var libraryCache = null;
    function openLibrary(onPick) {
        var box = $('#admLibrary');
        if (!box) {
            box = document.createElement('div');
            box.id = 'admLibrary';
            box.className = 'lightbox';
            box.innerHTML =
                '<div style="background:#fff;border-radius:16px;max-width:900px;width:92vw;max-height:84vh;overflow:auto;padding:1.4rem">' +
                '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">' +
                '<h2 style="margin:0;font-size:1.05rem">Media library</h2>' +
                '<button type="button" class="btn btn--ghost btn--sm" data-lib-close>Close</button></div>' +
                '<div class="adm-media" data-lib-grid><p class="adm-note">Loading…</p></div></div>';
            document.body.appendChild(box);
            box.addEventListener('click', function (e) {
                if (e.target === box || e.target.closest('[data-lib-close]')) box.classList.remove('is-open');
            });
        }
        box.classList.add('is-open');
        var grid = $('[data-lib-grid]', box);

        function paint(items) {
            if (!items.length) {
                grid.innerHTML = '<p class="adm-note">Nothing uploaded yet. Use Media in the sidebar to add images.</p>';
                return;
            }
            grid.innerHTML = items.map(function (p) {
                return '<button type="button" class="adm-media__item" data-pick="' + p + '" style="cursor:pointer;border:1px solid rgba(16,42,67,.1);padding:0">' +
                    '<img src="' + p + '" alt="" loading="lazy">' +
                    '<div class="adm-media__meta">' + p.split('/').pop() + '</div></button>';
            }).join('');
            $$('[data-pick]', grid).forEach(function (btn) {
                btn.addEventListener('click', function () {
                    onPick(btn.dataset.pick);
                    box.classList.remove('is-open');
                });
            });
        }

        if (libraryCache) { paint(libraryCache); return; }
        fetch('/admin/media?json=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (d) { libraryCache = d.items || []; paint(libraryCache); })
            .catch(function () { grid.innerHTML = '<p class="adm-note">Could not load the library.</p>'; });
    }

    /* ------------------------------- copy an image path to the clipboard */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-copy]');
        if (!btn) return;
        var text = btn.getAttribute('data-copy') || '';
        var done = function () {
            var original = btn.textContent;
            btn.textContent = 'Copied';
            setTimeout(function () { btn.textContent = original; }, 1400);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(done, function () { window.prompt('Copy this path:', text); });
        } else {
            window.prompt('Copy this path:', text);
        }
    });

    /* ------------------------------------------------- confirm deletes */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.hasAttribute('data-confirm')) return;
        if (!window.confirm(form.getAttribute('data-confirm') || 'Are you sure?')) e.preventDefault();
    });

    /* ---------------------------------------- select-all in list tables */
    (function bulk() {
        var all = $('[data-check-all]');
        if (!all) return;
        var boxes = $$('[data-check-row]');
        var bar = $('[data-bulk-bar]');
        function sync() {
            var n = boxes.filter(function (b) { return b.checked; }).length;
            if (bar) {
                bar.classList.toggle('hide', n === 0);
                var count = $('[data-bulk-count]', bar);
                if (count) count.textContent = String(n);
            }
            all.checked = n > 0 && n === boxes.length;
            all.indeterminate = n > 0 && n < boxes.length;
        }
        all.addEventListener('change', function () {
            boxes.forEach(function (b) { b.checked = all.checked; });
            sync();
        });
        boxes.forEach(function (b) { b.addEventListener('change', sync); });
        sync();
    })();

    /* --------------------------------- auto-submit filter selects */
    $$('[data-adm-filter]').forEach(function (field) {
        field.addEventListener('change', function () { field.form.submit(); });
    });

    /* --------------------------------- warn before leaving a dirty form */
    (function dirtyGuard() {
        var form = $('[data-guard]');
        if (!form) return;
        var dirty = false;
        form.addEventListener('input', function () { dirty = true; });
        form.addEventListener('submit', function () { dirty = false; });
        window.addEventListener('beforeunload', function (e) {
            if (!dirty) return;
            e.preventDefault();
            e.returnValue = '';
        });
    })();

})();
