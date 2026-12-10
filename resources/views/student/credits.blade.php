@extends('layouts.student')
@section('page', 'Mes crédits')
@section('content')
@php $labels = ['welcome' => 'Crédits de bienvenue', 'earned' => 'Crédit gagné', 'spent' => 'Crédit dépensé']; $icons = ['welcome' => 'bi-gift', 'earned' => 'bi-arrow-down-left', 'spent' => 'bi-arrow-up-right']; @endphp
<div class="row g-3 mb-3">
  <div class="col-md-4"><div class="card-x balance h-100"><div class="opacity-75">Solde actuel</div><div class="num">{{ auth()->user()->credits }} h</div></div></div>
  <div class="col-md-4"><div class="card-x kpi h-100" style="--c:#12A27F"><span class="ic"><i class="bi bi-arrow-down-left"></i></span><div><strong>{{ $earned }}</strong><small class="text-secondary">Crédits gagnés</small></div></div></div>
  <div class="col-md-4"><div class="card-x kpi h-100" style="--c:#E0334A"><span class="ic"><i class="bi bi-arrow-up-right"></i></span><div><strong>{{ $spent }}</strong><small class="text-secondary">Crédits dépensés</small></div></div></div>
</div>
<div class="card-x"><div class="d-flex justify-content-between flex-wrap gap-2 mb-2"><h2 class="h5 m-0">Historique</h2>
  <div class="filters d-flex gap-2 flex-wrap" id="txFilter"><button class="chipbtn on" data-f="">Tout</button><button class="chipbtn" data-f="welcome">Bienvenue</button><button class="chipbtn" data-f="earned">Gagnés</button><button class="chipbtn" data-f="spent">Dépensés</button></div></div>
  @forelse($transactions as $t)
    <div class="tx {{ $t->amount > 0 ? 'plus' : 'minus' }}" data-type="{{ $t->type }}"><span class="ic"><i class="bi {{ $icons[$t->type] }}"></i></span><div class="flex-grow-1"><strong>{{ $labels[$t->type] }}</strong><div class="small text-secondary">{{ $t->booking?->offer->title ?? 'Inscription' }} · {{ $t->created_at->format('d/m/Y') }}</div></div><b>{{ $t->amount > 0 ? '+' : '' }}{{ $t->amount }} h</b></div>
  @empty
    <div class="empty"><i class="bi bi-coin"></i><p class="text-secondary mt-2 mb-0">Aucun mouvement.</p></div>
  @endforelse
</div>
@endsection
