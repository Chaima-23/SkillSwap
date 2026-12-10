@extends('layouts.app')
@section('content')
<section class="hero"><div class="container"><div class="row align-items-center g-5">
  <div class="col-lg-6">
    <span class="chip reveal"><i class="bi bi-stars"></i> Échange de compétences entre étudiants</span>
    <h1 class="mt-3 reveal">Tu m'apprends,<br><span class="grad-t">j'apprends.</span></h1>
    <p class="fs-5 text-secondary my-4 reveal" style="max-width:32rem">Enseigne ce que tu sais, apprends ce que tu veux. Une heure donnée te rapporte un crédit. Pas d'argent, juste du temps bien échangé.</p>
    <div class="d-flex flex-wrap gap-2 reveal">
      <a href="{{ route('offers.index') }}" class="btn-p">Explorer les compétences <i class="bi bi-arrow-right"></i></a>
      <a href="{{ route('register') }}" class="btn-o">Rejoindre SkillSwap</a>
    </div>
    <div class="stat-strip reveal">
      <div><strong data-count="{{ $stats['students'] }}">0</strong><span>étudiants</span></div><div><strong data-count="{{ $stats['skills'] }}">0</strong><span>compétences</span></div>
      <div><strong data-count="{{ $stats['hours'] }}">0</strong><span>heures échangées</span></div><div><strong data-count="{{ $stats['rating'] }}" data-dec="1">0</strong><span>note moyenne</span></div>
    </div>
  </div>
  <div class="col-lg-6"><div class="stage" aria-hidden="true">
    <div class="blob"></div>
    @foreach($spotlight as $i => $o) 
    <div class="pcard {{ $i === 0 ? 'pc1' : 'pc2' }}"><span class="av" style="--c:{{ $o->user->color }}">{{ $o->user->initials }}</span><div><strong>{{ \Illuminate\Support\Str::before($o->user->name, ' ') }}</strong><small>enseigne · {{ $o->skill->name }}</small></div></div>
    @endforeach
    <div class="core"><i class="bi bi-arrow-left-right"></i><span class="coin">{{ $spotlight->first()?->duration ?? 1 }} h</span></div>
    <div class="chip-f f1"><i class="bi bi-star-fill"></i> {{ number_format($stats['rating'], 1) }} · {{ $stats['reviews'] }} avis</div>
    <div class="chip-f f2"><i class="bi bi-lightning-charge-fill"></i> +{{ $stats['lastCredit'] }} crédit{{ $stats['lastCredit'] > 1 ? 's' : '' }} gagné{{ $stats['lastCredit'] > 1 ? 's' : '' }}</div>
</div></div>
</div></div></section>

<section class="section" id="comment"><div class="container">
  <span class="eyebrow">Comment ça marche</span><h2 class="sec-title">Trois étapes, zéro dinar</h2>
  <div class="row g-4 mt-1">
    @foreach([['1','Publie une offre','Choisis une compétence que tu maîtrises et propose une séance d\'une heure.','bi-megaphone'],['2','Réserve une séance','Trouve ce que tu veux apprendre et envoie une demande, si ton solde le permet.','bi-calendar2-check'],['3','Échange et note','L\'enseignant confirme la séance : les crédits passent automatiquement.','bi-arrow-left-right']] as $s)
    <div class="col-md-4 step reveal"><div class="card-x h-100"><span class="coin">{{ $s[0] }}</span><h3 class="h5"><i class="bi {{ $s[3] }} me-1" style="color:var(--p)"></i>{{ $s[1] }}</h3><p class="text-secondary mb-0">{{ $s[2] }}</p></div></div>
    @endforeach
  </div>
</div></section>

<section class="section pt-0" id="categories"><div class="container">
  <span class="eyebrow">Catégories populaires</span><h2 class="sec-title">Qu'as-tu envie d'apprendre ?</h2>
  <div class="row g-3 mt-1">
    @foreach($categories as $c)
    <div class="col-6 col-lg-4 reveal"><a href="{{ route('offers.index', ['category' => $c->id]) }}" class="card-x cat" style="--c:{{ $c->color }}"><span class="ic"><i class="bi {{ $c->icon }}"></i></span><div><strong>{{ $c->name }}</strong><small>{{ $c->offers_count }} offre{{ $c->offers_count > 1 ? 's' : '' }}</small></div></a></div>
    @endforeach
  </div>
</div></section>

<section class="section pt-0"><div class="container">
  <div class="d-flex justify-content-between align-items-end flex-wrap gap-2"><div><span class="eyebrow">À la une</span><h2 class="sec-title mb-0">Offres récentes</h2></div><a href="{{ route('offers.index') }}" class="btn-o">Toutes les offres</a></div>
  <div class="row g-4 mt-1">@foreach($offers as $offer)<div class="col-md-6 col-lg-4"><x-offer-card :offer="$offer"/></div>@endforeach</div>
</div></section>

<section class="section pt-0"><div class="container">
  <span class="eyebrow">Pourquoi SkillSwap</span><h2 class="sec-title">Apprendre autrement</h2>
  <div class="bento mt-3">
    <div class="card-x b1 reveal d-flex flex-column justify-content-end" style="min-height:260px"><i class="bi bi-piggy-bank big mb-2"></i><h3>Sans argent, vraiment</h3><p class="mb-0">Le temps est la seule monnaie. Chacun donne, chacun reçoit, tout le monde progresse.</p></div>
    <div class="card-x b2 reveal"><i class="bi bi-people big"></i><h3 class="h5 mt-2">Une communauté d'étudiants</h3><p class="text-secondary mb-0">Des pairs qui connaissent votre quotidien et vos examens.</p></div>
    <div class="card-x b3 reveal"><i class="bi bi-calendar-heart big"></i><h3 class="h5 mt-2">Flexible</h3><p class="text-secondary mb-0">En ligne ou sur le campus.</p></div>
    <div class="card-x b4 reveal"><i class="bi bi-patch-check big"></i><h3 class="h5 mt-2">Avis vérifiés</h3><p class="text-secondary mb-0">Après chaque séance.</p></div>
  </div>
</div></section>

<section class="section pt-0"><div class="container">
  <span class="eyebrow">Témoignages</span><h2 class="sec-title">Ils échangent déjà</h2>
  <div class="row g-4 mt-1">@foreach($testimonials as $t)
    <div class="col-md-4 quote reveal"><div class="card-x h-100"><p>{{ $t['text'] }}</p><div class="d-flex align-items-center gap-2"><span class="av">{{ $t['init'] }}</span><div class="lh-sm"><strong>{{ $t['name'] }}</strong><br><small class="text-secondary">{{ $t['role'] }}</small></div></div></div></div>
  @endforeach</div>
</div></section>

<section class="section pt-0"><div class="container"><div class="cta reveal">
  <h2 class="mb-2">Prêt à échanger tes compétences ?</h2><p class="mb-4 opacity-75">Inscris-toi et reçois 3 crédits de bienvenue.</p>
  <a href="{{ route('register') }}" class="btn-o">Créer mon compte <i class="bi bi-arrow-right"></i></a>
</div></div></section>
@endsection
