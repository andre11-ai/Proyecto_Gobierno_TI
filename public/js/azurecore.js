window.observeChartInit = (canvasId, initFn) => {
    const el = document.getElementById(canvasId);
    if (!el) return;

    let initialized = false;
    const run = () => {
        if (initialized) return;
        initialized = true;
        initFn(el);
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    run();
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.15 });
        observer.observe(el);
    } else {
        run();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const htmlEl = document.documentElement;
    const themeBtn = document.getElementById('theme-toggle-btn');

    const syncThemeIcons = () => {
        const isDark = htmlEl.classList.contains('dark');
        document.querySelectorAll('.theme-icon-sun').forEach((el) => el.classList.toggle('hidden', !isDark));
        document.querySelectorAll('.theme-icon-moon').forEach((el) => el.classList.toggle('hidden', isDark));
    };

    syncThemeIcons();

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            themeBtn.classList.remove('theme-spin');
            void themeBtn.offsetWidth;
            themeBtn.classList.add('theme-spin');

            const isDark = htmlEl.classList.toggle('dark');
            localStorage.setItem('azurecore-theme', isDark ? 'dark' : 'light');
            syncThemeIcons();
            window.dispatchEvent(new CustomEvent('azurecore-theme-changed', { detail: { dark: isDark } }));
        });
    }

    const header = document.getElementById('main-header');
    const progressBar = document.getElementById('scroll-progress');
    const backToTop = document.getElementById('back-to-top');

    const onScroll = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;

        if (header) {
            header.classList.toggle('nav-scrolled', scrollTop > 40);
        }
        if (progressBar) {
            const pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
            progressBar.style.width = `${pct}%`;
        }
        if (backToTop) {
            const show = scrollTop > 320;
            backToTop.classList.toggle('opacity-0', !show);
            backToTop.classList.toggle('pointer-events-none', !show);
            backToTop.classList.toggle('translate-y-4', !show);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    const revealItems = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        revealItems.forEach((el) => observer.observe(el));
    } else {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    }

    if (!prefersReducedMotion) {
        document.querySelectorAll('.card-lift').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                card.style.setProperty('--mx', `${x}px`);
                card.style.setProperty('--my', `${y}px`);

                const rx = ((y / rect.height) - 0.5) * -4.2;
                const ry = ((x / rect.width) - 0.5) * 4.2;
                card.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-4px)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });
    }

    const animateCounter = (el) => {
        const raw = el.textContent.trim();
        const match = raw.match(/^([-+$]?)(\d+(?:\.\d+)?)(.*)$/);
        if (!match || raw.includes('24/7')) return;

        const prefix = match[1];
        const target = parseFloat(match[2]);
        const suffix = match[3];
        const decimals = match[2].includes('.') ? match[2].split('.')[1].length : 0;
        const duration = 950;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;
            el.textContent = `${prefix}${current.toFixed(decimals)}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = raw;
            }
        };
        requestAnimationFrame(step);
    };

    const kpiNodes = document.querySelectorAll('.hero-mesh p.text-3xl, .hero-mesh p.sm\\:text-4xl');
    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const kpiObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    kpiObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        kpiNodes.forEach((n) => kpiObserver.observe(n));
    }

    if (!prefersReducedMotion) {
        const firstHero = document.querySelector('main > section.hero-mesh');
        if (firstHero) {
            const canvas = document.createElement('canvas');
            canvas.className = 'hero-particles';
            firstHero.prepend(canvas);
            const ctx = canvas.getContext('2d');

            let width = 0;
            let height = 0;
            let nodes = [];

            const resize = () => {
                width = firstHero.clientWidth;
                height = firstHero.clientHeight;
                canvas.width = width;
                canvas.height = height;
                const count = Math.min(24, Math.max(12, Math.floor(width / 65)));
                nodes = Array.from({ length: count }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.42,
                    vy: (Math.random() - 0.5) * 0.42,
                    r: Math.random() * 1.8 + 1.1
                }));
            };

            const draw = () => {
                ctx.clearRect(0, 0, width, height);
                for (let i = 0; i < nodes.length; i++) {
                    const a = nodes[i];
                    a.x += a.vx;
                    a.y += a.vy;
                    if (a.x < 0 || a.x > width) a.vx *= -1;
                    if (a.y < 0 || a.y > height) a.vy *= -1;

                    ctx.beginPath();
                    ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(56, 189, 248, 0.55)';
                    ctx.fill();

                    for (let j = i + 1; j < nodes.length; j++) {
                        const b = nodes[j];
                        const dist = Math.hypot(a.x - b.x, a.y - b.y);
                        if (dist < 145) {
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.strokeStyle = `rgba(56, 189, 248, ${(1 - dist / 145) * 0.22})`;
                            ctx.lineWidth = 1;
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(draw);
            };

            resize();
            window.addEventListener('resize', resize, { passive: true });
            requestAnimationFrame(draw);
        }
    }

    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
});
