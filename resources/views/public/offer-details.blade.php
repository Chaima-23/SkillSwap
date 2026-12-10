@extends('layouts.app')
@section('title', $offer->title.' | SkillSwap')
@section('content')
<section class="section"><div class="container">
  <a href="{{ route('offers.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Retour aux offres</a>
  <div class="row g-4 mt-1">
    <div class="col-lg-7">
      <span class="chip" style="--c:{{ $offer->color }}">{{ $offer->category_name }}</span>
      <h1 class="mt-2" style="font-size:clamp(2rem,4vw,3rem)">{{ $offer->title }}</h1>
      <div class="d-flex flex-wrap gap-3 text-secondary mb-3"><span><i class="bi bi-bar-chart"></i> {{ $offer->level }}</span><span><i class="bi bi-clock"></i> {{ $offer->duration }} h</span><span><i class="bi bi-laptop"></i> En ligne ou campus</span></div>
      <p class="fs-5">{{ $offer->description }}</p>
      <div class="card-x my-4"><div class="d-flex align-items-center gap-3"><span class="av" style="--c:{{ $offer->user->color }};width:60px;height:60px">{{ $offer->user->initials }}</span>
        <div><h2 class="h5 mb-1">{{ $offer->user->name }}</h2><x-rating-stars :rating="(float) $offer->reviews_avg_rating" :count="$offer->reviews_count"/></div></div>
        @if($offer->user->bio)<p class="text-secondary mt-3 mb-0">{{ $offer->user->bio }}</p>@endif</div>
      <h2 class="h4 mt-5">Avis</h2>
      @forelse($reviews as $review)
      <div class="card-x mb-3"><div class="d-flex align-items-center gap-2 mb-2"><span class="av" style="--c:{{ $review->booking->learner->color }}">{{ $review->booking->learner->initials }}</span><strong>{{ $review->booking->learner->name }}</strong><span class="ms-auto"><x-rating-stars :rating="$review->rating"/></span></div>@if($review->comment)<p class="mb-0 text-secondary">{{ $review->comment }}</p>@endif</div>
      @empty
      <div class="card-x text-secondary">Aucun avis pour le moment.</div>
      @endforelse
    </div>
    <div class="col-lg-5"><div class="card-x" style="position:sticky;top:88px">
      <h2 class="h4">Réserver une séance</h2>
      @guest
        <p class="text-secondary">Connectez-vous pour réserver cette séance.</p>
        <a href="{{ route('login') }}" class="btn-p w-100 justify-content-center">Se connecter</a>
        <a href="{{ route('register') }}" class="btn-o w-100 justify-content-center mt-2">Créer un compte (3 crédits offerts)</a>
      @else
        @if(! $canBook)
          <div class="alert alert-info mb-0">{{ auth()->id() === $offer->user_id ? 'Ceci est votre offre : vous ne pouvez pas la réserver.' : 'Seuls les étudiants peuvent réserver une séance.' }}</div>
        @else
          <div class="d-flex align-items-center gap-3 my-3"><span class="coin">{{ $offer->duration }} h</span><div class="lh-sm"><small class="text-secondary">Coût</small><br>Votre solde : <strong>{{ auth()->user()->credits }} h</strong></div></div>
          @if(auth()->user()->credits < $offer->duration)
            <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> <strong>Solde insuffisant.</strong> Enseignez une compétence pour gagner des crédits.</div>
          @endif
          <form method="POST" action="{{ route('student.bookings.store') }}">
            @csrf
            <input type="hidden" name="offer_id" value="{{ $offer->id }}">
            <div class="row g-2">
              <div class="col-6"><label class="form-label" for="d">Date</label><input type="date" id="d" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}" class="form-control @error('date') is-invalid @enderror" required>@error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
              <div class="col-6"><label class="form-label" for="h">Heure</label><input type="time" id="h" name="time" value="{{ old('time') }}" class="form-control @error('time') is-invalid @enderror" required>@error('time')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
            <label class="form-label mt-2" for="m">Mode</label><select id="m" name="mode" class="form-select"><option value="online">En ligne</option><option value="campus" @selected(old('mode') === 'campus')>Campus</option></select>
            <label class="form-label mt-2" for="msg">Message</label><textarea id="msg" name="message" rows="3" class="form-control" placeholder="Présentez-vous en une phrase">{{ old('message') }}</textarea>
            <button class="btn-p w-100 justify-content-center mt-3" @disabled(auth()->user()->credits < $offer->duration)>Envoyer la demande</button>
          </form>
          <hr style="border-color:var(--line)"><a href="{{ route('student.reports', ['target' => 'offer:'.$offer->id]) }}" class="small text-secondary text-decoration-none"><i class="bi bi-flag"></i> Signaler cette offre</a>
        @endif
      @endguest
    </div></div>
  </div>
</div></section>
@endsection
