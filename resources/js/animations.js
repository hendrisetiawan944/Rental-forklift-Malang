import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate, press } from 'motion';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export function initAnimations() {
    // Expose Motion-powered login overlay helper (respects reduced motion)
    window.animateAdminLoginOverlay = (overlay, card, progressFill) => {
        if (!overlay) return;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');

        if (prefersReducedMotion()) {
            overlay.style.opacity = '1';
            if (progressFill) progressFill.style.width = '82%';
            return;
        }

        animate(overlay, { opacity: [0, 1] }, { duration: 0.22, easing: 'ease-out' });

        if (card) {
            animate(
                card,
                { opacity: [0, 1], y: [10, 0], scale: [0.97, 1] },
                { duration: 0.28, easing: 'ease-out' }
            );
        }

        if (progressFill) {
            animate(
                progressFill,
                { width: ['18%', '84%'] },
                { duration: 0.9, easing: 'ease-out' }
            );
        }
    };

    if (prefersReducedMotion()) {
        return;
    }

    const pageType = document.body?.dataset?.pageType || '';

    // 1. Lenis Smooth Scroll — hanya di halaman publik agar form/admin tetap natural & tidak stuck
    if (pageType === 'public') {
        document.documentElement.style.scrollBehavior = 'auto';

        const lenis = new Lenis({
            duration: 1.05,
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

        // Smooth scroll untuk tautan anchor di halaman yang sama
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
                } catch (_) {
                    // Biarkan perilaku default browser
                }
            });
        });
    }

    // 2. GSAP Hero Entrance (halus, cepat, tidak mengunci opacity jika JS tidak jalan)
    const heroItems = document.querySelectorAll('[data-gsap="hero-item"]');
    if (heroItems.length > 0) {
        gsap.from(heroItems, {
            y: 16,
            opacity: 0,
            duration: 0.52,
            stagger: 0.06,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    const heroMedia = document.querySelector('[data-gsap="hero-media"]');
    if (heroMedia) {
        gsap.from(heroMedia, {
            y: 18,
            opacity: 0,
            duration: 0.6,
            delay: 0.12,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    // 3. GSAP Scroll-Triggered Section & Stagger Card Reveals
    document.querySelectorAll('[data-gsap="reveal-section"]').forEach((section) => {
        gsap.from(section, {
            y: 18,
            opacity: 0,
            duration: 0.48,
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
            y: 16,
            opacity: 0,
            duration: 0.46,
            stagger: 0.065,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: container,
                start: 'top 88%',
                once: true,
            },
        });
    });

    // 4. Motion Micro-Interactions (tombol & navigasi)
    const interactiveButtons = document.querySelectorAll(
        '[data-motion="btn"], .segment-btn, button[type="submit"]'
    );
    interactiveButtons.forEach((el) => {
        press(el, (target) => {
            animate(target, { scale: 0.98 }, { duration: 0.12, easing: 'ease-out' });
            return () => {
                animate(target, { scale: 1 }, { duration: 0.16, easing: 'ease-out' });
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
