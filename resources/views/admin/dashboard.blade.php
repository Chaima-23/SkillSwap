@extends('layouts.admin')
@section('page', 'Tableau de bord')
@section('content')
<div class="row g-3">
  @foreach([['bi-people','Étudiants',$kpis['users'],'#5B3DF5'],['bi-megaphone','Offres visibles',$kpis['offers'],'#12C2B0'],['bi-calendar2-check','Séances',$kpis['bookings'],'#3B82F6']] as $k)
  <div class="col-sm-6 col-xl-3"><div class="card-x kpi reveal" style="--c:{{ $k[3] }}"><span class="ic"><i class="bi {{ $k[0] }}"></i></span><div><strong>{{ $k[2] }}</strong><small class="text-secondary">{{ $k[1] }}</small></div></div></div>
  @endforeach
  <div class="col-sm-6 col-xl-3"><a href="{{ route('admin.reports', ['status' => 'pending']) }}" class="text-decoration-none" style="color:inherit"><div class="card-x kpi reveal" style="--c:#FF5D73"><span class="ic"><i class="bi bi-flag"></i></span><div><strong>{{ $kpis['pending'] }}</strong><small class="text-secondary">Signalements en attente</small></div></div></a></div>
  <div class="col-lg-8"><div class="card-x h-100"><h2 class="h5">Inscriptions par mois</h2><div class="chart-box"><canvas id="chInscr"></canvas></div></div></div>
  <div class="col-lg-4"><div class="card-x h-100"><h2 class="h5">Séances par statut</h2><div class="chart-box"><canvas id="chStat"></canvas></div></div></div>
  <div class="col-lg-6"><div class="card-x h-100"><h2 class="h5">Offres par catégorie</h2><div class="chart-box"><canvas id="chCat"></canvas></div></div></div>
  <div class="col-lg-6"><div class="card-x h-100"><div class="d-flex justify-content-between"><h2 class="h5">Signalements récents</h2><a href="{{ route('admin.reports') }}">Tout voir</a></div>
    @forelse($latestReports as $r)<div class="mini"><i class="bi bi-flag" style="color:var(--p)"></i><div class="flex-grow-1"><strong>{{ $r->target_label }}</strong><div class="small text-secondary">{{ $r->reason }}</div></div><x-status-badge :status="$r->status"/></div>@empty<p class="text-secondary mb-0">Aucun signalement.</p>@endforelse</div></div>
  <div class="col-lg-6"><div class="card-x h-100"><div class="d-flex justify-content-between"><h2 class="h5">Derniers inscrits</h2><a href="{{ route('admin.users') }}">Tout voir</a></div>
    @foreach($latestUsers as $u)<div class="mini"><span class="av" style="--c:{{ $u->color }}">{{ $u->initials }}</span><div class="flex-grow-1"><strong>{{ $u->name }}</strong><div class="small text-secondary">{{ $u->created_at->format('d/m/Y') }}</div></div><x-status-badge :status="$u->status"/></div>@endforeach</div></div>
  <div class="col-lg-6"><div class="card-x h-100"><div class="d-flex justify-content-between"><h2 class="h5">Dernières offres</h2><a href="{{ route('admin.moderation') }}">Tout voir</a></div>
    @foreach($latestOffers as $o)<div class="mini"><div class="flex-grow-1"><strong>{{ $o->title }}</strong><div class="small text-secondary">{{ $o->user->name }} · {{ $o->created_at->format('d/m/Y') }}</div></div><x-status-badge :status="$o->is_visible ? 'visible' : 'hidden'"/></div>@endforeach</div></div>
</div>
@push('scripts')
<script>window.ADMIN_CHARTS = @json($charts);</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@endpush
@endsection
