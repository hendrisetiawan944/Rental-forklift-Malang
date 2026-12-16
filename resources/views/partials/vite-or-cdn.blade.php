@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        xs: '0 1px 2px 0 rgb(0 0 0 / 0.05)',
                    },
                    spacing: {
                        '4.5': '1.125rem',
                        '5.5': '1.375rem',
                        '15': '3.75rem',
                        '18': '4.5rem',
                    },
                    scale: {
                        '102': '1.02',
                        '103': '1.03',
                    },
                },
            },
        };
    </script>
    <style>
        html {
            scroll-behavior: smooth;
        }
        [data-page-transition] {
            transition: opacity 0.2s ease-out, transform 0.2s ease-out;
        }
        [data-page-transition].page-leaving {
            opacity: 0.35;
            transform: translateY(6px);
            pointer-events: none;
        }
        @media (prefers-reduced-motion: reduce) {
            [data-page-transition],
            [data-page-transition].page-leaving {
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
        .editorial-content {
            color: #334155;
            line-height: 1.8;
            font-size: 1.03rem;
        }
        .editorial-content p {
            margin-bottom: 1.15rem;
        }
        .editorial-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
        }
        .editorial-content h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 1.6rem;
            margin-bottom: 0.6rem;
        }
        .editorial-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1.15rem;
        }
        .editorial-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1.15rem;
        }
        .editorial-content li {
            margin-bottom: 0.4rem;
        }
        .editorial-content blockquote {
            border-left: 4px solid #2563eb;
            background-color: #eff6ff;
            padding: 1rem 1.25rem;
            margin: 1.5rem 0;
            border-radius: 0 0.5rem 0.5rem 0;
            font-style: italic;
            color: #1e3a8a;
        }
        .editorial-content a {
            color: #2563eb;
            text-decoration: underline;
        }
        .rich-editor-field:empty::before {
            content: attr(data-placeholder);
            color: #94a3b8;
            pointer-events: none;
            display: block;
        }
        .hero-car-blend {
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 15%, #000 90%, transparent 100%),
                                linear-gradient(to bottom, transparent 0%, #000 14%, #000 84%, transparent 100%);
            -webkit-mask-composite: source-in;
            mask-image: linear-gradient(to right, transparent 0%, #000 15%, #000 90%, transparent 100%),
                        linear-gradient(to bottom, transparent 0%, #000 14%, #000 84%, transparent 100%);
            mask-composite: intersect;
        }
    </style>
    @if (!empty($includeCharts))
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endif
    @if (!empty($includePublicNav))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const toggleBtn = document.getElementById('mobile-menu-toggle');
                const mobileMenu = document.getElementById('mobile-menu');
                if (toggleBtn && mobileMenu) {
                    toggleBtn.addEventListener('click', () => {
                        mobileMenu.classList.toggle('hidden');
                    });
                }
            });
        </script>
    @endif
    <script type="module">
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const startCdnMotion = async () => {
            try {
                const { animate, press } = await import('https://cdn.jsdelivr.net/npm/motion@12/+esm');

                window.animateAdminLoginOverlay = (overlay, card, progressFill) => {
                    if (!overlay) return;
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex');
                    if (reduced) {
                        if (progressFill) progressFill.style.width = '82%';
                        return;
                    }
                    animate(overlay, { opacity: [0, 1] }, { duration: 0.2, easing: 'ease-out' });
                    if (card) animate(card, { opacity: [0, 1], y: [10, 0], scale: [0.97, 1] }, { duration: 0.26, easing: 'ease-out' });
                    if (progressFill) animate(progressFill, { width: ['18%', '84%'] }, { duration: 0.85, easing: 'ease-out' });
                };

                if (reduced) return;

                const pageRoot = document.querySelector('[data-page-transition]');
                if (pageRoot) {
                    pageRoot.classList.remove('page-leaving');
                    const enterAnim = animate(
                        pageRoot,
                        { opacity: [0, 1], y: [12, 0] },
                        { duration: 0.38, easing: [0.22, 1, 0.36, 1] }
                    );
                    enterAnim.finished
                        .then(() => {
                            pageRoot.style.opacity = '';
                            pageRoot.style.transform = '';
                        })
                        .catch(() => {});
                }

                document.querySelectorAll('[data-motion="btn"], .segment-btn, button[type="submit"]').forEach((el) => {
                    press(el, (t) => {
                        animate(t, { scale: 0.98 }, { duration: 0.1, easing: 'ease-out' });
                        return () => animate(t, { scale: 1 }, { duration: 0.14, easing: 'ease-out' });
                    });
                });

                const pageType = document.body?.dataset?.pageType || '';
                const hasGsap = Boolean(document.querySelector('[data-gsap], [data-gsap-stagger]'));
                if (pageType !== 'public' && !hasGsap) return;

                const [{ default: gsap }, { ScrollTrigger }] = await Promise.all([
                    import('https://cdn.jsdelivr.net/npm/gsap@3/+esm'),
                    import('https://cdn.jsdelivr.net/npm/gsap@3/ScrollTrigger/+esm'),
                ]);
                gsap.registerPlugin(ScrollTrigger);

                if (pageType === 'public') {
                    const { default: Lenis } = await import('https://cdn.jsdelivr.net/npm/lenis@1/+esm');
                    document.documentElement.style.scrollBehavior = 'auto';
                    const lenis = new Lenis({ duration: 1.0, smoothWheel: true, touchMultiplier: 1.4 });
                    window.__lenis = lenis;
                    lenis.on('scroll', ScrollTrigger.update);
                    gsap.ticker.add((t) => lenis.raf(t * 1000));
                    gsap.ticker.lagSmoothing(0);
                }

                const heroItems = document.querySelectorAll('[data-gsap="hero-item"]');
                if (heroItems.length) {
                    gsap.from(heroItems, { y: 16, opacity: 0, duration: 0.48, stagger: 0.055, ease: 'power2.out', clearProps: 'transform,opacity' });
                }
                const heroMedia = document.querySelector('[data-gsap="hero-media"]');
                if (heroMedia) {
                    gsap.from(heroMedia, { y: 16, opacity: 0, duration: 0.55, delay: 0.1, ease: 'power2.out', clearProps: 'transform,opacity' });
                }
                document.querySelectorAll('[data-gsap="reveal-section"]').forEach((el) => {
                    gsap.from(el, { y: 16, opacity: 0, duration: 0.45, ease: 'power2.out', clearProps: 'transform,opacity', scrollTrigger: { trigger: el, start: 'top 90%', once: true } });
                });
                document.querySelectorAll('[data-gsap-stagger]').forEach((container) => {
                    const kids = Array.from(container.children).filter((c) => !c.classList.contains('hidden'));
                    if (kids.length) {
                        gsap.from(kids, { y: 14, opacity: 0, duration: 0.42, stagger: 0.06, ease: 'power2.out', clearProps: 'transform,opacity', scrollTrigger: { trigger: container, start: 'top 88%', once: true } });
                    }
                });
            } catch (_) {}
        };

        const schedule = () => {
            window.requestAnimationFrame(startCdnMotion);
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', schedule);
        } else {
            schedule();
        }
    </script>
@endif
