import './bootstrap';

// Mobile navigation toggle (instan, ringan)
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (toggleBtn && mobileMenu) {
        toggleBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Muat Chart.js secara dinamis HANYA di halaman Dashboard Admin
    if (document.getElementById('trafficTrendChart')) {
        import('chart.js/auto').then(({ default: Chart }) => {
            window.Chart = Chart;
            window.dispatchEvent(new Event('chartjs:ready'));
        });
    }

    // Inisialisasi animasi non-blocking agar tidak menahan initial paint
    const startAnimations = () => {
        import('./animations').then(({ initAnimations }) => initAnimations());
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(startAnimations, { timeout: 250 });
    } else {
        window.requestAnimationFrame(startAnimations);
    }
});
