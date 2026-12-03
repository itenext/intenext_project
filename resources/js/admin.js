import { createIcons, icons } from 'lucide';
import {
    Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });

    // Mobile sidebar
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-overlay');
    const toggle = document.getElementById('admin-menu-toggle');

    if (sidebar && overlay && toggle) {
        const setOpen = (open) => {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
        };
        toggle.addEventListener('click', () => setOpen(sidebar.classList.contains('-translate-x-full')));
        overlay.addEventListener('click', () => setOpen(false));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
    }

    // Monthly enquiries chart
    const canvas = document.getElementById('enquiry-chart');
    if (canvas) {
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const values = JSON.parse(canvas.dataset.values || '[]');

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Enquiries',
                    data: values,
                    backgroundColor: '#5268B5',
                    hoverBackgroundColor: '#30385F',
                    borderRadius: 6,
                    maxBarThickness: 36,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef0f6' } },
                    x: { grid: { display: false } },
                },
            },
        });
    }
});