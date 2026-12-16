import { animate, press } from 'motion';

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export async function initAnimations() {
    // Helper transisi overlay login admin berbasis Motion
    window.animateAdminLoginOverlay = (overlay, card, progressFill) => {
        if (!overlay) return;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');

        if (prefersReducedMotion()) {
            overlay.style.opacity = '1';
            if (progressFill) progressFill.style.width = '82%';
            return;
        }

        animate(overlay, { opacity: [0, 1] }, { duration: 0.2, easing: 'ease-out' });

        if (card) {
            animate(
                card,
                { opacity: [0, 1], y: [10, 0], scale: [0.97, 1] },
                { duration: 0.26, easing: 'ease-out' }
            );
        }

        if (progressFill) {
            animate(
                progressFill,
                { width: ['18%', '84%'] },
                { duration: 0.85, easing: 'ease-out' }
            );
        }
    };

    if (prefersReducedMotion()) {
        return;
    }

    const pageType = document.body?.dataset?.pageType || '';

    // 0. Animasi Masuk Halaman (Page Enter) — halus di publik, super ringan & instan di admin
    const pageRoot = document.querySelector('[data-page-transition]');
    if (pageRoot) {
        pageRoot.classList.remove('page-leaving');
        const enterAnim = animate(
            pageRoot,
            pageType === 'admin' ? { opacity: [0.6, 1] } : { opacity: [0, 1], y: [12, 0] },
            { duration: pageType === 'admin' ? 0.18 : 0.38, easing: [0.22, 1, 0.36, 1] }
        );
        enterAnim.finished
            .then(() => {
                pageRoot.style.opacity = '';
                pageRoot.style.transform = '';
            })
            .catch(() => {});
    }

    // Pastikan state visual bersih ketika halaman dipulihkan dari bfcache
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        const root = document.querySelector('[data-page-transition]');
        if (root) {
            root.classList.remove('page-leaving');
            root.style.opacity = '';
            root.style.transform = '';
        }
    });

    // 1. Motion Micro-Interactions (hanya di halaman publik/auth agar tombol admin tetap instan)
    if (pageType !== 'admin') {
        document
            .querySelectorAll('[data-motion="btn"], .segment-btn, button[type="submit"]')
            .forEach((el) => {
                press(el, (target) => {
                    animate(target, { scale: 0.98 }, { duration: 0.1, easing: 'ease-out' });
                    return () => {
                        animate(target, { scale: 1 }, { duration: 0.14, easing: 'ease-out' });
                    };
                });
            });

        document.querySelectorAll('[data-motion="nav-link"]').forEach((link) => {
            link.addEventListener('mouseenter', () => {
                animate(link, { y: -1 }, { duration: 0.14, easing: 'ease-out' });
            });
            link.addEventListener('mouseleave', () => {
                animate(link, { y: 0 }, { duration: 0.16, easing: 'ease-out' });
            });
        });
    }

    const hasGsapNodes = Boolean(
        document.querySelector('[data-gsap], [data-gsap-stagger]')
    );

    // Jangan muat Lenis / GSAP di halaman Admin atau Login yang tidak membutuhkannya
    if (pageType !== 'public' && !hasGsapNodes) {
        return;
    }

    const [{ default: gsap }, { ScrollTrigger }] = await Promise.all([
        import('gsap'),
        import('gsap/ScrollTrigger'),
    ]);

    gsap.registerPlugin(ScrollTrigger);

    // 2. Lenis Smooth Scroll — khusus halaman publik
    if (pageType === 'public') {
        const { default: Lenis } = await import('lenis');
        document.documentElement.style.scrollBehavior = 'auto';

        const lenis = new Lenis({
            duration: 1.0,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            touchMultiplier: 1.4,
        });

        window.__lenis = lenis;
        lenis.on('scroll', ScrollTrigger.update);

        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);

        document.querySelectorAll('a[href*="#"]').forEach((anchor) => {
            anchor.addEventListener('click', (e) => {
                const href = anchor.getAttribute('href') || '';
                if (href === '#') return;
                try {
                    const url = new URL(anchor.href, window.location.origin);
                    if (url.pathname === window.location.pathname && url.hash) {
                        const target = document.querySelector(url.hash);
                        if (target) {
                            e.preventDefault();
                            lenis.scrollTo(target, { offset: -72 });
                        }
                    }
                } catch (_) {}
            });
        });
    }

    // 3. GSAP Hero & Scroll-Triggered Reveals
    const heroItems = document.querySelectorAll('[data-gsap="hero-item"]');
    if (heroItems.length > 0) {
        gsap.from(heroItems, {
            y: 16,
            opacity: 0,
            duration: 0.48,
            stagger: 0.055,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    const heroMedia = document.querySelector('[data-gsap="hero-media"]');
    if (heroMedia) {
        gsap.from(heroMedia, {
            y: 16,
            opacity: 0,
            duration: 0.55,
            delay: 0.1,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    document.querySelectorAll('[data-gsap="reveal-section"]').forEach((section) => {
        gsap.from(section, {
            y: 16,
            opacity: 0,
            duration: 0.45,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: section,
                start: 'top 90%',
                once: true,
            },
        });
    });

    document.querySelectorAll('[data-gsap-stagger]').forEach((container) => {
        const children = Array.from(container.children).filter(
            (el) => !el.classList.contains('hidden')
        );
        if (children.length === 0) return;

        gsap.from(children, {
            y: 14,
            opacity: 0,
            duration: 0.42,
            stagger: 0.06,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: container,
                start: 'top 88%',
                once: true,
            },
        });
    });
}
