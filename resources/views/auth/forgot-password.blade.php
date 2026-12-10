@extends('layouts.app')
@section('title', 'Mot de passe oublié | SkillSwap')
@section('bare')
<div class="auth">
  <aside class="auth-brand"><a href="{{ route('home') }}">@include('partials.logo', ['size' => 42])</a>
    <div><h2 style="font-size:2.6rem">Pas de panique.</h2><p class="opacity-75 fs-5" style="max-width:26rem">Indiquez votre adresse e-mail : nous vous envoyons un lien pour choisir un nouveau mot de passe.</p></div>
    <span class="opacity-75">1 heure donnée = 1 crédit gagné</span></aside>
  <div class="auth-form"><div style="width:100%;max-width:400px">
    <div class="d-flex justify-content-between align-items-center mb-4"><a href="{{ route('login') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Connexion</a>@include('partials.theme-toggle')</div>
    <h1 class="h2">Mot de passe oublié</h1>
    <p class="text-secondary">Le lien reçu est valable 60 minutes et ne peut servir qu'une seule fois.</p>

    @if (session('status'))
      <div class="alert alert-success" role="status"><i class="bi bi-envelope-check me-1"></i>{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <label class="form-label" for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="vous@exemple.tn" required autofocus>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <button class="btn-p w-100 justify-content-center mt-4">Envoyer le lien</button>
    </form>
    <p class="text-center text-secondary mt-4">Vous vous en souvenez ? <a href="{{ route('login') }}">Se connecter</a></p>
  </div></div>
</div>
@endsection
