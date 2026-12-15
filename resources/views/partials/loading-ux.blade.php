<!-- Bar Progres Navigasi Instan -->
<div id="nav-progress-bar"
     class="fixed top-0 left-0 z-[100] h-[3px] w-0 bg-blue-600 transition-[width,opacity] duration-300 ease-out opacity-0 pointer-events-none"></div>

<script>
(function () {
    const bar = document.getElementById('nav-progress-bar');
    let timer = null;

    function startProgress() {
        if (!bar) return;
        clearInterval(timer);
        bar.style.opacity = '1';
        bar.style.width = '28%';
        let width = 28;
        timer = setInterval(() => {
            if (width < 88) {
                width += Math.max(2, (90 - width) * 0.14);
                bar.style.width = `${width}%`;
            }
        }, 220);
    }

    function resetProgress() {
        if (!bar) return;
        clearInterval(timer);
        bar.style.opacity = '0';
        bar.style.width = '0%';
    }

    window.addEventListener('pageshow', () => {
        resetProgress();
        document.querySelectorAll('[data-loading-active="1"]').forEach((btn) => {
            btn.disabled = false;
            btn.removeAttribute('data-loading-active');
            btn.classList.remove('opacity-75', 'cursor-wait');
            if (btn.dataset.originalHtml) {
                btn.innerHTML = btn.dataset.originalHtml;
            }
        });
    });

    // Indikator instan saat klik tautan navigasi internal
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (!link) return;
        const href = link.getAttribute('href') || '';
        if (
            e.defaultPrevented
            || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey
            || link.target === '_blank'
            || link.hasAttribute('download')
            || href === '' || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')
        ) {
            return;
        }
        try {
            const url = new URL(link.href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;
            startProgress();
        } catch (_) {}
    });

    // Status loading & disable otomatis pada tombol saat form disubmit
    const spinnerSvg = '<svg class="w-3.5 h-3.5 animate-spin inline-block mr-1.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form || e.defaultPrevented) return;

        startProgress();

        const submitter = e.submitter || form.querySelector('button[type="submit"], #btn-publish-now, #btn-cs-publish');
        const buttons = form.querySelectorAll('button[type="submit"], #btn-save-draft, #btn-publish-now, #btn-cs-draft, #btn-cs-publish');

        setTimeout(() => {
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
        }, 0);
    });
})();
</script>
