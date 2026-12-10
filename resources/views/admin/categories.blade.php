@extends('layouts.admin')
@section('page', 'Catégories')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><p class="text-secondary m-0">{{ $categories->count() }} catégorie{{ $categories->count() > 1 ? 's' : '' }}</p><button class="btn-p" data-cat-new data-action="{{ route('admin.categories.store') }}"><i class="bi bi-plus-lg"></i> Nouvelle catégorie</button></div>
<div class="card-x"><div class="tbl-wrap"><table class="tbl"><thead><tr><th>Catégorie</th><th>Description</th><th>Compétences</th><th>Offres</th><th>Actions</th></tr></thead><tbody>
  @forelse($categories as $c)
  <tr><td><span class="colordot me-2" style="background:{{ $c->color }}"></span><strong>{{ $c->name }}</strong></td><td class="text-secondary">{{ $c->description }}</td><td>{{ $c->skills_count }}</td><td>{{ $c->offers_count }}</td>
    <td class="text-nowrap"><button class="btn-s" data-cat-edit data-action="{{ route('admin.categories.update', $c) }}" data-cat="{{ json_encode(['name' => $c->name, 'description' => $c->description]) }}"><i class="bi bi-pencil"></i> Modifier</button>
      <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" data-confirm-title="Supprimer cette catégorie ?" data-confirm-text="Les compétences associées resteront sans catégorie." data-confirm-ok="Supprimer" data-confirm-danger="1">@csrf @method('DELETE')<button class="btn-s no"><i class="bi bi-trash"></i> Supprimer</button></form></td></tr>
  @empty<tr><td colspan="5"><div class="empty"><i class="bi bi-tags"></i><p class="text-secondary mt-2 mb-0">Aucune catégorie.</p></div></td></tr>@endforelse
</tbody></table></div></div>
<div class="modal fade" id="catModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="catForm" method="POST" action="{{ route('admin.categories.store') }}">@csrf<input type="hidden" name="_method" value="POST" id="catMethod">
  <div class="modal-header"><h2 class="h5 m-0" id="catTitle">Nouvelle catégorie</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
  <div class="modal-body"><label class="form-label" for="cn">Nom</label><input id="cn" name="name" class="form-control" required minlength="3" maxlength="100"><label class="form-label mt-2" for="cd">Description</label><input id="cd" name="description" class="form-control" maxlength="255"></div>
  <div class="modal-footer"><button type="button" class="btn-o" data-bs-dismiss="modal">Annuler</button><button class="btn-p">Enregistrer</button></div></form></div></div>
@endsection
