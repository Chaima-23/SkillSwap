// Graphiques du tableau de bord administrateur (Chart.js), alimentés par la base de données
document.addEventListener('DOMContentLoaded', () => {
  if (!window.Chart || !window.ADMIN_CHARTS || !document.getElementById('chInscr')) return;
  const C = window.ADMIN_CHARTS; let charts = [];

  const build = () => {
    const css = getComputedStyle(document.documentElement), get = n => css.getPropertyValue(n).trim();
    const txt = get('--txt'), line = get('--line'), primary = get('--p');
    Chart.defaults.color = txt; Chart.defaults.font.family = 'DM Sans';
    charts.forEach(c => c.destroy());
    const base = { maintainAspectRatio: false, plugins: { legend: { display: false } } };
    const scales = { y: { grid: { color: line }, beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } };
    charts = [
      new Chart(document.getElementById('chInscr'), { type: 'line', data: { labels: C.registrations.labels, datasets: [{ data: C.registrations.data, borderColor: primary, backgroundColor: primary + '26', fill: true, tension: .35, pointRadius: 4 }] }, options: { ...base, scales } }),
      new Chart(document.getElementById('chStat'), { type: 'doughnut', data: { labels: C.statuses.labels, datasets: [{ data: C.statuses.data, backgroundColor: ['#12A27F', '#3B82F6', '#FFB020', '#FF5D73', '#A9A6C6'], borderWidth: 0 }] }, options: { ...base, cutout: '62%', plugins: { legend: { display: true, position: 'bottom', labels: { boxWidth: 10 } } } } }),
      new Chart(document.getElementById('chCat'), { type: 'bar', data: { labels: C.categories.labels, datasets: [{ data: C.categories.data, backgroundColor: C.categories.colors, borderRadius: 8 }] }, options: { ...base, scales } }),
    ];
  };

  build();
  // Les couleurs suivent le thème clair / sombre
  new MutationObserver(build).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
});
