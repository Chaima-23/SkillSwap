@props(['booking', 'role'])
@php
    $me = auth()->user();
    $person = $booking->personFor($me);
@endphp
<div class="card-x sess" style="--c:{{ $person->color }}">
  <span class="av" style="--c:{{ $person->color }}">{{ $person->initials }}</span>
  <div class="info">
    <strong>{{ $booking->offer->title }}</strong>
    <div class="text-secondary small">{{ $role === 'give' ? 'Apprenant' : 'Enseignant' }} : {{ $person->name }} · {{ $booking->scheduled_at->format('d/m/Y H:i') }} · {{ $booking->mode === 'online' ? 'En ligne' : 'Campus' }}</div>
    @if($role === 'give' && $booking->message)<div class="small text-secondary fst-italic">« {{ $booking->message }} »</div>@endif
    @if(in_array($booking->status, ['accepted', 'completed']))
      <div class="d-flex flex-wrap gap-2 mt-2">
        @if($booking->mode === 'online')
          @if($booking->zoom_link)<a class="btn-s ok" href="{{ $booking->zoom_link }}" target="_blank" rel="noopener"><i class="bi bi-camera-video"></i> {{ $role === 'learn' ? 'Rejoindre sur Zoom' : 'Lien Zoom envoyé' }}</a>@endif
        @else
          <span class="chip"><i class="bi bi-geo-alt"></i> Bibliothèque du campus</span>
        @endif
        @if($booking->document_path)
          <a class="btn-s" href="{{ route('student.bookings.document', $booking) }}"><i class="bi bi-file-earmark-pdf"></i> {{ $booking->document_title }}</a>
        @endif
      </div>
    @endif
    @can('accept', $booking)
      <form method="POST" action="{{ route('student.bookings.accept', $booking) }}" enctype="multipart/form-data" class="mt-2">@csrf
        @if($booking->mode === 'online')
          <label class="form-label small mb-1" for="zl{{ $booking->id }}">Lien Zoom (séance en ligne)</label>
          <input id="zl{{ $booking->id }}" name="zoom_link" type="url" class="form-control form-control-sm mb-2" placeholder="https://zoom.us/j/..." required>
        @else
          <div class="small text-secondary mb-2"><i class="bi bi-geo-alt"></i> Séance sur le campus : aucun lien Zoom à envoyer.</div>
        @endif
        <label class="form-label small mb-1" for="zd{{ $booking->id }}">PDF de révision (envoyé avec la confirmation)</label>
        <input id="zd{{ $booking->id }}" name="document" type="file" accept="application/pdf" class="form-control form-control-sm mb-2" required>
        <button class="btn-s ok">Accepter et envoyer</button>
      </form>
    @endcan
  </div>
  <x-status-badge :status="$booking->status"/>
  <div class="acts">
    @can('refuse', $booking)
      <form method="POST" action="{{ route('student.bookings.refuse', $booking) }}" data-confirm-title="Refuser la demande ?" data-confirm-text="L'apprenant sera informé de votre refus." data-confirm-ok="Refuser" data-confirm-danger="1">@csrf<button class="btn-s no">Refuser</button></form>
    @endcan
    @can('complete', $booking)
      <form method="POST" action="{{ route('student.bookings.complete', $booking) }}" data-confirm-title="Confirmer la séance ?" data-confirm-text="Vous recevrez {{ $booking->offer->duration }} crédit(s) et l'apprenant en dépensera autant." data-confirm-ok="Confirmer">@csrf<button class="btn-s ok">Confirmer la séance</button></form>
    @endcan
    @can('cancel', $booking)
      <form method="POST" action="{{ route('student.bookings.cancel', $booking) }}" data-confirm-title="Annuler la séance ?" data-confirm-text="Cette action est définitive." data-confirm-ok="Annuler la séance" data-confirm-danger="1">@csrf<button class="btn-s no">Annuler</button></form>
    @endcan
    @can('review', $booking)
      <form method="POST" action="{{ route('student.reviews.store', $booking) }}" class="d-flex gap-1 flex-wrap">@csrf
        <select name="rating" class="form-select form-select-sm" style="width:auto" aria-label="Note">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor</select>
        <input name="comment" class="form-control form-control-sm" style="width:170px" placeholder="Commentaire"><button class="btn-s">Avis</button>
      </form>
    @endcan
    @if($role === 'learn' && $booking->review)<span class="stars">{{ str_repeat('★', $booking->review->rating) }}</span>@endif
  </div>
</div>
