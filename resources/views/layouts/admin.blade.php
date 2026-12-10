@extends('layouts.app')
@section('title', trim($__env->yieldContent('page')).' | Admin SkillSwap')
@section('bare')
<link href="{{ asset('css/student.css') }}" rel="stylesheet">
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@php $me = auth()->user(); @endphp
<div class="admin">
  <div class="shell">
    @include('partials.sidebar-admin')
    <div class="main">
      <header class="topbar">
        <button class="icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sideNav" aria-label="Menu"><i class="bi bi-list fs-4"></i></button>
        <h1>@yield('page')</h1>
        @include('partials.theme-toggle')
        <div class="dropdown">
          <button class="av border-0" style="--c:#5B3DF5" data-bs-toggle="dropdown" aria-label="Menu administrateur">{{ $me->initials }}</button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li class="px-3 py-2"><strong>{{ $me->name }}</strong><br><small class="text-secondary">{{ $me->email }}</small></li>
            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Retour au site</a></li>
            <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button></form></li>
          </ul>
        </div>
      </header>
      <div class="page">@yield('content')</div>
    </div>
  </div>
</div>
@include('partials.modals-ui')
@push('scripts')<script src="{{ asset('js/ui.js') }}"></script>@endpush
@endsection
