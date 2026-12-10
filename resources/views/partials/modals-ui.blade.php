{{-- Modale de confirmation (actions destructives) et modale de détails, partagées par les espaces étudiant et admin --}}
<div class="modal fade" id="confirmModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <div class="modal-body p-4"><h2 class="h5" id="cmTitle"></h2><p class="text-secondary mb-4" id="cmText"></p>
    <div class="d-flex justify-content-end gap-2"><button type="button" class="btn-o" data-bs-dismiss="modal">Retour</button><button type="button" class="btn" id="cmOk"></button></div></div></div></div></div>
<div class="modal fade" id="detailModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <div class="modal-header"><h2 class="h5 m-0" id="dmTitle"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
  <div class="modal-body" id="dmBody"></div></div></div></div>
