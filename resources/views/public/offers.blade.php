@extends('layouts.app')
@section('title', 'Offres | SkillSwap')
@section('content')
<section class="section pb-0"><div class="container">
  <span class="eyebrow">Explorer</span><h1 class="sec-title">Toutes les compétences</h1>
  <form class="card-x filters mt-3" method="GET" action="{{ route('offers.index') }}">
    <div class="row g-2">
      <div class="col-lg-5"><div class="position-relative"><i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-secondary"></i><input name="q" value="{{ request('q') }}" class="form-control ps-5" placeholder="Rechercher une compétence ou un étudiant" aria-label="Recherche"></div></div>
      <div class="col-6 col-lg-3"><select name="level" class="form-select" aria-label="Niveau"><option value="">Tous les niveaux</option>@foreach(['Débutant', 'Intermédiaire', 'Avancé', 'Tous niveaux'] as $level)<option @selected(request('level') === $level)>{{ $level }}</option>@endforeach</select></div>
      <div class="col-6 col-lg-2"><select name="rating" class="form-select" aria-label="Note minimale"><option value="">Toutes les notes</option><option value="4.5" @selected(request('rating') == '4.5')>4,5 ★ et plus</option><option value="4.7" @selected(request('rating') == '4.7')>4,7 ★ et plus</option></select></div>
      <div class="col-lg-2"><button class="btn-p w-100 justify-content-center">Filtrer</button></div>
    </div>
    <input type="hidden" name="category" value="{{ request('category') }}">
    <div class="d-flex flex-wrap gap-2 mt-3">
      <a class="chipbtn text-decoration-none {{ request('category') ? '' : 'on' }}" href="{{ route('offers.index', request()->except('category', 'page')) }}">Toutes</a>
      @foreach($categories as $c)<a class="chipbtn text-decoration-none {{ request('category') == $c->id ? 'on' : '' }}" href="{{ route('offers.index', array_merge(request()->except('page'), ['category' => $c->id])) }}">{{ $c->name }}</a>@endforeach
    </div>
  </form>
  <p class="text-secondary mt-3 mb-0">{{ $offers->total() }} offre{{ $offers->total() > 1 ? 's' : '' }}</p>
</div></section>
<section class="section pt-3"><div class="container">
  @if($offers->count())
    <div class="row g-4">@foreach($offers as $offer)<div class="col-md-6 col-lg-4"><x-offer-card :offer="$offer"/></div>@endforeach</div>
    {{ $offers->links() }}
  @else
    <div class="empty card-x mt-3"><i class="bi bi-binoculars"></i><h3 class="h5 mt-2">Aucune offre trouvée</h3><p class="text-secondary">Essayez d'autres mots-clés ou retirez un filtre.</p><a href="{{ route('offers.index') }}" class="btn-p">Réinitialiser</a></div>
  @endif
</div></section>
@endsection
