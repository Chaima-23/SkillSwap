// Comportements communs à toutes les pages : thème, notifications, animations
(function () {
  const root = document.documentElement, $ = (s, c = document) => c.querySelector(s), $$ = (s, c = document) => [...c.querySelectorAll(s)];

  // Notifications (toasts)
  window.toast = (msg, type = 'ok') => {
    let box = $('#toasts'); if (!box) { box = document.createElement('div'); box.id = 'toasts'; document.body.append(box); }
    const t = document.createElement('div'); t.className = 'toast-x ' + (type === 'err' ? 'err' : '');
    t.innerHTML = '<i class="bi ' + (type === 'err' ? 'bi-exclamation-circle text-danger' : 'bi-check-circle-fill') + '"></i><span></span>';
    t.querySelector('span').textContent = msg; box.append(t);
    setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 300); }, 4500);
  };

  // Thème clair / sombre (le thème initial est appliqué dans <head>)
  $$('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => {
    const t = root.dataset.theme === 'dark' ? 'light' : 'dark';
    root.classList.add('theme-anim'); root.dataset.theme = t; root.dataset.bsTheme = t;
    try { localStorage.setItem('ss_theme', t); } catch (e) {}
    setTimeout(() => root.classList.remove('theme-anim'), 450);
  }));

  // Apparition au scroll + compteurs animés
  const io = new IntersectionObserver(es => es.forEach(en => {
    if (!en.isIntersecting) return; const el = en.target; el.classList.add('in'); io.unobserve(el);
    if (el.dataset.count) {
      const end = +el.dataset.count, dec = el.dataset.dec ? 1 : 0, t0 = performance.now();
      const tick = n => { const p = Math.min((n - t0) / 1400, 1); el.textContent = (end * (1 - Math.pow(1 - p, 3))).toFixed(dec).replace(/\B(?=(\d{3})+(?!\d))/g, ' '); if (p < 1) requestAnimationFrame(tick); };
      requestAnimationFrame(tick);
    }
  }), { threshold: .15 });
  $$('.reveal').forEach((e, i) => { e.style.transitionDelay = (i % 4) * 70 + 'ms'; io.observe(e); });
  $$('[data-count]').forEach(e => io.observe(e));

  // Afficher / masquer un mot de passe
  $$('[data-toggle-pw]').forEach(b => b.addEventListener('click', () => {
    const i = $(b.dataset.togglePw); i.type = i.type === 'password' ? 'text' : 'password';
    b.querySelector('i').className = 'bi ' + (i.type === 'password' ? 'bi-eye' : 'bi-eye-slash');
  }));
})();
