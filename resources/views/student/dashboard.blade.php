@extends('layouts.student')
@section('page', 'Tableau de bord')
@section('content')
@if(auth()->user()->credits < 1)<div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> <strong>Solde insuffisant :</strong> enseignez une compétence pour gagner des crédits.</div>@endif
<div class="row g-3">
  <div class="col-lg-5"><div class="card-x balance h-100"><div class="opacity-75">Solde de crédits</div><div class="num my-2">{{ auth()->user()->credits }} h</div>
    <p class="opacity-75 mb-3">1 heure enseignée = 1 crédit gagné.</p><a href="{{ route('student.credits') }}" class="btn-o">Voir l'historique</a></div></div>
  <div class="col-lg-7"><div class="row g-3 h-100">
    @foreach([['bi-calendar-event','Séances à venir','upcoming','#5B3DF5'],['bi-hourglass-split','Demandes en attente','pending','#FF8A4C'],['bi-mortarboard','Compétences enseignées','taught','#12C2B0'],['bi-journal-check','Compétences apprises','learned','#FF6B8B']] as $k)
    <div class="col-6"><div class="card-x kpi reveal" style="--c:{{ $k[3] }}"><span class="ic"><i class="bi {{ $k[0] }}"></i></span><div><strong>{{ $kpis[$k[2]] }}</strong><small class="text-secondary">{{ $k[1] }}</small></div></div></div>
    @endforeach</div></div>
  <div class="col-lg-7"><div class="card-x h-100"><h2 class="h5">Activité de la semaine</h2><p class="text-secondary small">Heures échangées sur les 7 derniers jours</p>
    @php $max = max(1, $week->max('hours')); @endphp
    <div class="bars">@foreach($week as $d)<div><span style="height:{{ max($d['hours'] / $max * 100, 5) }}%" title="{{ $d['hours'] }} h"></span>{{ $d['label'] }}</div>@endforeach</div></div></div>
  <div class="col-lg-5"><div class="card-x h-100"><h2 class="h5">Activité récente</h2>
    <ul class="tl">@forelse($activity as $item)<li><i class="bi {{ $item['icon'] }}"></i><div>{{ $item['text'] }}<br><small class="text-secondary">{{ $item['at']->diffForHumans() }}</small></div></li>@empty<li class="text-secondary">Aucune activité pour le moment.</li>@endforelse</ul></div></div>
  <div class="col-12"><div class="card-x"><div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h5 m-0">Prochaines séances</h2><a href="{{ route('student.sessions') }}">Tout voir</a></div>
    @forelse($nextBookings as $b)
      @php $person = $b->personFor(auth()->user()); @endphp
      <div class="d-flex align-items-center gap-3 py-2 border-bottom" style="border-color:var(--line)!important"><span class="av" style="--c:{{ $person->color }}">{{ $person->initials }}</span><div class="flex-grow-1"><strong>{{ $b->offer->title }}</strong><div class="small text-secondary">{{ $person->name }} · {{ $b->scheduled_at->format('d/m/Y H:i') }}</div></div><x-status-badge :status="$b->status"/></div>
    @empty
      <div class="empty"><i class="bi bi-calendar-x"></i><p class="text-secondary mt-2 mb-0">Aucune séance à venir. <a href="{{ route('offers.index') }}">Trouvez une offre</a>.</p></div>
    @endforelse</div></div>
</div>
@endsection
