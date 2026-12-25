/* Portal Kecamatan Puncu — interaksi utama (tanpa dependensi selain Bootstrap) */
(function () {
    'use strict';

    var root = document.documentElement;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Tema terang / gelap ---------- */
    function currentTheme() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        var isDark = theme === 'dark';
        root.setAttribute('data-theme', isDark ? 'dark' : 'light');
        root.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
        document.querySelectorAll('#themeToggle').forEach(function (btn) {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('title', isDark ? 'Gunakan mode terang' : 'Gunakan mode gelap');
        });
        document.querySelectorAll('#themeIcon').forEach(function (icon) {
            icon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        });
    }

    applyTheme(currentTheme());

    document.querySelectorAll('#themeToggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var next = currentTheme() === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            try { localStorage.setItem('puncu-theme', next); } catch (e) {}
        });
    });

    /* ---------- Navbar ---------- */
    var nav = document.getElementById('mainNav');
    if (nav) {
        var toggleNavState = function () {
            nav.classList.toggle('scrolled', window.scrollY > 30);
        };
        toggleNavState();
        window.addEventListener('scroll', toggleNavState, { passive: true });

        var collapseEl = document.getElementById('navbarNav');
        if (collapseEl) {
            collapseEl.addEventListener('show.bs.collapse', function () { nav.classList.add('menu-open'); });
            collapseEl.addEventListener('hidden.bs.collapse', function () { nav.classList.remove('menu-open'); });

            collapseEl.querySelectorAll('.nav-link:not(.dropdown-toggle)').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (collapseEl.classList.contains('show') && window.bootstrap) {
                        var inst = window.bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                        inst.hide();
                    }
                });
            });
        }
    }

    /* ---------- Animasi reveal saat scroll ---------- */
    var revealEls = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
    if (revealEls.length) {
        if (!('IntersectionObserver' in window) || reduceMotion) {
            revealEls.forEach(function (el) { el.classList.add('active'); });
        } else {
            var revealObserver = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            revealEls.forEach(function (el) {
                if (!el.classList.contains('active')) { revealObserver.observe(el); }
            });
        }
    }

    /* ---------- Counter angka statistik ---------- */
    var counters = Array.prototype.slice.call(document.querySelectorAll('.counter[data-target]'));
    if (counters.length && 'IntersectionObserver' in window && !reduceMotion) {
        var formatNumber = function (n) {
            try { return Math.round(n).toLocaleString('id-ID'); } catch (e) { return String(Math.round(n)); }
        };
        var animateCounter = function (el) {
            var target = parseInt(el.getAttribute('data-target'), 10);
            if (isNaN(target)) { return; }
            var duration = 900;
            var start = null;
            var step = function (ts) {
                if (start === null) { start = ts; }
                var progress = Math.min((ts - start) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = formatNumber(target * eased);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    el.textContent = formatNumber(target);
                }
            };
            window.requestAnimationFrame(step);
        };
        var counterObserver = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    obs.unobserve(entry.target);
                    animateCounter(entry.target);
                }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) {
            /* Teks awal sudah berupa angka akhir; animasi dimulai saat terlihat. */
            el.textContent = '0';
            counterObserver.observe(el);
        });
    }

    /* ---------- Checklist perlengkapan pendaki ---------- */
    var checkItems = Array.prototype.slice.call(document.querySelectorAll('.check-item[data-key]'));
    if (checkItems.length) {
        var checkCount = document.getElementById('checklistCount');
        var checkProgress = document.getElementById('checklistProgress');
        var checkBar = document.getElementById('checklistBar');
        var checkReset = document.getElementById('checklistReset');
        var totalChecks = checkItems.length;

        var readCheck = function (key) {
            try { return localStorage.getItem(key) === '1'; } catch (e) { return false; }
        };
        var writeCheck = function (key, val) {
            try {
                if (val) { localStorage.setItem(key, '1'); } else { localStorage.removeItem(key); }
            } catch (e) {}
        };

        var updateChecklist = function () {
            var done = 0;
            checkItems.forEach(function (item) { if (item.checked) { done++; } });
            var pct = totalChecks ? Math.round((done / totalChecks) * 100) : 0;
            if (checkCount) { checkCount.textContent = done + ' / ' + totalChecks + ' Siap'; }
            if (checkBar) { checkBar.style.width = pct + '%'; }
            if (checkProgress) { checkProgress.setAttribute('aria-valuenow', String(pct)); }
        };

        checkItems.forEach(function (item) {
            var key = item.getAttribute('data-key');
            item.checked = readCheck(key);
            item.addEventListener('change', function () {
                writeCheck(key, item.checked);
                updateChecklist();
            });
        });

        if (checkReset) {
            checkReset.addEventListener('click', function () {
                checkItems.forEach(function (item) {
                    item.checked = false;
                    writeCheck(item.getAttribute('data-key'), false);
                });
                updateChecklist();
            });
        }

        updateChecklist();
    }

    /* ---------- Filter galeri ---------- */
    var galleryGrid = document.getElementById('galleryGrid');
    if (galleryGrid) {
        var galleryCards = Array.prototype.slice.call(galleryGrid.querySelectorAll('.gallery-card'));
        var galleryChips = Array.prototype.slice.call(document.querySelectorAll('.filter-chip[data-filter]')).filter(function (chip) {
            return !chip.closest('.toolbar');
        });

        galleryChips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                var filter = (chip.getAttribute('data-filter') || 'all').toLowerCase();
                var row = chip.closest('.filter-row');
                if (row) {
                    row.querySelectorAll('.filter-chip').forEach(function (c) {
                        c.classList.remove('active');
                        c.setAttribute('aria-pressed', 'false');
                    });
                }
                chip.classList.add('active');
                chip.setAttribute('aria-pressed', 'true');

                galleryCards.forEach(function (card) {
                    var cat = (card.getAttribute('data-gallery-category') || '').toLowerCase();
                    var show = filter === 'all' || cat === filter;
                    card.hidden = !show;
                });
            });
        });
    }

    /* ---------- Lightbox galeri ---------- */
    var lightboxModalEl = document.getElementById('lightboxModal');
    var lightboxImg = document.getElementById('lightboxImg');
    var lightboxCaption = document.getElementById('lightboxCaption');
    if (lightboxModalEl && lightboxImg) {
        document.addEventListener('click', function (evt) {
            var trigger = evt.target.closest ? evt.target.closest('[data-lightbox]') : null;
            if (!trigger) { return; }
            var src = trigger.getAttribute('data-lightbox');
            if (!src) { return; }
            evt.preventDefault();
            lightboxImg.src = src;
            lightboxImg.alt = trigger.getAttribute('data-caption') || 'Pratinjau gambar';
            if (lightboxCaption) {
                lightboxCaption.textContent = trigger.getAttribute('data-caption') || '';
            }
            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(lightboxModalEl).show();
            }
        });
        lightboxModalEl.addEventListener('hidden.bs.modal', function () {
            lightboxImg.removeAttribute('src');
        });
    }

    /* ---------- Filter & pencarian UMKM ---------- */
    var umkmGrid = document.getElementById('umkmGrid');
    if (umkmGrid) {
        var umkmItems = Array.prototype.slice.call(umkmGrid.querySelectorAll('.umkm-item'));
        var umkmSearch = document.getElementById('umkmSearch');
        var umkmEmpty = document.getElementById('umkmEmpty');
        var umkmChips = Array.prototype.slice.call(document.querySelectorAll('.toolbar .filter-chip[data-filter]'));
        var activeUmkmFilter = 'all';

        umkmChips.forEach(function (chip) {
            if (chip.classList.contains('active')) {
                activeUmkmFilter = (chip.getAttribute('data-filter') || 'all').toLowerCase();
            }
        });

        var applyUmkmFilter = function () {
            var term = umkmSearch ? umkmSearch.value.trim().toLowerCase() : '';
            var visible = 0;

            umkmItems.forEach(function (item) {
                var cat = (item.getAttribute('data-umkm-category') || '').toLowerCase();
                var haystack = (item.getAttribute('data-umkm-search') || '').toLowerCase();
                var catOk = activeUmkmFilter === 'all' || cat === activeUmkmFilter;
                var termOk = term === '' || haystack.indexOf(term) !== -1;
                var show = catOk && termOk;
                item.classList.toggle('d-none', !show);
                if (show) { visible++; }
            });

            if (umkmEmpty) { umkmEmpty.classList.toggle('d-none', visible > 0); }
        };

        umkmChips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                umkmChips.forEach(function (c) {
                    c.classList.remove('active');
                    c.setAttribute('aria-pressed', 'false');
                });
                chip.classList.add('active');
                chip.setAttribute('aria-pressed', 'true');
                activeUmkmFilter = (chip.getAttribute('data-filter') || 'all').toLowerCase();
                applyUmkmFilter();
            });
        });

        if (umkmSearch) {
            umkmSearch.addEventListener('input', applyUmkmFilter);
        }
    }

    /* ---------- Tombol kembali ke atas ---------- */
    var backToTop = document.getElementById('backToTop');
    if (backToTop) {
        var toggleBackTop = function () {
            backToTop.classList.toggle('show', window.scrollY > 400);
        };
        toggleBackTop();
        window.addEventListener('scroll', toggleBackTop, { passive: true });
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }
})();
