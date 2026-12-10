// Interactions des espaces étudiant et admin : confirmations, onglets, modales
document.addEventListener('DOMContentLoaded', () => {
  const $ = (s, c = document) => c.querySelector(s), $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
  const modal = id => bootstrap.Modal.getOrCreateInstance($(id));

  // Confirmation avant une action destructive : <form data-confirm-title="..." data-confirm-text="...">
  $$('form[data-confirm-title]').forEach(form => form.addEventListener('submit', e => {
    if (form.dataset.confirmed) return;
    e.preventDefault();
    $('#cmTitle').textContent = form.dataset.confirmTitle;
    $('#cmText').textContent = form.dataset.confirmText || '';
    const ok = $('#cmOk'); ok.textContent = form.dataset.confirmOk || 'Confirmer';
    ok.className = 'btn ' + (form.dataset.confirmDanger ? 'btn-danger' : 'btn-p');
    ok.onclick = () => { form.dataset.confirmed = '1'; form.submit(); };
    modal('#confirmModal').show();
  }));

  // Onglets
  $$('#tabs button').forEach(b => b.addEventListener('click', () => {
    $$('#tabs button').forEach(x => x.classList.toggle('on', x === b));
    $$('.pane').forEach(p => { const on = p.id === 'pane-' + b.dataset.pane; p.classList.toggle('on', on); p.style.display = on ? (p.dataset.block ? 'block' : '') : 'none'; });
  }));

  // Filtre de l'historique des crédits
  $$('#txFilter button').forEach(b => b.addEventListener('click', () => {
    $$('#txFilter button').forEach(x => x.classList.toggle('on', x === b));
    $$('[data-type]').forEach(r => r.style.display = !b.dataset.f || r.dataset.type === b.dataset.f ? '' : 'none');
  }));

  // Réservation : alerte "Solde insuffisant" selon l'offre choisie
  const select = $('[data-cost-select]');
  if (select) {
    const form = select.closest('form'), check = () => {
      const cost = +(select.selectedOptions[0]?.dataset.cost || 0), low = cost > +form.dataset.credits;
      $('#bLow').classList.toggle('d-none', !low); $('#bBtn').disabled = low;
    };
    select.addEventListener('change', check); check();
  }

  // Mes offres : création et modification dans la même fenêtre
  const offerForm = $('#offerForm');
  if (offerForm) {
    const open = (title, action, method, d = {}) => {
      $('#omTitle').textContent = title; offerForm.action = action; $('#offerMethod').value = method;
      $('#ot').value = d.title || ''; $('#oc').value = d.skill || ''; $('#oca').value = d.category_id || ''; $('#on').value = d.level || 'Débutant';
      $('#od').value = d.duration || 1; $('#ox').value = d.description || ''; modal('#offerModal').show();
    };
    $$('[data-offer-new]').forEach(b => b.addEventListener('click', () => open('Nouvelle offre', b.dataset.action, 'POST')));
    $$('[data-offer-edit]').forEach(b => b.addEventListener('click', () => open('Modifier l\'offre', b.dataset.action, 'PUT', JSON.parse(b.dataset.offer))));
  }

  // Admin : catégories (création et modification)
  const catForm = $('#catForm');
  if (catForm) {
    const open = (title, action, method, d = {}) => {
      $('#catTitle').textContent = title; catForm.action = action; $('#catMethod').value = method;
      $('#cn').value = d.name || ''; $('#cd').value = d.description || ''; modal('#catModal').show();
    };
    $$('[data-cat-new]').forEach(b => b.addEventListener('click', () => open('Nouvelle catégorie', b.dataset.action, 'POST')));
    $$('[data-cat-edit]').forEach(b => b.addEventListener('click', () => open('Modifier la catégorie', b.dataset.action, 'PUT', JSON.parse(b.dataset.cat))));
  }

  // Admin : fiche détaillée d'un utilisateur
  $$('[data-user]').forEach(b => b.addEventListener('click', () => {
    const u = JSON.parse(b.dataset.user);
    $('#dmTitle').textContent = u.name;
    $('#dmBody').innerHTML = '<dl class="kv"><dt>Email</dt><dd>' + esc(u.email) + '</dd><dt>Filière</dt><dd>' + esc(u.field) + '</dd><dt>Solde</dt><dd>' + esc(u.credits) + ' h</dd><dt>Offres</dt><dd>' + esc(u.offers) + '</dd><dt>Inscrit le</dt><dd>' + esc(u.since) + '</dd><dt>Statut</dt><dd>' + esc(u.status) + '</dd><dt>Présentation</dt><dd>' + esc(u.bio) + '</dd></dl>';
    modal('#detailModal').show();
  }));
});
