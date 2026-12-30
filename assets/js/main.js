(function () {
    document.documentElement.classList.add('js-ready');
    document.body.classList.add('js-ready');

    var masthead = document.getElementById('masthead');
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('site-nav');
    var overlay = document.getElementById('nav-overlay');
    var closeBtn = document.querySelector('.nav-close');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function setMenu(open) {
        if (!nav || !toggle) return;
        nav.classList.toggle('open', open);
        toggle.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        document.body.classList.toggle('nav-open', open);
        if (overlay) {
            overlay.classList.toggle('is-on', open);
            overlay.hidden = !open;
        }
    }

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            setMenu(!nav.classList.contains('open'));
        });
    }
    if (closeBtn) closeBtn.addEventListener('click', function () { setMenu(false); });
    if (overlay) overlay.addEventListener('click', function () { setMenu(false); });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setMenu(false);
    });

    document.querySelectorAll('.nav-item > .nav-link').forEach(function (btn) {
        btn.addEventListener('click', function (event) {
            if (window.innerWidth > 980) return;
            event.preventDefault();
            var item = btn.parentElement;
            var wasOpen = item.classList.contains('open');
            document.querySelectorAll('.nav-item.open').forEach(function (el) {
                el.classList.remove('open');
            });
            if (!wasOpen) item.classList.add('open');
        });
    });

    var amountButtons = document.querySelectorAll('[data-amount]');
    var amountInput = document.querySelector('[name="amount"]');
    amountButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            if (!amountInput) return;
            amountInput.value = button.getAttribute('data-amount');
            amountButtons.forEach(function (b) { b.classList.remove('is-picked'); });
            button.classList.add('is-picked');
        });
    });

    document.querySelectorAll('.js-count').forEach(function (el) {
        var target = Number(el.getAttribute('data-count') || 0);
        var started = false;
        function run() {
            if (started) return;
            started = true;
            var start = 0;
            var step = Math.max(1, Math.ceil(target / 60));
            var timer = setInterval(function () {
                start += step;
                if (start >= target) {
                    start = target;
                    clearInterval(timer);
                }
                el.textContent = start.toLocaleString('en-IN') + (el.getAttribute('data-suffix') || '');
            }, 20);
        }
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) run();
                });
            }, { threshold: 0.4 });
            io.observe(el);
        } else {
            run();
        }
    });

    var heroVideo = document.getElementById('hero-video');
    if (heroVideo) {
        heroVideo.muted = true;
        function startHero() {
            var playPromise = heroVideo.play();
            if (playPromise && playPromise.catch) playPromise.catch(function () {});
        }
        if (heroVideo.readyState >= 2) startHero();
        else heroVideo.addEventListener('canplay', startHero, { once: true });
    }

    if (masthead) {
        window.addEventListener('scroll', function () {
            masthead.classList.toggle('is-scrolled', window.scrollY > 8);
        }, { passive: true });
    }

    function markReveal(el, delay) {
        if (!el || el.classList.contains('reveal')) return;
        el.classList.add('reveal');
        if (delay) el.style.setProperty('--delay', delay);
    }

    document.querySelectorAll('.section-head, .page-hero-inner, .hero-stats, .form-card, .footer-cta-inner, .footer-brand, .footer-grid > div').forEach(function (el) {
        markReveal(el);
    });

    document.querySelectorAll('.split').forEach(function (group) {
        var kids = Array.prototype.slice.call(group.children);
        kids.forEach(function (child, i) {
            markReveal(child, (i * 90) + 'ms');
            if (i === 0) child.classList.add(group.classList.contains('reverse') ? 'reveal-right' : 'reveal-left');
            if (i === 1) child.classList.add(group.classList.contains('reverse') ? 'reveal-left' : 'reveal-right');
        });
    });

    document.querySelectorAll('.grid-2, .grid-3, .grid-4, .gallery-grid, .hero-stats').forEach(function (group) {
        Array.prototype.slice.call(group.children).forEach(function (child, i) {
            markReveal(child, (i * 80) + 'ms');
        });
    });

    document.querySelectorAll('.faq').forEach(function (el, i) {
        markReveal(el, (i * 60) + 'ms');
    });

    var reveals = document.querySelectorAll('.reveal');
    function show(el) { el.classList.add('is-in'); }

    function revealVisible() {
        reveals.forEach(function (el) {
            if (el.classList.contains('is-in')) return;
            var rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.94 && rect.bottom > 40) show(el);
        });
    }

    if (reduceMotion) {
        reveals.forEach(show);
    } else {
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        show(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.01, rootMargin: '80px 0px 80px 0px' });
            reveals.forEach(function (el) { observer.observe(el); });
        }
        revealVisible();
        window.addEventListener('scroll', revealVisible, { passive: true });
        window.addEventListener('resize', revealVisible);
        window.addEventListener('load', revealVisible);
    }
})();
