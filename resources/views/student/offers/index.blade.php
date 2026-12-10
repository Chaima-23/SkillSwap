@extends('layouts.student')
@section('page', 'Mes offres')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><p class="text-secondary m-0">{{ $offers->count() }} offre{{ $offers->count() > 1 ? 's' : '' }}</p><button class="btn-p" data-offer-new data-action="{{ route('student.offers.store') }}"><i class="bi bi-plus-lg"></i> Nouvelle offre</button></div>
<div class="row g-3">
  @forelse($offers as $o)
  <div class="col-md-6"><div class="card-x h-100"><div class="d-flex justify-content-between"><span class="chip" style="--c:{{ $o->color }}">{{ $o->skill->name }}</span><span class="text-secondary small"><i class="bi bi-clock"></i> {{ $o->duration }} h · {{ $o->level }}</span></div>
    <h3 class="h5 mt-2">{{ $o->title }}@unless($o->is_visible) <span class="badge-st st-en_attente">Masquée par l'administrateur</span>@endunless</h3><p class="text-secondary">{{ $o->description }}</p>
    <div class="d-flex gap-2">
      <button class="btn-s" data-offer-edit data-action="{{ route('student.offers.update', $o) }}" data-offer="{{ json_encode(['title' => $o->title, 'skill' => $o->skill->name, 'category_id' => $o->skill->category_id, 'level' => $o->level, 'duration' => $o->duration, 'description' => $o->description]) }}"><i class="bi bi-pencil"></i> Modifier</button>
      <form method="POST" action="{{ route('student.offers.destroy', $o) }}" data-confirm-title="Supprimer cette offre ?" data-confirm-text="Elle ne sera plus visible par les étudiants." data-confirm-ok="Supprimer" data-confirm-danger="1">@csrf @method('DELETE')<button class="btn-s no"><i class="bi bi-trash"></i> Supprimer</button></form>
    </div></div></div>
  @empty
  <div class="col-12"><div class="empty card-x"><i class="bi bi-megaphone"></i><h3 class="h5 mt-2">Aucune offre publiée</h3><p class="text-secondary">Publiez une compétence pour gagner des crédits.</p></div></div>
  @endforelse
</div>
<div class="modal fade" id="offerModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" id="offerForm" method="POST" action="{{ route('student.offers.store') }}">@csrf<input type="hidden" name="_method" value="POST" id="offerMethod">
  <div class="modal-header"><h2 class="h5 m-0" id="omTitle">Nouvelle offre</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
  <div class="modal-body">
    <label class="form-label" for="ot">Titre</label><input id="ot" name="title" class="form-control" required minlength="5" maxlength="150">
    <label class="form-label mt-2" for="oc">Compétence</label><input id="oc" name="skill" class="form-control" required maxlength="100">
    <label class="form-label mt-2" for="oca">Catégorie</label><select id="oca" name="category_id" class="form-select"><option value="">Autre</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
    <div class="row g-2 mt-0"><div class="col"><label class="form-label mt-2" for="on">Niveau</label><select id="on" name="level" class="form-select">@foreach(['Débutant', 'Intermédiaire', 'Avancé', 'Tous niveaux'] as $level)<option>{{ $level }}</option>@endforeach</select></div><div class="col"><label class="form-label mt-2" for="od">Durée (h)</label><input id="od" name="duration" type="number" min="1" max="4" value="1" class="form-control" required></div></div>
    <label class="form-label mt-2" for="ox">Description</label><textarea id="ox" name="description" rows="3" class="form-control" required maxlength="1000"></textarea>
  </div>
  <div class="modal-footer"><button type="button" class="btn-o" data-bs-dismiss="modal">Annuler</button><button class="btn-p">Enregistrer</button></div></form></div></div>
@endsection