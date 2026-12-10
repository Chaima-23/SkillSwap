@extends('layouts.student')
@section('page', 'Avis')
@section('content')
<div class="tabs-x mb-3" id="tabs"><button class="on" data-pane="recv">Avis reçus</button><button data-pane="left">Avis laissés</button></div>
<div class="pane on" id="pane-recv">
  @forelse($received as $r)
  <div class="card-x"><div class="d-flex align-items-center gap-2 mb-1"><span class="av" style="--c:{{ $r->booking->learner->color }}">{{ $r->booking->learner->initials }}</span><div class="lh-sm"><strong>{{ $r->booking->learner->name }}</strong><br><small class="text-secondary">{{ $r->booking->offer->title }}</small></div><span class="ms-auto"><x-rating-stars :rating="$r->rating"/></span></div>@if($r->comment)<p class="mb-0 text-secondary">{{ $r->comment }}</p>@endif</div>
  @empty
  <div class="empty card-x"><i class="bi bi-star"></i><p class="text-secondary mt-2 mb-0">Vous n'avez pas encore reçu d'avis.</p></div>
  @endforelse
</div>
<div class="pane" id="pane-left">
  @foreach($toReview as $b)
  <div class="card-x sess" style="--c:{{ $b->offer->user->color }}"><span class="av" style="--c:{{ $b->offer->user->color }}">{{ $b->offer->user->initials }}</span><div class="info"><strong>{{ $b->offer->title }}</strong><div class="small text-secondary">Avec {{ $b->offer->user->name }} · à noter</div></div>
    <form method="POST" action="{{ route('student.reviews.store', $b) }}" class="d-flex gap-1 flex-wrap">@csrf<select name="rating" class="form-select form-select-sm" style="width:auto" aria-label="Note">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor</select><input name="comment" class="form-control form-control-sm" style="width:200px" placeholder="Commentaire"><button class="btn-s">Publier</button></form></div>
  @endforeach
  @forelse($left as $b)
  <div class="card-x"><strong>{{ $b->offer->title }}</strong> <span class="stars ms-2">{{ str_repeat('★', $b->review->rating) }}</span><p class="mb-0 text-secondary">{{ $b->review->comment ?: 'Sans commentaire' }}</p></div>
  @empty
    @if($toReview->isEmpty())<div class="empty card-x"><i class="bi bi-chat-square-text"></i><p class="text-secondary mt-2 mb-0">Vous n'avez laissé aucun avis.</p></div>@endif
  @endforelse
</div>
@endsection
