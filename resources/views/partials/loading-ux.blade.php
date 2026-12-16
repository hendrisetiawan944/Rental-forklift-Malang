<!-- Bar Progres Navigasi Instan -->
<div id="nav-progress-bar"
     class="fixed top-0 left-0 z-[100] h-[3px] w-0 bg-blue-600 shadow-[0_0_8px_rgba(37,99,235,0.35)] transition-[width,opacity] duration-200 ease-out opacity-0 pointer-events-none"></div>

<script>
(function () {
    const bar = document.getElementById('nav-progress-bar');
    const prefersReducedMotion = () =>
        typeof window !== 'undefined' &&
        window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let timer = null;
    let safetyTimer = null;

    function startProgress() {
        if (!bar) return;
        clearInterval(timer);
        clearTimeout(safetyTimer);
        bar.style.opacity = '1';
        bar.style.width = '24%';
        let width = 24;
        timer = setInterval(() => {
            if (width < 88) {
                width += Math.max(2, (90 - width) * 0.14);
                bar.style.width = `${width}%`;
            }
        }, 180);

        // Pengaman jika navigasi dibatalkan atau server tidak merespons
        safetyTimer = setTimeout(resetTransitionState, 12000);
    }

    function startPageLeave() {
        startProgress();
        if (prefersReducedMotion()) return;
        const pageRoot = document.querySelector('[data-page-transition]');
        if (pageRoot) {
            pageRoot.classList.add('page-leaving');
        }
    }

    function resetTransitionState() {
        clearInterval(timer);
        clearTimeout(safetyTimer);

        if (bar) {
            bar.style.opacity = '0';
            bar.style.width = '0%';
        }

        document.querySelectorAll('[data-page-transition]').forEach((el) => {
            el.classList.remove('page-leaving');
            el.style.opacity = '';
            el.style.transform = '';
            el.style.pointerEvents = '';
        });

        document.querySelectorAll('[data-loading-active="1"]').forEach((btn) => {
            btn.disabled = false;
            btn.removeAttribute('data-loading-active');
            btn.classList.remove('opacity-75', 'cursor-wait');
            if (btn.dataset.originalHtml) {
                btn.innerHTML = btn.dataset.originalHtml;
            }
        });
    }

    // Reset bersih saat kembali lewat Back/Forward browser (bfcache)
    window.addEventListener('pageshow', resetTransitionState);

    // Indikator instan & fade-out halus saat klik tautan navigasi internal
    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
        }
        const link = e.target.closest('a[href]');
        if (!link) return;
        const href = (link.getAttribute('href') || '').trim();
        if (
            link.target === '_blank'
            || link.hasAttribute('download')
            || link.dataset.noTransition !== undefined
            || href === ''
            || href.startsWith('#')
            || href.startsWith('javascript:')
            || href.startsWith('mailto:')
            || href.startsWith('tel:')
        ) {
            return;
        }
        try {
            const url = new URL(link.href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
                return;
            }
            startPageLeave();
        } catch (_) {}
    });

    // Status loading & disable otomatis pada tombol saat form disubmit
    const spinnerSvg = '<svg class="w-3.5 h-3.5 animate-spin inline-block mr-1.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form || e.defaultPrevented) return;

        startProgress();

        const submitter = form._activeSubmitter
            || e.submitter
            || form.querySelector('button[type="submit"], #btn-publish-now, #btn-cs-publish');
        form._activeSubmitter = null;

        const buttons = form.querySelectorAll('button[type="submit"], #btn-save-draft, #btn-publish-now, #btn-cs-draft, #btn-cs-publish');

        window.requestAnimationFrame(() => {
            buttons.forEach((btn) => {
                if (btn.dataset.loadingActive === '1') return;
                btn.dataset.loadingActive = '1';
                btn.dataset.originalHtml = btn.innerHTML;
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-wait');
                if (btn === submitter) {
                    const label = (btn.dataset.loadingText || 'Menyimpan...');
                    btn.innerHTML = `${spinnerSvg}<span>${label}</span>`;
                }
            });
        });
    });
})();
</script>
