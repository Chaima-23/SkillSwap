@extends('layouts.admin')
@section('page', 'Offres et avis')
@section('content')
<div class="tabs-x mb-3" id="tabs"><button class="on" data-pane="offers">Offres</button><button data-pane="reviews">Avis</button></div>
<div class="pane on" id="pane-offers" style="display:block"><div class="card-x"><div class="tbl-wrap"><table class="tbl"><thead><tr><th>Offre</th><th>Auteur</th><th>Catégorie</th><th>Publiée le</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
  @forelse($offers as $o)
  <tr><td><strong>{{ $o->title }}</strong></td><td>{{ $o->user->name }}</td><td>{{ $o->category_name }}</td><td>{{ $o->created_at->format('d/m/Y') }}</td><td><x-status-badge :status="$o->is_visible ? 'visible' : 'hidden'"/></td>
    <td class="text-nowrap"><form method="POST" action="{{ route('admin.moderation.offers.toggle', $o) }}" class="d-inline">@csrf @method('PATCH')<button class="btn-s">{{ $o->is_visible ? 'Masquer' : 'Afficher' }}</button></form>
      <form method="POST" action="{{ route('admin.moderation.offers.destroy', $o) }}" class="d-inline" data-confirm-title="Supprimer cette offre ?" data-confirm-text="Action définitive : l'offre et ses séances disparaissent de la plateforme." data-confirm-ok="Supprimer" data-confirm-danger="1">@csrf @method('DELETE')<button class="btn-s no">Supprimer</button></form></td></tr>
  @empty<tr><td colspan="6"><div class="empty"><i class="bi bi-megaphone"></i><p class="text-secondary mt-2 mb-0">Aucune offre.</p></div></td></tr>@endforelse
</tbody></table></div></div></div>
<div class="pane" id="pane-reviews"><div class="card-x"><div class="tbl-wrap"><table class="tbl"><thead><tr><th>Auteur</th><th>Offre</th><th>Note</th><th>Commentaire</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
  @forelse($reviews as $r)
  <tr><td>{{ $r->booking->learner->name }}</td><td>{{ $r->booking->offer->title }}</td><td><span class="stars">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</span></td><td style="min-width:220px">{{ $r->comment ?: '-' }}</td><td><x-status-badge :status="$r->is_visible ? 'visible' : 'hidden'"/></td>
    <td class="text-nowrap"><form method="POST" action="{{ route('admin.moderation.reviews.toggle', $r) }}" class="d-inline">@csrf @method('PATCH')<button class="btn-s">{{ $r->is_visible ? 'Masquer' : 'Afficher' }}</button></form>
      <form method="POST" action="{{ route('admin.moderation.reviews.destroy', $r) }}" class="d-inline" data-confirm-title="Supprimer cet avis ?" data-confirm-text="Action définitive." data-confirm-ok="Supprimer" data-confirm-danger="1">@csrf @method('DELETE')<button class="btn-s no">Supprimer</button></form></td></tr>
  @empty<tr><td colspan="6"><div class="empty"><i class="bi bi-chat-square-text"></i><p class="text-secondary mt-2 mb-0">Aucun avis.</p></div></td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
