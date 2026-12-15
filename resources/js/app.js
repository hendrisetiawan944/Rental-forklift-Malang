import './bootstrap';
import Chart from 'chart.js/auto';
import { initAnimations } from './animations';

window.Chart = Chart;

// Mobile navigation toggle & animations
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (toggleBtn && mobileMenu) {
        toggleBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    initAnimations();
});
