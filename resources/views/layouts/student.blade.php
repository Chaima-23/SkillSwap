@extends('layouts.app')
@section('title', trim($__env->yieldContent('page')).' | SkillSwap')
@section('bare')
<link href="{{ asset('css/student.css') }}" rel="stylesheet">
@php $me = auth()->user(); @endphp
<div class="shell">
  @include('partials.sidebar-student')
  <div class="main">
    <header class="topbar">
      <button class="icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sideNav" aria-label="Menu"><i class="bi bi-list fs-4"></i></button>
      <h1>@yield('page')</h1>
      <a href="{{ route('student.credits') }}" class="text-decoration-none d-flex align-items-center gap-2" title="Mon solde"><span class="coin" style="min-width:40px;height:40px">{{ $me->credits }} h</span></a>
      @include('partials.theme-toggle')
      <div class="dropdown"><button class="icon-btn position-relative" data-bs-toggle="dropdown" aria-label="Notifications"><i class="bi bi-bell"></i>@if($pendingRequests->count())<span class="dot"></span>@endif</button>
        <div class="dropdown-menu dropdown-menu-end p-2" style="width:300px"><div class="px-2 py-1"><strong>Demandes reçues</strong></div>
          @forelse($pendingRequests as $request)
            <a class="dropdown-item d-flex gap-2 p-2" href="{{ route('student.sessions') }}"><i class="bi bi-inbox" style="color:var(--p)"></i><div class="lh-sm"><div>{{ $request->learner->name }} : {{ $request->offer->title }}</div><small class="text-secondary">{{ $request->created_at->diffForHumans() }}</small></div></a>
          @empty
            <div class="p-2 text-secondary small">Aucune demande en attente.</div>
          @endforelse</div></div>
      <div class="dropdown"><button class="av border-0" style="--c:{{ $me->color }}" data-bs-toggle="dropdown" aria-label="Menu utilisateur">{{ $me->initials }}</button>
        <ul class="dropdown-menu dropdown-menu-end"><li class="px-3 py-1"><strong>{{ $me->name }}</strong><br><small class="text-secondary">{{ $me->email }}</small></li>
          <li><a class="dropdown-item" href="{{ route('student.profile') }}"><i class="bi bi-person me-2"></i>Mon profil</a></li>
          <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button></form></li></ul></div>
    </header>
    <div class="page">@yield('content')</div>
  </div>
</div>
@include('partials.modals-ui')
@push('scripts')<script src="{{ asset('js/ui.js') }}"></script>@endpush
@endsection
