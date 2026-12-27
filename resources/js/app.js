import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const chart = document.querySelector('#attendance-chart');
    if (chart) {
        new Chart(chart, {
            type: 'bar',
            data: {
                labels: JSON.parse(chart.dataset.labels),
                datasets: [{ label: 'Records', data: JSON.parse(chart.dataset.values),
                    backgroundColor: ['#347dbe','#dc6b6a','#e6ad4b','#8b9bb1'],
                    borderRadius: 7, maxBarThickness: 52 }]
            },
            options: { responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid:{color:'#e8edf3'} },
                    x: { grid:{display:false} } } }
        });
    }
    document.querySelector('#nav-toggle')?.addEventListener('click', () =>
        document.querySelector('#sidebar')?.classList.toggle('open'));
    const dialog = document.querySelector('#delete-dialog');
    let pendingForm;
    document.querySelectorAll('.js-delete').forEach(form => form.addEventListener('submit', event => {
        event.preventDefault();
        pendingForm = form;
        dialog.showModal();
    }));
    document.querySelector('#cancel-delete')?.addEventListener('click', () => { pendingForm = null; dialog.close(); });
    document.querySelector('#confirm-delete')?.addEventListener('click', () => { if (pendingForm) pendingForm.submit(); });
    document.querySelectorAll('[data-search]').forEach(input => {
        let timer;
        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => input.form?.requestSubmit(), 650);
        });
    });
});
